<?php

namespace App\Http\Controllers\Manager;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\{User,Clients, Projects, Settings,GstRates,ProjectCodeCategories,ProjectPricingSchedules,ProjectAssignCodes,ProjectMaterials,ProjectPlants,ProjectLabours,ClaimPaymentSummaries,ClaimProgressSchedules};
use App\Http\Traits\{ClientTrait, UserTrait, SettingTrait,ProjectTrait,ProjectConfigurationTrait};
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ClaimProgressSummaryExport;
use Carbon\Carbon;


class ClaimSummaryController extends Controller
{
    use ClientTrait,UserTrait,SettingTrait,ProjectTrait,ProjectConfigurationTrait;

    public function getClaimSummary($id){
        $project      = Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        if($project){
            $project_id                         =   $project->id;
            $claimProgressSchedules             =   ClaimProgressSchedules::with('approval_variation','less_certified_claim')->where(['project_id'=>$project_id])->get();
            return view('manager.project.claim_summary.index',compact('project','claimProgressSchedules'));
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
            return view('manager.project.claim_summary.create_claim_payment_summary',compact('project','gst_rates'));
        }
    }
    public function StorePaymentClaimSummary(Request $request,$id){
        $this->validate($request, [
            'date'                  => 'required|date',
            'claim_no'              => 'required',
            'claim_period'          => 'required',
            'value_inc_gst'         => 'required',
            'value_exc_gst'         => 'required',
            'gst'                   => 'required',
            'due_date'              => 'required|date',
            'amount_paid'           => 'required',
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
                'amount_paid'   =>  $request->amount_paid,
                'created_by'    =>  Auth::user()->id,
                'updated_by'    =>  Auth::user()->id,
            ];
            $claim_payment = ClaimPaymentSummaries::create($data);
            if($claim_payment){
                return redirect()->route('manager.project.claim.summary',[$id])
                            ->with('success','Claim Payment Added Successfully');
            }
        }else{
            abort(401, "Project not found");
        }


    }

    function PaymentClaimSummaryList($id){

        $project = Projects::find($id);

        if (!$project) {
            abort(401, "Project not found");
        }
        $claim_count  = ClaimPaymentSummaries::where(['project_id'=>$id])->count();

        return view('manager.project.claim_summary.claim_payment_summary_list',compact('claim_count','project','id'));
    }

    public function PaymentClaimSummaryDatatable(Request $request,$id){

        $columns        =     array(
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
                                );


        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');

        $count            = ClaimPaymentSummaries::where('project_id',$id);
        $claims           = ClaimPaymentSummaries::where('project_id',$id);

        /*if(!empty($request->input('columns.1.search.value'))){
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $receipt_date =  \Carbon\Carbon::parse($search)->format('Y-m-d');
                $receipts->whereDate('receipt_date', $receipt_date);
                $count->whereDate('receipt_date', $receipt_date);
            }
        }

        if(!empty($request->input('columns.2.search.value'))){
            $search          =   $request->input('columns.2.search.value');
            if(!empty($search)){
                $receipts->where('recept_type', $search);
                $count->where('recept_type', $search);
            }
        }

        if(!empty($request->input('columns.3.search.value'))){
            $search          =   $request->input('columns.3.search.value');
            if(!empty($search)){
                $receipts->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', "%$search%");
                });
                $count->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', "%$search%");
                });
            }
        }

        if(!empty($request->input('columns.4.search.value'))){
            $search          =   $request->input('columns.4.search.value');
            if(!empty($search)){
                $receipts->where('status', $search);
                $count->where('status', $search);
            }
        }
        */
        //dd($totalData->count());

        $totalData              = $count->count();
        $totalFiltered          = $count->count();
        $claims                 = $claims ->offset($start)
        ->limit($limit)->get();

        $data = array();
        if(!empty($claims)){
            $i = 0;
            foreach ($claims as $row){
                $i++;
                if($row->status == 1){
                    $status                         = '<span class="pending">Pending</span>';
                }else if($row->status == 2){
                    $status                         = '<span class="approved">Approved</span>';
                }else if($row->status == 3){
                    $status                         = '<span class="processed">Processed</span>';
                }else if($row->status == 4){
                    $status                         = '<span class="paid">Paid</span>';
                }else if($row->status == 5){
                    $status                         = '<span class="overdue">Overdue</span>';
                }else if($row->status == 6){
                    $status                         = '<span class="part-paid">Part-Paid</span>';
                }

                if ($row->gst_rate()->exists()) {
                    $gst                            =   $row->gst_rate->rate;
                    $gst                            =   $gst.' %';
                }
                else{
                    $gst                            =   '';
                }
                $nestedData['date']                 =   \Carbon\Carbon::parse($row->claim_date)->format('d-m-Y');
                $nestedData['claim_no']             =   $row->claim_number;
                $nestedData['claim_period']         =   $row->claim_period;
                $nestedData['value_inc_gst']        =   $row->value_inc_gst;
                $nestedData['value_exc_gst']        =   $row->value_exc_gst;
                $nestedData['gst']                  =   $gst;
                $nestedData['status']               =   $status;
                $nestedData['invoice_no']           =   $row->invoice_no;
                $nestedData['due_date']             =   \Carbon\Carbon::parse($row->due_date)->format('d-m-Y');
                $nestedData['amount_paid']          =   $row->amount_paid;
                $data[]                             =   $nestedData;
            }
        }

        $json_data  = array(
                "draw"            => intval($request->input('draw')),
                "recordsTotal"    => intval($totalData),
                "recordsFiltered" => intval($totalFiltered),
                "data"            => $data
        );
        return json_encode($json_data,true);
    }

}
