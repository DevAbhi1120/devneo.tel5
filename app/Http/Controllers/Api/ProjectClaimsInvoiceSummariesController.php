<?php



namespace App\Http\Controllers\Api;



use Illuminate\Http\Request;

use App\Http\Controllers\Api\BaseController as BaseController;

use App\Models\{User,Clients, Projects, Settings,TimesheetDailySummaries,ProjectCodeCategories,ProjectPricingSchedules,ProjectAssignCodes,ProjectMaterials,ProjectPlants,ProjectLabours,ClaimPaymentSummaries,Variation,VariationValues,ClaimProgressSchedules,ClaimApprovalVariations,LessCertifiedClaims,ProjectClaimsInvoices,JobTimesheets,Units,ProjectClaimsInvoiceJobs,ProjectClaimsInvoiceSummaries,GstRates};

use App\Http\Traits\{ClientTrait, UserTrait, SettingTrait,ProjectTrait,ProjectConfigurationTrait};

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Carbon;

use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Str;

use Maatwebsite\Excel\Facades\Excel;

use App\Imports\PricingSchedule;

use Illuminate\Validation\Rule;

use App\Exports\VariationExport;

use DB;

use Validator;



class ProjectClaimsInvoiceSummariesController extends BaseController

{

    use ClientTrait,UserTrait,SettingTrait,ProjectTrait,ProjectConfigurationTrait;



    public $successStatus   = 200;

    public $errorValidation = 404;

    public $errorStatus     = 400;

    /**

     * User get manager list form

     *

     * @return \Illuminate\Http\Response

     */

    

   



