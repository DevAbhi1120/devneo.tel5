<?php

namespace App\Http\Controllers\ProjectEngineerManager;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\{User,Clients,Projects,Settings,GstRates,ProjectCodeCategories,ProjectPricingSchedules,ProjectAssignCodes,ProjectMaterials,ProjectPlants,ProjectLabours,ClaimPaymentSummaries,Variation,VariationValues,ExtensionTime,Units};
use App\Http\Traits\{ClientTrait, UserTrait, SettingTrait,ProjectTrait,ProjectConfigurationTrait};
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VariationExport;
use Carbon\Carbon;
use DB;


class VariationController extends Controller
{
    use ClientTrait,UserTrait,SettingTrait,ProjectTrait,ProjectConfigurationTrait;

    public function getVariationList($id){
        $count              =  Variation::with('variation_value')->where('project_id',$id)->where('created_by',Auth::user()->id)->count();
        $project            =  Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        if($project){
            return view('project_engineer.project.variation.index',compact('project','count'));
        }
        else{
            abort(401, "Project not found");
        }
    }


    public function getVariationDatatableList(Request $request,$id){
        // $columns        =     array(
        //                             0 =>'id',
        //                             1 =>'project_id ',
        //                             2 =>'principal',
        //                             3 =>'neo_var_no',
        //                             4 =>'status',
        //                             5 =>'approved_value',
        //                             6 =>'eot_no',
        //                             7 =>'action'
        //                         );
        $columns        =     array( 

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


        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');

        $count            = Variation::where('project_id',$id);
        $variations       = Variation::where('project_id',$id);

        if(!empty($request->input('columns.0.search.value'))){
            $search          =   $request->input('columns.0.search.value');
            if(!empty($search) && is_numeric($search)){
                $variation_id = $search;
                $variations->where('id', $variation_id);
                $count->where('id', $variation_id);
            }
            if($search == 'id_asc'){
                $variations->orderBy('id', 'ASC');
            }else if($search == 'id_desc'){
                $variations->orderBy('id', 'DESC');
            }
        }
        if(!empty($request->input('columns.1.search.value'))){
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $description = $search;
                $variations->where('variation_description_location','like', '%'.$description.'%');
                $count->where('variation_description_location','like', '%'.$description.'%');
            }
        }

        if(!empty($request->input('columns.2.search.value'))){
            $search          =   $request->input('columns.2.search.value');
            if(!empty($search)){
                $eot_date_notified =  \Carbon\Carbon::parse($search)->format('Y-m-d');
                $variations->whereDate('date_approval', $eot_date_notified);
                $count->whereDate('date_approval', $eot_date_notified);
            }
        }

        if(!empty($request->input('columns.3.search.value'))){
            $search = $request->input('columns.3.search.value');

            if (!empty($search)) {
                $date = explode('to', $search);
                if (isset($date[0]) && isset($date[1]) && !empty($date[0]) && !empty($date[1])) {
                    $start_date = \Carbon\Carbon::parse($date[0])->format('Y-m-d');
                    $end_date   = \Carbon\Carbon::parse($date[1])->format('Y-m-d');

                    $variations->where('date_approval', '>=', $start_date)
                        ->where('date_approval', '<=', $end_date);

                    $count->where('date_approval', '>=', $start_date)
                        ->where('date_approval', '<=', $end_date);
                }
            }

        }

        if(!empty($request->input('columns.4.search.value'))){
            $search          =   $request->input('columns.4.search.value');
            if(!empty($search)){
                $submitted_value = $search;
                $variations->where('total_variation_claim', $submitted_value);
                $count->where('total_variation_claim', $submitted_value);
            }
        }


        if(!empty($request->input('columns.5.search.value'))){
            $search          =   $request->input('columns.5.search.value');
            if(!empty($search)){
                $variation_status = $search;
                $variations->where('status', $variation_status);
                if($variation_status== 1){
                    $variations->where('status', $variation_status);
                    $variations->orWhere('status', 7);
                }
                $count->where('status', $variation_status);
            }
        }

        if(!empty($request->input('columns.6.search.value'))){
            $search          =   $request->input('columns.6.search.value');
            if(!empty($search)){
                $variation_eot_no = $search;
                $variations->where('claim_no', $variation_eot_no);
                $count->where('claim_no', $variation_eot_no);
            }
        }

        $totalData              = $count->count();
        $totalFiltered          = $count->count();
        $variations             = $variations->offset($start)
        ->limit($limit)->get();

        $data = array();
        if(!empty($variations)){
            $i = 0;
            foreach ($variations as $row){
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
                }else if($row->status == 7){
                    $status                         = '<span class="pending">Pending</span>';
                }

                $edit_url                           = '';
                if($row->status == 7 || $row->status == 1){
                    $route_url                       = route('project.engineer.project.variation.edit',[$row->id,$row->project_id]);
                    $edit_url                        = "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Variation'> <i class='fa-solid fa-pencil'></i></a>";
                }


                // $eot                                    =   ExtensionTime::where('variation_no',$row->id)->first();
                // $eot_no                                 =   '';
                // if($eot){
                //     $eot_no                             =  $eot->id;
                // }
                // $nestedData['variation_no']             =   $row->id;
                // $nestedData['description']              =   $row->variation_description_location;
                // $nestedData['date_notified']            =   \Carbon\Carbon::parse($row->date_approval)->format('d-m-Y');
                // $nestedData['submitted_value']          =   $row->total_variation_claim;
                // $nestedData['approved_value']           =   '';
                // $nestedData['status']                   =   $status;
                // $nestedData['eot_no']                   =   $eot_no;
                // $nestedData['action']                   =   $edit_url ?? '';
                // $data[]                                 =   $nestedData;
                $eot                                    =   ExtensionTime::where('variation_no',$row->id)->first();

                $eot_no                                 =   '';

                if($eot){

                    $eot_no                             =  $eot->id;

                }

                $nestedData['variation_no']             =   $row->id;

                $nestedData['description']              =   $row->variation_description_location;

                $nestedData['date_notified']            =   \Carbon\Carbon::parse($row->date_approval)->format('d-m-Y');

                $nestedData['submitted_value']          =   $row->total_variation_claim;

                $nestedData['approved_value']           =   '';

                $nestedData['status']                   =   $row->status;

                $nestedData['eot_no']                   =   $eot_no;

                $nestedData['date_approval']            =   $row->date_approval;

                $nestedData['action']                   =   $edit_url ?? '';

                $data[]                                 =   $nestedData;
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

    public function CreateVariation($id){
        $project      = Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        $step_mode    = 'add';
        if($project){
            $variation = Variation::with('variation_value')
            ->where('project_id',$project->id)
            ->where('created_by',Auth::user()->id)
            ->where('step', '!=', 2)
            ->first();
             $units = Units::where('status', 1)->select('id','name')->get();
            return view('project_engineer.project.variation.create',compact('project','step_mode','variation', 'units'));
        }
        else{
            abort(401, "Project not found");
        }
    }

    public function EditVariation($id,$project_id){
        $project      = Projects::with('client','pricing_schedules','assign_codes','materials')->find($project_id);
        $step_mode    = 'edit';
        if($project){
            $variation = Variation::with('variation_value')
            ->where('project_id',$project->id)
            ->where('created_by',Auth::user()->id)
            ->where('id',$id)
            ->first();
          $units = Units::where('status', 1)->select('id','name')->get();

            return view('project_engineer.project.variation.create',compact('project','step_mode','variation', 'units'));
        }
        else{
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
                   $response  = $this->SaveVariationValues($request,$id);
                break;
            }
        }
        return response()->json($response,200);
    }

    public function Save($request,$id){
        $this->validate($request, [
            'project_name'                  => 'required',
            'project_no'                    => 'required',
            'principal'                     => 'required',
            'client_representative'         => 'required',
            'neo_var_no'                    => 'required',
            // 'client_var_no'                 => 'required',
            // 'sep_portion'                   => 'required',
            //'rfi_ref_no'                    => 'required',
            'contract_no'                   => 'required',
            'description'                   => 'required',
        ]);
        $project      = Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);

        if($project){
                $variation  = Variation::where('id',$request->variation_id)->first();
                $data       =   [
                                    'project_id'                         =>  $project->id,
                                    'principal'                          =>  $request->principal,
                                    'neo_var_no'                         =>  $request->neo_var_no,
                                    'client_var_no'                      =>  $request->client_var_no,
                                    'sep_portion'                        =>  $request->sep_portion,
                                    'rfi_ref_no'                         =>  $request->rfi_ref_no,
                                    'variation_description_location'     =>  $request->description,
                                    'created_by'                         =>  Auth::user()->id,
                                ];
                if($variation){
                    $variation->update($data);
                }else{
                    $data['step']  =  1;
                    $variation     =  Variation::create($data);
                }

                $response  = ['success'=>true,'form_step'=>1,'message'=>'Variation Added.','project'=>$project,'variation'=>$variation];
        }
        else{
                $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>'','variation'=>''];
        }
        return $response;
    }
    public function SaveVariationValues($request,$id){

        $project      = Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        if($project){
            $total_variation_claim  = array_reduce($request->variation, function($carry, $item) {
                if ($item['amount'] === null) {
                    return $carry;
                }
                return $carry + $item['amount'];
            });

            if(isset($request->variation) && !empty($request->variation)){
                foreach($request->variation as $key=>$item){
                    $data                   =   [
                                                    'variation_id'                  =>  $request->variation_id ,
                                                    'variation_detail'              =>  $item['value_detail'],
                                                    'qty'                           =>  $item['qty'],
                                                    'unit'                          =>  $item['unit'],
                                                    'rate'                          =>  $item['rate'],
                                                    'amount'                        =>  $item['amount'],
                                               ];

                    $variationValue         = VariationValues::find($key);

                    if($variationValue){
                        $variationValue->update($data);
                    }else{
                        VariationValues::create($data);
                    }
                }
            }

            $variation  = Variation::find($request->variation_id);
            if($variation){
                if($request->hasFile('user_signature')) {
                    $fileName                    = time().'_'.$request->user_signature->getClientOriginalName();
                    $path                        = $request->file('user_signature')->store('public/variation/'.$id);
                    $user_signature              = basename($path);
                }

                if($request->event == 'draft'){
                    $status =  7;
                }else{
                    $status =  1;
                }
                $data = [
                            'total_variation_claim'=>$total_variation_claim,
                            'eot_no'=>$request->eot_no,
                            'approved_value'=>$request->approved_value,
                            'claim_no'=>$request->claim_no,
                            'number_of_day'=>$request->number_of_day,
                            'supervison_recovery'=>$request->supervison_recovery,
                            'supervison_recovery_above'=>$request->supervison_recovery_above,
                            'prepared_by'=>$request->prepared_by,
                            'user_signature'=>$user_signature ?? '',
                            'date_approval'=>\Carbon\Carbon::parse($request->date_approval)->format('Y-m-d'),
                            'step'=>2,
                            'status'=>$status
                        ];
                $variation->update($data);
            }
            $response  = ['success'=>true,'form_step'=>1,'message'=>'Variation Added.','project'=>$project,'variation'=>$variation];
        }else{
            $response  = ['success'=>false,'message'=>'Oops Something went wrong','project'=>'','variation'=>''];
        }
        return $response;
    }

    public function DownloadVariation(Request $request, $id){
        $project = Projects::find($id);
        if (!$project) {
            abort(401, "Project not found");
        }
        $variation =  Variation::with('variation_value')->where(['project_id'=>$project->id,'created_by'=>Auth::user()->id])->get();
        $fileName  = $project->project_number.'_variation' . '.xlsx';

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
        session()->flash('error', 'Something went wrongqq.');
        return response()->json(['type' => 'error', 'message' => 'Something went wrong.'], 404);
    }
}
