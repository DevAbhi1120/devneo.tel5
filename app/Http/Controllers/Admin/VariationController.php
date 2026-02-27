<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{Projects,Variation,VariationValues,ExtensionTime,Units};
use App\Http\Traits\{ClientTrait, UserTrait, SettingTrait,ProjectTrait,ProjectConfigurationTrait};
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VariationExport;
use Barryvdh\DomPDF\Facade\Pdf;
class VariationController extends Controller
{
    use ClientTrait,UserTrait,SettingTrait,ProjectTrait,ProjectConfigurationTrait;
    public function getVariationList($id){
        $count = Variation::with('variation_value')->where('project_id',$id)->where('created_by',Auth::user()->id)->count();
        $project = Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        if($project){
            return view('admin.project.variation.index',compact('project','count'));
        } else {
            abort(401, "Project not found");
        }
    }
    public function downloadPdf(Variation $variation)
    {
        $project = Projects::with('client')->find($variation->project_id);
        if (!$project) {
            abort(404, 'Project not found');
        }
        $variation->load('variation_value');
        $pdf = Pdf::loadView(
            'admin.project.variation.pdf',
            compact('project', 'variation')
        )->setPaper('A4', 'portrait');
        return $pdf->download(
            $project->project_number . '_VARIATION_' . $variation->id . '.pdf'
        );
    }
    public function getVariationDatatableList(Request $request, $id)
    {
        $columns = array(
            0 =>'variation_no',
            1 =>'description',
            2 =>'date_notified',
            3 =>'submitted_value',
            4 =>'status',
            5 =>'approved_value',
            6 =>'eot_no',
            7 =>'date_approval',
            8 =>'action'
        );
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = 'id';
        $dir = $request->input('order.0.dir');
        $count = Variation::where('project_id', $id);
        $variations = Variation::where('project_id', $id);
        /**
         * 🔍 Global Search
         */
        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $variations->where(function($q) use ($search) {
                $q->where('id', 'LIKE', "%{$search}%")
                ->orWhere('variation_description_location', 'LIKE', "%{$search}%")
                ->orWhere('total_variation_claim', 'LIKE', "%{$search}%")
                ->orWhere('approved_value', 'LIKE', "%{$search}%")
                ->orWhere('status', 'LIKE', "%{$search}%")
                ->orWhere('claim_no', 'LIKE', "%{$search}%")
                ->orWhere('date_approval', 'LIKE', "%{$search}%");
            });
            $count->where(function($q) use ($search) {
                $q->where('id', 'LIKE', "%{$search}%")
                ->orWhere('variation_description_location', 'LIKE', "%{$search}%")
                ->orWhere('total_variation_claim', 'LIKE', "%{$search}%")
                ->orWhere('approved_value', 'LIKE', "%{$search}%")
                ->orWhere('status', 'LIKE', "%{$search}%")
                ->orWhere('claim_no', 'LIKE', "%{$search}%")
                ->orWhere('date_approval', 'LIKE', "%{$search}%");
            });
        }
        /**
         * 🟢 Column Specific Filters
         */
        if (!empty($request->input('columns.0.search.value'))) {
            $search = $request->input('columns.0.search.value');
            if (!empty($search) && is_numeric($search)) {
                $variations->where('id', $search);
                $count->where('id', $search);
            }
            if ($search == 'id_asc') {
                $variations->orderBy('id', 'ASC');
            } else if ($search == 'id_desc') {
                $variations->orderBy('id', 'DESC');
            }
        }
        if (!empty($request->input('columns.1.search.value'))) {
            $search = $request->input('columns.1.search.value');
            $variations->where('variation_description_location', 'like', '%'.$search.'%');
            $count->where('variation_description_location', 'like', '%'.$search.'%');
        }
        if (!empty($request->input('columns.2.search.value'))) {
            $search = $request->input('columns.2.search.value');
            if (!empty($search)) {
                $eot_date_notified = \Carbon\Carbon::parse($search)->format('Y-m-d');
                $variations->whereDate('date_approval', $eot_date_notified);
                $count->whereDate('date_approval', $eot_date_notified);
            }
        }
        if (!empty($request->input('columns.3.search.value'))) {
            $search = $request->input('columns.3.search.value');
            if (!empty($search)) {
                $date = explode('to', $search);
                if (isset($date[0]) && isset($date[1]) && !empty($date[0]) && !empty($date[1])) {
                    $start_date = \Carbon\Carbon::parse($date[0])->format('Y-m-d');
                    $end_date = \Carbon\Carbon::parse($date[1])->format('Y-m-d');
                    $variations->whereBetween('date_approval', [$start_date, $end_date]);
                    $count->whereBetween('date_approval', [$start_date, $end_date]);
                }
            }
        }
        if (!empty($request->input('columns.4.search.value'))) {
            $search = $request->input('columns.4.search.value');
            if (!empty($search)) {
                $variations->where('total_variation_claim', $search);
                $count->where('total_variation_claim', $search);
            }
        }
        if (!empty($request->input('columns.5.search.value'))) {
            $search = $request->input('columns.5.search.value');
            $variations->where('status', $search);
            if ($search == 1) {
                $variations->orWhere('status', 7);
            }
            $count->where('status', $search);
            if ($search == 1) {
                $count->orWhere('status', 7);
            }
        }
        if (!empty($request->input('columns.6.search.value'))) {
            $search = $request->input('columns.6.search.value');
            $variations->where('claim_no', $search);
            $count->where('claim_no', $search);
        }
        $totalData = $count->count();
        $totalFiltered = $count->count();
        $variations = $variations->offset($start)
                                ->limit($limit)
                                ->get();
        $data = [];
        if (!empty($variations)) {
            foreach ($variations as $row) {
                $status = match($row->status) {
                    1, 7 => '<span class="pending">Pending</span>',
                    2 => '<span class="approved">Approved</span>',
                    3 => '<span class="draft">Draft</span>',
                    4 => '<span class="paid">Paid</span>',
                    5 => '<span class="overdue">Overdue</span>',
                    6 => '<span class="part-paid">Part-Paid</span>',
                    default => '<span class="unknown">Unknown</span>',
                };
                $pdfUrl = route('admin.project.variation.download.pdf', $row->id);
                $edit_url = '';
                if (in_array($row->status, [1, 3, 7])) {
                    $route_url = route('admin.project.variation.edit', [$row->id, $row->project_id]);
                    $edit_url = "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Variation'> <i class='fa-solid fa-pencil'></i></a>";
                }
                $edit_url .= "
                    <a href='{$pdfUrl}' title='Download PDF'>
                        <i class='fa fa-file-pdf text-danger'></i>
                    </a>
                    ";
                $eot = ExtensionTime::where('variation_no', $row->id)->first();
                $eot_no = $eot ? $eot->id : '';
                $nestedData['variation_no'] = $row->id;
                $nestedData['description'] = $row->variation_description_location;
                $nestedData['date_notified'] = $row->date_approval ? \Carbon\Carbon::parse($row->date_approval)->format('d-m-Y') : '';
                $nestedData['submitted_value']= $row->total_variation_claim ? '$'.$row->total_variation_claim : '';
                $nestedData['approved_value'] = $row->approved_value ? '$'.$row->approved_value : '';
                $nestedData['status'] = $status; // HTML for colored badge/text (removed strip_tags)
                $nestedData['eot_no'] = $eot_no;
                $nestedData['date_approval'] = $row->date_approval;
                $nestedData['action'] = $edit_url;
                $data[] = $nestedData;
            }
        }
        $json_data = [
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data
        ];
        return response()->json($json_data);
    }
    public function CreateVariation($id){
        $project = Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        $step_mode = 'add';
        if($project){
            $variation = Variation::with('variation_value')
            ->where('project_id',$project->id)
            ->where('created_by',Auth::user()->id)
            ->where('step', '!=', 2)
            ->first();
            $units = Units::where('status', 1)->select('id','name')->get();
            return view('admin.project.variation.create',compact('project','step_mode','variation', 'units'));
        } else{
            abort(401, "Project not found");
        }
    }
    public function EditVariation($id,$project_id){
        $project = Projects::with('client','pricing_schedules','assign_codes','materials')->find($project_id);
        $step_mode = 'edit';
        if($project){
            $variation = Variation::with('variation_value')
            ->where('project_id',$project->id)
            ->where('created_by',Auth::user()->id)
            ->where('id',$id)
            ->first();
            $units = Units::where('status', 1)->select('id','name')->get();
            return view('admin.project.variation.create',compact('project','step_mode','variation', 'units'));
        } else{
            abort(401, "Project not found");
        }
    }
    public function SaveVariation(Request $request,$id){
        if(isset($request->step)){
            switch ($request->step) {
                case 1:
                    $response = $this->Save($request,$id);
                break;
                case 2:
                   $response = $this->SaveVariationValues($request,$id);
                break;
            }
        }
        return response()->json($response,200);
    }
    public function Save($request,$id){
        $this->validate($request, [
            'project_name' => 'required',
            'project_no' => 'required',
            'principal' => 'required',
            'client_representative' => 'required',
            'neo_var_no' => 'required',
            'contract_no' => 'required',
            'description' => 'required',
        ]);
        $project = Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        if($project){
                $variation = "";
                if($request->variation_id > 0) {
                    $variation = Variation::where('id',$request->variation_id)->first();
                }
        $data = [
            'project_id' => $project->id,
            'principal' => $request->principal,
            'neo_var_no' => $request->neo_var_no,
            'client_var_no' => $request->client_var_no ?? '',
            'sep_portion' => $request->sep_portion ?? '',
            'rfi_ref_no' => $request->rfi_ref_no ?? '',
            'variation_description_location' => $request->description,
            'created_by' => Auth::user()->id,
        ];
                if($variation){
                    $variation->update($data);
                } else {
                    $data['step'] = 1;
                    $variation = Variation::create($data);
                }
                $response = ['success'=>true,'form_step'=>1,'message'=>'Variation Added.','project'=>$project,'variation'=>$variation];
        } else{
                $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>'','variation'=>''];
        }
        return $response;
    }
   
    public function SaveVariationValues($request,$id){
        $project = Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        if($project){
            $request->variation = array_values($request->variation);
            $total_variation_claim = array_reduce($request->variation, function($carry, $item) {
                if ($item['amount'] === null) {
                    return $carry;
                }
                return $carry + $item['amount'];
            }, 0);
            if(isset($request->variation) && !empty($request->variation)){
                foreach($request->variation as $key=>$item){
                    $data = [
                        'variation_id' => $request->variation_id ,
                        'variation_detail' => $item['value_detail'],
                        'qty' => $item['qty'],
                        'unit' => $item['unit'],
                        'rate' => $item['rate'],
                        'amount' => $item['amount'],
                    ];
                    $variationValue = "";
                    if($request->variation_id && $item['variation_value_id'] > 0) {
                        $variationValue = VariationValues::where('variation_id', $request->variation_id)
                                                ->where('id', $item['variation_value_id'])
                                                ->first();
                    }
                    if($variationValue){
                        $variationValue->update($data);
                    }else{
                        VariationValues::create($data);
                    }
                }
            }
            $variation = Variation::find($request->variation_id);
            if($variation){
                if($request->hasFile('user_signature')) {
                    $fileName = time().'_'.$request->user_signature->getClientOriginalName();
                    $path = $request->file('user_signature')->store('public/variation/'.$id);
                    $user_signature = basename($path);
                } else {
                    $user_signature = $variation->user_signature;
                }

                // Fixed date_approval handling + status logic
                $date_approval = $request->filled('date_approval') ? \Carbon\Carbon::parse($request->date_approval)->format('Y-m-d') : null;
                $status = 1; // default = pending
                if ($request->event == 'draft') {
                    $status = 3; // draft
                    $date_approval = null; // force null for draft
                } elseif ($request->filled('date_approval')) {
                    $status = 2; // approved
                }

                $data = [
                    'total_variation_claim'=>$total_variation_claim,
                    'claim_no'=>$request->claim_no,
                    'number_of_day'=>$request->number_of_day,
                    'supervison_recovery'=>$request->supervison_recovery,
                    'supervison_recovery_above'=>$request->supervison_recovery_above,
                    'prepared_by'=>$request->prepared_by,
                    'user_signature'=>$user_signature ?? '',
                    'date_approval'=>$date_approval,
                    'step'=>2,
                    'status'=>$status
                ];
                $variation->update($data);
            }
            $response = ['success'=>true,'form_step'=>1,'message'=>'Variation Added.','project'=>$project,'variation'=>$variation];
        } else {
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>'','variation'=>''];
        }
        return $response;
    }
    public function DownloadVariation(Request $request, $id){
        $project = Projects::find($id);
        if (!$project) {
            abort(401, "Project not found");
        }
        $variation = Variation::with('variation_value')->where(['project_id'=>$project->id,'created_by'=>Auth::user()->id])->get();
        $fileName = $project->project_number.'_variation' . '.xlsx';
        return Excel::download(new VariationExport($variation), $fileName);
    }
   
    public function VariationStatusUpdate(Request $request) {
        $variation = Variation::find($request->id);
        if ($variation) {
            $variation->status = $request->status;
            $variation->save();
            session()->flash('success', 'Status updated successfully.');
            return response()->json(['type' => 'success', 'message' => 'Status updated successfully.']);
        }
        session()->flash('error', 'Something went wrong.');
        return response()->json(['type' => 'error', 'message' => 'Something went wrong.'], 404);
    }
}