<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{Projects,GstRates,ClaimPaymentSummaries,ClaimProgressSchedules,ClaimProgressScheduleList};
use App\Http\Traits\{ClientTrait, UserTrait, SettingTrait,ProjectTrait,ProjectConfigurationTrait};
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ClaimProgressSummaryExport;

class ClaimSummaryController extends Controller
{
    use ClientTrait,UserTrait,SettingTrait,ProjectTrait,ProjectConfigurationTrait;
    public function getClaimSummary($id){
        $project   = Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        if($project){
            $project_id                         =   $project->id;
            $claimProgressSchedules             =   ClaimProgressSchedules::with('approval_variation','less_certified_claim','claim_progress_schedule_list')->where(['project_id'=>$project_id])->get();
            $claimProgressScheduleLists             =   ClaimProgressScheduleList::where(['project_id'=>$project_id])->get();
            return view('admin.project.claim_summary.index',compact('project','claimProgressSchedules','claimProgressScheduleLists'));
        }
        else{
            abort(401, "Project not found");
        }
    }

    public function DownloadClaimSummary(Request $request, $id){
        $project = Projects::find($id);
        if (!$project) {
            abort(401, "Project not found");
        }
        $fileName = $project->project_number . '.xlsx';
        return Excel::download(new ClaimProgressSummaryExport($project), $fileName);
    }

    public function CreatePaymentClaimSummary($id){
        $project = Projects::find($id);
        if (!$project) {
            abort(401, "Project not found");
        }else{
            $gst_rates          = GstRates::all();
            return view('admin.project.claim_summary.create_claim_payment_summary',compact('project','gst_rates'));
        }
    }

    public function StorePaymentClaimSummary(Request $request,$id){
        $this->validate($request, [
            'date'                  => 'required|date',
            'claim_no'      => 'required|unique:claim_payment_summaries,claim_number', // Ensure claim_no is unique
            'claim_period'          => 'required',
            'value_inc_gst'         => 'required',
            'value_exc_gst'         => 'required',
            'gst'                   => 'required',
            'due_date'              => 'required|date',
        ]);
        $project                    = Projects::find($id);
        if($project){
            $data = [
                'project_id'    =>  $id,
                'claim_date'    =>  \Carbon\Carbon::parse($request->date)->format('Y-m-d'),
                'claim_number'  =>  $request->claim_no,
                'claim_period'  =>  $request->claim_period,
                'value_inc_gst' =>  $request->value_inc_gst,
                'value_exc_gst' =>  $request->value_exc_gst,
                'gst'           =>  $request->gst,
                'due_date'      =>  \Carbon\Carbon::parse($request->due_date)->format('Y-m-d'),
                'amount_paid'   =>  0,
                'created_by'    =>  Auth::user()->id,
                'updated_by'    =>  Auth::user()->id,
            ];
            $claim_payment = ClaimPaymentSummaries::create($data);
            if($claim_payment){
                return redirect()->route('admin.project.claim.payment.summary.list',[$id])
                            ->with('success','Claim Payment Added Successfully');
            }
        }else{
            abort(401, "Project not found");
        }
    }

    public function updateClaimValue(Request $request)
    {
        $data = $request->validate([
            'claim_id' => 'required|integer',
            'code_id' => 'required|integer',
            'project_id' => 'required|integer',
            'qty' => 'required|numeric|min:0',
        ]);
        ClaimProgressScheduleList::updateOrCreate(
            [
                'claim_id' => $data['claim_id'],
                'code_id' => $data['code_id'],
                'project_id' => $data['project_id'],
            ],
            [
                'qty' => $data['qty'],
                'claim_date' => now(), 
            ]
        );
        return response()->json(['status' => 'success']);
    }

    function PaymentClaimSummaryList($id){
        $project = Projects::find($id);
        if (!$project) {
            abort(401, "Project not found");
        }
        $claim_count  = ClaimPaymentSummaries::where(['project_id'=>$id])->count();
        return view('admin.project.claim_summary.claim_payment_summary_list',compact('claim_count','project','id'));
    }

