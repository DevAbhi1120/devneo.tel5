<?php



namespace App\Http\Controllers\Hseq;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Session;

use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Str;

use App\Models\{User,Clients, Projects, Settings,GstRates,ProjectCodeCategories,ProjectPricingSchedules,ProjectAssignCodes,ProjectMaterials,ProjectPlants,ProjectLabours,ClaimPaymentSummaries,ClaimProgressSchedules,ClaimApprovalVariations,LessCertifiedClaims};

use App\Http\Traits\{ClientTrait, UserTrait, SettingTrait,ProjectTrait,ProjectConfigurationTrait};

use Illuminate\Validation\Rule;

use Maatwebsite\Excel\Facades\Excel;

use App\Exports\ClaimProgressSummaryExport;

use Carbon\Carbon;





class ClaimProgressScheduleController extends Controller

{

    use ClientTrait,UserTrait,SettingTrait,ProjectTrait,ProjectConfigurationTrait;

    public function CreateClaim($id){

        $project = Projects::with('client')->find($id);
        $projectCodes = ProjectCodeCategories::get();

        if (!$project) {

            abort(401, "Project not found");

        }else{

            $gst_rates                          =   GstRates::all();

            $approval_variations                =   $this->getPlusApprovalVariations($project);

            $less_certifiedClaims               =   $this->getLessPreviouslyCertifiedClaims($project);

            $sum_revised_contract_value         =   $approval_variations['sum_revised_contract_value'];

            $data['contract_value']             =   $project->contract_value; 

            $data['approval_variations']        =   $approval_variations;  

            $data['value_of_work_completed']    =   $sum_revised_contract_value;  

            $data['less_certified_claims']      =   $less_certifiedClaims; 

            return view('hseq.project.claim_summary.create_claim_progress_schedule',compact('project','gst_rates','data','projectCodes'));

        }

    }

    public function StoreClaim(Request $request,$id){

            $this->validate($request, [

                'period_end'                    => 'required|date',

                'total_amount_claim'            => 'required',

                'invoice_total'                 => 'required',

                'claim_user_signature'          => 'required:mimes:png,jpg,jpeg',

            ]);

           

            $project                            = Projects::find($id);

            $project_id                         = $project->id;

            if($project){

                if($request->hasFile('claim_user_signature')) {

                    $fileName                    = time().'_'.$request->claim_user_signature->getClientOriginalName();

                    $path                        = $request->file('claim_user_signature')->store('public/claim-progress-schedule/'.$project_id);

                    $signature                   = basename($path);

                }

    

                $data                       =    [

                                                    'project_id'            =>  $project_id,

                                                    'period_end'            =>  Carbon::parse($request->period_end)->format('Y-m-d'),

                                                    'total_amount_claim'    =>  $request->total_amount_claim,

                                                    'invoice_total'         =>  $request->invoice_total,

                                                    'user_signature'        =>  $signature ?? '',

                                                    'applied_date'          =>  Carbon::parse($request->claim_date)->format('Y-m-d'),

                                                    'created_by'            =>  Auth::user()->id,

                                                ];

    

                $claim_progress_schedule    = ClaimProgressSchedules::create($data);

    

                $claim_approval_variations = $request->contract_adjustment;

               

    

                if(is_array($claim_approval_variations) && count($claim_approval_variations) > 0){

                    foreach ($claim_approval_variations as $key => $item) {

                        $project_variation_date             = $request->project_variation_date;

                        $project_variation_date             = $project_variation_date[$key];

                        $data['cid']                        = $claim_progress_schedule->id;

                        $data['revised_contract_value']     = $request->revised_contract_value;

                        $data['project_variation_date']     = \Carbon\Carbon::parse($project_variation_date)->format('Y-m-d');

                        $data['value_of_work_completed']    = $request->value_of_work;

    

                       ClaimApprovalVariations::create($data);

                    }

                }

    

                $less_certified_claims = $request->progress_claim_approval_value;

                if(is_array($less_certified_claims) && count($less_certified_claims) > 0){

                    foreach ($less_certified_claims as $key => $item) {

                        $payment_received           = $request->progress_claim_payment_recieved;

                        $payment_received           = $payment_received[$key];

                        $data['cid']                = $claim_progress_schedule->id;

                        $data['approved_value']     = $item;

                        $data['payment_received']   = \Carbon\Carbon::parse($payment_received)->format('Y-m-d');

                        LessCertifiedClaims::create($data);

                    }

                }

    

                return redirect()->route('hseq.project.claim.summary',[$id])->with('success','Claim Added Successfully');

    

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

       

        return view('hseq.project.claim_summary.claim_payment_summary_list',compact('claim_count','project','id'));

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