    public function ProjectClaimsTaxInvoice(Request $request){

     

        try{

            $validator = Validator::make($request->all(), [

                'project_id'    => 'required|exists:projects,id',

            ]);



            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }

          

            $responseData =  null;

            $user         =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $project      =  Projects::with('client','pricing_schedules','assign_codes','materials')->where(['id'=>$request->project_id])->first();

          

            if($project){

                $claimProgressSchedules =   ClaimProgressSchedules::where(['project_id'=>$request->project_id,'created_by'=>Auth::user()->id])->get();

                $latestInvoice          =   ProjectClaimsInvoices::orderBy('id', 'desc')->first();

                $latestID               =   $latestInvoice ? $latestInvoice->id : 1;     

                $payment_terms          =   $this->getPaymentTerms();

                $paymentTermArr         =   [];

                //$timeSheetIds           =   TimesheetDailySummaries::where('project_id', $request->project_id)->pluck('tid')->unique()->toArray();

                //$job_ids                =   JobTimesheets::whereIn('tid', $timeSheetIds)->pluck('job_id')->unique()->toArray();

                $job_ids                = JobTimesheets::join('timesheet_daily_summaries', 'job_timesheets.tid', '=', 'timesheet_daily_summaries.tid')

                                            ->where('timesheet_daily_summaries.project_id', $request->project_id)

                                            ->pluck('job_timesheets.job_id')

                                            ->unique()

                                            ->toArray();



                $jobs_numbers           =   getJobNumbers();

                $job_ids_count          =   count($job_ids);

                $matching_jobs          =   collect($jobs_numbers)->whereIn('value', $job_ids)->all();

                if($payment_terms){

                    foreach ($payment_terms as $key => $term) {

    

                        if(is_numeric($term->value)){

                            $value = $term->value.' Days';

                        }else{

                            $value = $term->value;

                        }

                       $paymentTermArr[] = ['id'=>$term->id,'value'=>$value];

                    }

                    $paymentTermArr[] = ['id'=>8,'value'=>'Other'];

                }



               $jobArr  = [];

                foreach ($matching_jobs as $key => $row) {

                   $jobArr[] = [

                    'value' =>$row->value,

                    'label' =>$row->label,

                    'payment_term' =>$paymentTermArr,

                   ];

                }

            

                $data['client_address']               =   $project->client->client_address ; 

                $data['client_abn']                   =   $project->client->client_abn ; 

                $data['client_representative']        =   $project->client_representative;

                $data['invoice_no']                   =   $latestID;

                $data['gst_percentage']               =   GstRates::orderBy('id','DESC')->first()->rate;

                if($job_ids_count > 0){

                    $data['jobs']                     =   $jobArr;

                }else{

                    $data['jobs']                     =   [];

                }

                

                $data['units']                        =   Units::where('type',1)->get();

               

            }else{

                return $this->notAcceptable(__('Invalid project id'));

            }

            

            

            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => "",

                'data'         => $data

               

            ], $this->successStatus);

           

            

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }





    public function ProjectClaimsTaxInvoiceSave(Request $request){

        try{

            $validator = Validator::make($request->all(), [

                'project_id'                    => 'required|exists:projects,id',

                'work_purchase_no'              => 'required',

                'job_data'                      => 'required',

                'tax_summary'                   => 'required',

                'sub'                           => 'required',

                'gst'                           => 'required',

                'total'                         => 'required',

               

            ]);

            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }

            

            $user                   =   Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $user_id                =   $user->id;

            $project_id             =   $request->project_id;

            $current_date           =   date('Y-m-d');

            $latestInvoice          =   ProjectClaimsInvoices::orderBy('id', 'desc')->first();

            $invoice_no             =   $latestInvoice ? $latestInvoice->id : 1;     

            

            $data               =  [

                                        'project_id'            =>  $project_id,

                                        'invoice_date'          =>  \Carbon\Carbon::parse($current_date)->format('Y-m-d'),

                                        'invoice_no'            =>  $invoice_no,

                                        'work_purchase_no'      =>  $request->work_purchase_no,

                                        'sub_total'             =>  $request->sub,

                                        'gst'                   =>  $request->gst,

                                        'total'                 =>  $request->total,

                                        'created_by'            =>  Auth::user()->id,

                                        'updated_by'            =>  Auth::user()->id,

                                    ];

           $invoice            =  ProjectClaimsInvoices::create($data);

        

            $job_data           = $request->job_data;                            

            $job_data           = json_decode($job_data,true);  



            $job_ids            = JobTimesheets::join('timesheet_daily_summaries', 'job_timesheets.tid', '=', 'timesheet_daily_summaries.tid')

            ->where('timesheet_daily_summaries.project_id', $request->project_id)

            ->pluck('job_timesheets.job_id')

            ->unique()

            ->toArray();



            $jobs_numbers           =   getJobNumbers();

            $job_ids_count          =   count($job_ids);

            $matching_jobs          =   collect($jobs_numbers)->whereIn('value', $job_ids)->all();

            $jobArr                 = [];

            foreach ($job_data as $key => $row) {

                $id         = $row['selectedPayment']['id'];

                $jobArr[]   = [

                                'payment_term'       => $id,

                                'payment_term_other' => $row['otherController'],

                                'jobs'               => $matching_jobs

                             ];

            }

          

            $job_data_count     = count($jobArr);



            if ($jobArr > 0) {

                foreach ($jobArr as $jobItem) {

                    $jobs = $jobItem['jobs'];

                    $payment_term = isset($jobItem['payment_term']) ? $jobItem['payment_term'] : null;

                    $payment_term_other = isset($jobItem['payment_term_other']) ? $jobItem['payment_term_other'] : null;

            

                    foreach ($jobs as $row) {

                        $data = [

                            'claim_invoice_id' => $invoice->id,

                            'job_id' => $row->value, // Use $row->value instead of $row['value']

                            'job_code' => $row->label, // Use $row->label instead of $row['label']

                            'payment_term' => $payment_term,

                            'payment_term_other' => $payment_term_other,

                        ];

            

                        ProjectClaimsInvoiceJobs::create($data);

                    }

                }

            }

            

            



            $tax_summary           = $request->tax_summary;                            

            $tax_summary           = json_decode($tax_summary,true);  

            $tax_summary_count     = count($tax_summary);



           

            if($tax_summary_count > 0){

                

                foreach ($tax_summary as $key => $tax) {

                    $data      = [

                                    'claim_invoice_id'      =>  $invoice->id,

                                    'qty'                   =>  $tax['qty'],

                                    'description'           =>  $tax['description'],

                                    'unit'                  =>  $tax['unit']['id'],

                                    'rate'                  =>  $tax['rate'],

                                    'value'                 =>  $tax['value'],

                                ];      

                  ProjectClaimsInvoiceSummaries::create($data);

                }

            }



        return response()->json([

            'status'       => true,

            'statusCode'   => $this->successStatus,

            'message'      => __("Invoice tax added successfully"),

            'data'         => $invoice

        ], $this->successStatus);



        }catch (\Exception $e) {

           return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }

}