    public function PaymentClaimSummaryStatusUpdate(Request $request) {
        $claim = ClaimPaymentSummaries::find($request->id);
        if ($claim) {
            $claim->status = $request->status;
            $claim->save();
            session()->flash('success', 'Status updated successfully.');
            return response()->json(['type' => 'success', 'message' => 'Status updated successfully.']);
        }
        session()->flash('error', 'Something went wrong.');
        return response()->json(['type' => 'error', 'message' => 'Something went wrong.'], 404);
    }

    public function PaymentClaimSummaryDatatable(Request $request, $id)
    {
        $columns = array(
            0 =>'date',
            1 =>'claim_no',
            2 =>'claim_period',
            3 =>'value_inc_gst',
            4 =>'value_exc_gst',
            5 =>'gst',
            6 =>'status',
            7 =>'invoice_no',
            8 =>'due_date',
            9 =>'amount_paid',
            10 =>'overdue',
        );

        $limit  = $request->input('length');
        $start  = $request->input('start');
        $order  = 'id';
        $dir    = $request->input('order.0.dir');
        $search = $request->input('search.value'); // 🔍 DataTable search input

        $query = ClaimPaymentSummaries::where('project_id', $id);

        // ✅ अगर search value है तो filter apply करो
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('claim_number', 'LIKE', "%{$search}%")
                ->orWhere('claim_period', 'LIKE', "%{$search}%")
                ->orWhere('value_inc_gst', 'LIKE', "%{$search}%")
                ->orWhere('value_exc_gst', 'LIKE', "%{$search}%")
                ->orWhere('invoice_no', 'LIKE', "%{$search}%")
                ->orWhere('amount_paid', 'LIKE', "%{$search}%")
                ->orWhere('status', 'LIKE', "%{$search}%");
            });
        }

        $totalData     = ClaimPaymentSummaries::where('project_id',$id)->count();
        $totalFiltered = $query->count();

        $claims = $query->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->get();

        $data = array();
        if (!empty($claims)) {
            $i = 0;
            foreach ($claims as $row) {
                $currentDate = new \DateTime();
                $dueDate     = new \DateTime($row->due_date);
                $i++;

                if ($row->gst_rate()->exists()) {
                    $gst = $row->gst_rate->rate . ' %';
                } else {
                    $gst = '';
                }

                $nestedData['date']          = \Carbon\Carbon::parse($row->claim_date)->format('d-m-Y');
                $nestedData['id']            = $row->id;
                $nestedData['claim_no']      = $row->claim_number;
                $nestedData['claim_period']  = $row->claim_period;
                $nestedData['value_inc_gst'] = $row->value_inc_gst;
                $nestedData['value_exc_gst'] = $row->value_exc_gst;
                $nestedData['gst']           = $gst;

                if ($row->status === '1') {
                    $nestedData['status'] = "Pending";
                } elseif ($row->status === '2') {
                    $nestedData['status'] = "Paid";
                } elseif ($row->status === '3') {
                    $nestedData['status'] = "Part-Paid";
                }

                $nestedData['invoice_no']  = $row->invoice_no;
                $nestedData['due_date']    = \Carbon\Carbon::parse($row->due_date)->format('d-m-Y');
                $nestedData['amount_paid'] = $row->amount_paid;

                // Overdue check
                $nestedData['overdue'] = ($row->status !== '2' && $currentDate > $dueDate) 
                    ? '<span style="color:red; font-weight:bold;">Overdue</span>' 
                    : '';

                $data[] = $nestedData;
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        return response()->json($json_data);
    }

    // public function PaymentClaimSummaryDatatable(Request $request,$id){
    //     $columns = array(
    //         0 =>'date',
    //         1 =>'claim_no',
    //         2 =>'claim_period',
    //         3 =>'value_inc_gst',
    //         4 =>'value_exc_gst',
    //         5 =>'gst',
    //         6 =>'status',
    //         7 =>'invoice_no',
    //         8 =>'due_date',
    //         9 =>'amount_paid',
    //         9 =>'overdue',
    //     );
    //     $limit            = $request->input('length');
    //     $start            = $request->input('start');
    //     $order            = 'id';
    //     $dir              = $request->input('order.0.dir');
    //     $count            = ClaimPaymentSummaries::where('project_id',$id);
    //     $claims           = ClaimPaymentSummaries::where('project_id',$id);
    //     $totalData              = $count->count();
    //     $totalFiltered          = $count->count();
    //     $claims                 = $claims ->offset($start)
    //     ->limit($limit)->get();
    //     $data = array();
    //     if(!empty($claims)){
    //         $i = 0;
    //         foreach ($claims as $row){
    //             $currentDate = new \DateTime();
    //             $dueDate   = new \DateTime($row->due_date);
    //             $i++;
    //             if ($row->gst_rate()->exists()) 
    //             {
    //                 $gst                            =   $row->gst_rate->rate;
    //                 $gst                            =   $gst.' %';
    //             }
    //             else{
    //                 $gst                            =   '';
    //             }
    //             $nestedData['date']                 =   \Carbon\Carbon::parse($row->claim_date)->format('d-m-Y');
    //             $nestedData['id']                   =   $row->id;
    //             $nestedData['claim_no']             =   $row->claim_number;
    //             $nestedData['claim_period']         =   $row->claim_period;
    //             $nestedData['value_inc_gst']        =   $row->value_inc_gst;
    //             $nestedData['value_exc_gst']        =   $row->value_exc_gst;
    //             $nestedData['gst']                  =   $gst;
    //             if(isset($row->status) && $row->status === '1'){
    //                 $nestedData['status']               =  "Pending";
    //             }elseif(isset($row->status) && $row->status === '2'){
    //                 $nestedData['status']               =  "Paid";
    //             }elseif(isset($row->status) && $row->status === '3'){
    //                 $nestedData['status']               =  "Part-Paid";
    //             }
    //             $nestedData['invoice_no']           =   $row->invoice_no;
    //             $nestedData['due_date']             =   \Carbon\Carbon::parse($row->due_date)->format('d-m-Y');
    //             $nestedData['amount_paid']          =   $row->amount_paid;
    //             // $nestedData['overdue']              =   $currentDate > $dueDate ? 'Overdue' : '';
    //             $nestedData['overdue'] = ($row->status !== '2' && $currentDate > $dueDate) 
    //             ? '<span style="color:red; font-weight:bold;">Overdue</span>' 
    //             : '';
    //             $data[]                             =   $nestedData;
    //         }
    //     }
    //     $json_data  = array(
    //         "draw"            => intval($request->input('draw')),
    //         "recordsTotal"    => intval($totalData),
    //         "recordsFiltered" => intval($totalFiltered),
    //         "data"            => $data
    //     );
    //     return json_encode($json_data,true);
    // }

    public function AmountPaidUpdate(Request $request) {
        
        $claim = ClaimPaymentSummaries::find($request->id);

        if ($claim) {

            $amount = $request->amount;

            if($amount == $claim->value_inc_gst) {
                $status = 2;
            } elseif($amount > 0 && $amount != $claim->value_inc_gst) {
                $status = 3;
            } else {
                $status = 1;
            }

            $claim->amount_paid = $amount;
            $claim->status = $status;
            $claim->save();
            session()->flash('success', 'Amount updated successfully.');
            return response()->json(['type' => 'success', 'message' => 'Amount updated successfully.']);
        }
        session()->flash('error', 'Something went wrong.');
        return response()->json(['type' => 'error', 'message' => 'Something went wrong.'], 404);
    }
}


