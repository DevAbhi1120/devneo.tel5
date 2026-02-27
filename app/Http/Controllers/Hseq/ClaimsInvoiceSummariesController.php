<?php

namespace App\Http\Controllers\Hseq;
use App\Http\Controllers\Controller;
use App\Models\{User,Clients,Projects,Settings,TimesheetDailySummaries,ProjectCodeCategories,ProjectPricingSchedules,ProjectAssignCodes,ProjectMaterials,ProjectPlants,ProjectLabours,ClaimPaymentSummaries,Variation,VariationValues,ClaimProgressSchedules,ClaimApprovalVariations,LessCertifiedClaims,ProjectClaimsInvoices,JobTimesheets,Units,ProjectClaimsInvoiceJobs,ProjectClaimsInvoiceSummaries,GstRates};
use App\Http\Traits\{ClientTrait, UserTrait, SettingTrait,ProjectTrait,ProjectConfigurationTrait};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;


class ClaimsInvoiceSummariesController extends Controller
{
    use ClientTrait,UserTrait,SettingTrait,ProjectTrait,ProjectConfigurationTrait;

    public function getInvoiceSummary($id){
        $project            = Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        if($project){
            $count          = ProjectClaimsInvoices::where('project_id',$id)->count();
            return view('hseq.project.invoice_summary.index',compact('project','count'));
        }
        else{
            abort(401, "Project not found");
        }
    }

    public function CreateInvoiceSummary($id){
        return redirect()->route('hseq.project.invoice.summary',[$id])->with('error','You are not authorised for add invoice');

        $project = Projects::with('client')->find($id);
        if (!$project) {
            abort(401, "Project not found");
        }else{
            $latestInvoice          =   ProjectClaimsInvoices::orderBy('id', 'desc')->first();
            $invoice_no             =   $latestInvoice ? $latestInvoice->id : 1; 
            $invoice_no             =   $invoice_no + 1;

            $job_ids                =   JobTimesheets::join('timesheet_daily_summaries', 'job_timesheets.tid', '=', 'timesheet_daily_summaries.tid')
                                        ->where('timesheet_daily_summaries.project_id', $id)->pluck('job_timesheets.job_id')
                                        ->unique()->toArray();

            $jobs_numbers           =   getJobNumbers();
            $job_ids_count          =   count($job_ids);
            $jobs                   =   collect($jobs_numbers)->whereIn('value', $job_ids)->all();


            $payment_terms          = $this->getPaymentTerms();
            $responseData           = [];
            if($payment_terms){
                foreach ($payment_terms as $key => $term) {
                    if(is_numeric($term->value)){
                        $value = $term->value.' Days';
                    }else{
                        $value = $term->value;
                    }
                    $responseData[] = ['id'=>$term->id,'value'=>$value];
                }
                $responseData[] = ['id'=>8,'value'=>'Other'];
                $terms          = $responseData;
            }

            $units              = Units::all();
            $gst                = GstRates::first();
            return view('hseq.project.invoice_summary.create',compact('project','invoice_no','jobs','terms','units','gst'));
        }
    }

    public function StoreInvoiceSummary(Request $request,$id){
         
        $this->validate($request, [
                'work_purchase_no'      => 'required',
                'invoice_date'          => 'required|date',
        ]);
         $project        = Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
         if($project){
            $gst                =  GstRates::first();
            $data               =  [
                                        'project_id'        =>  $id,
                                        'invoice_date'      =>  \Carbon\Carbon::parse($request->invoice_date)->format('Y-m-d'),
                                        'invoice_no'        =>  $request->invoice_number,
                                        'work_purchase_no'  =>  $request->work_purchase_no,
                                        'sub_total'         =>  $request->sub_total,
                                        'gst'               =>  $gst->rate ?? '',
                                        'total'             =>  $request->grand_total,
                                        'created_by'        =>  Auth::user()->id,
                                        'updated_by'        =>  Auth::user()->id,
                                    ];

            $invoice            =  ProjectClaimsInvoices::create($data);
            if(!empty($request->job_no) && is_array($request->job_no)){
                foreach ($request->job_no as $key=>$row) {
                    $paymentTerm        = $request->payment_term[$key] ?? ''; 
                    $payment_term_other = $request->payment_term_other[$key] ?? ''; 

                    $data = [
                                'claim_invoice_id'   => $invoice->id,
                                'job_id'             => $row, 
                                'job_code'           => getInvoiceJobInfo($row), 
                                'payment_term'       => $paymentTerm,
                                'payment_term_other' => $payment_term_other,
                            ];
        
                    ProjectClaimsInvoiceJobs::create($data);
                }
            }

            if(!empty($request->invoice) && is_array($request->invoice)){
                
                foreach ($request->invoice as $key => $tax) {
                    $data      = [
                                    'claim_invoice_id'      =>  $invoice->id,
                                    'qty'                   =>  $tax['qty'],
                                    'description'           =>  $tax['description'],
                                    'unit'                  =>  $tax['unit'],
                                    'rate'                  =>  $tax['rate'],
                                    'value'                 =>  $tax['value'],
                                ];      
                  ProjectClaimsInvoiceSummaries::create($data);
                }
            }
            return redirect()->route('hseq.project.invoice.summary',[$id])->with('success','Invoice summary added successfully');
        }else{
            return redirect()->route('hseq.project.invoice.summary',[$id])->with('error','Project id not found');

        }

    }


    public function EditInvoiceSummary($project_id,$invoice_id){
        return redirect()->route('hseq.project.invoice.summary',[$project_id])->with('error','You are not authorized to edit the invoice');

        $project = Projects::with('client')->find($project_id);
        $invoice = ProjectClaimsInvoices::with('jobs','summary')->find($invoice_id);
        
        if (!$project) {
            abort(400, "Project not found");
        }else if (!$invoice) {
            abort(400, "Invoice summary not found");
        }
        else{
            $latestInvoice          =   ProjectClaimsInvoices::orderBy('id', 'desc')->first();
            $invoice_no             =   $latestInvoice ? $latestInvoice->id : 1; 
            $invoice_no             =   $invoice_no + 1;

            $job_ids                =   JobTimesheets::join('timesheet_daily_summaries', 'job_timesheets.tid', '=', 'timesheet_daily_summaries.tid')
                                        ->where('timesheet_daily_summaries.project_id', $project_id)->pluck('job_timesheets.job_id')
                                        ->unique()->toArray();

            $jobs_numbers           =   getJobNumbers();
            $job_ids_count          =   count($job_ids);
            $jobs                   =   collect($jobs_numbers)->whereIn('value', $job_ids)->all();


            $payment_terms          = $this->getPaymentTerms();
            $responseData           = [];
            if($payment_terms){
                foreach ($payment_terms as $key => $term) {
                    if(is_numeric($term->value)){
                        $value = $term->value.' Days';
                    }else{
                        $value = $term->value;
                    }
                    $responseData[] = ['id'=>$term->id,'value'=>$value];
                }
                $responseData[] = ['id'=>8,'value'=>'Other'];
                $terms          = $responseData;
            }

            $units              = Units::all();
            $gst                = GstRates::first();
            return view('hseq.project.invoice_summary.edit',compact('project','invoice_no','jobs','terms','units','gst','invoice'));
        }
    }


    public function UpdateInvoiceSummary(Request $request,$project_id,$invoice_id){
        $this->validate($request, [
            'work_purchase_no'      => 'required',
            'invoice_date'          => 'required|date',
        ]);
        $invoice        = ProjectClaimsInvoices::with('jobs','summary')->find($invoice_id);
        $project        = Projects::with('client','pricing_schedules','assign_codes','materials')->find($project_id);
        if($project && $invoice){
            $gst                =  GstRates::first();
            $data               =  [
                                        'project_id'        =>  $project_id,
                                        'invoice_date'      =>  \Carbon\Carbon::parse($request->invoice_date)->format('Y-m-d'),
                                        'invoice_no'        =>  $invoice_id,
                                        'work_purchase_no'  =>  $request->work_purchase_no,
                                        'sub_total'         =>  $request->sub_total,
                                        'gst'               =>  $gst->rate ?? '',
                                        'total'             =>  $request->grand_total,
                                        'created_by'        =>  Auth::user()->id,
                                        'updated_by'        =>  Auth::user()->id,
                                    ];
            $invoice->update($data);

            if(!empty($request->job_no) && is_array($request->job_no)){
                foreach ($request->job_no as $key=>$row) {
                    $paymentTerm                = $request->payment_term[$key] ?? ''; 
                    $payment_term_other         = $request->payment_term_other[$key] ?? ''; 
                    $data                       = [
                                                    'claim_invoice_id'   => $invoice->id,
                                                    'job_id'             => $row, 
                                                    'job_code'           => getInvoiceJobInfo($row), 
                                                    'payment_term'       => $paymentTerm,
                                                    'payment_term_other' => $payment_term_other,
                                                  ];
                    $ProjectClaimsInvoiceJob    = ProjectClaimsInvoiceJobs::where(['id'=>$key,'claim_invoice_id'=>$invoice->id])->first();
                    if($ProjectClaimsInvoiceJob){
                        $ProjectClaimsInvoiceJob->update($data);
                    }else{
                        ProjectClaimsInvoiceJobs::create($data);
                    }
                    
                }
            }

            if(!empty($request->invoice) && is_array($request->invoice)){
                
                foreach ($request->invoice as $key => $tax) {
                    $data      = [
                                    'claim_invoice_id'      =>  $invoice->id,
                                    'qty'                   =>  $tax['qty'],
                                    'description'           =>  $tax['description'],
                                    'unit'                  =>  $tax['unit'],
                                    'rate'                  =>  $tax['rate'],
                                    'value'                 =>  $tax['value'],
                                ];    
                                
                    $invoiceSummery = ProjectClaimsInvoiceSummaries::where(['id'=>$key,'claim_invoice_id'=>$invoice->id])->first();
                    if($invoiceSummery){
                        $invoiceSummery->update($data);
                    }else{
                        ProjectClaimsInvoiceSummaries::create($data);
                    }
                }
            }
            return redirect()->route('hseq.project.invoice.summary',[$project_id])->with('success','Invoice summary updated successfully');

        }else{
            return redirect()->route('hseq.project.invoice.summary',[$project_id])->with('error','something went wrong please try again');
        }
    }

    public function InvoiceSummaryDatatable(Request $request,$id){
        $columns        =   array( 
                                    0 =>'invoice_date', 
                                    1 =>'work_purchase_no', 
                                    2 =>'invoice_number', 
                                    3 =>'costed_invoice_to_value', 
                                    4 =>'invoice_status', 
                                    5 =>'action' 
                                );
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');

        $count            = ProjectClaimsInvoices::where('project_id',$id);
        $invoiceSummery   = ProjectClaimsInvoices::where('project_id',$id);

        if(!empty($request->input('columns.0.search.value'))){  
            $search          =   $request->input('columns.0.search.value');
            if(!empty($search) && is_numeric($search)){
                $eot_id = $search;
                $invoiceSummery->where('id', $eot_id);
                $count->where('id', $eot_id);
            }
            if($search == 'id_asc'){
                $invoiceSummery->orderBy('id', 'ASC');
            }else if($search == 'id_desc'){
                $invoiceSummery->orderBy('id', 'DESC');
            }
        }
        if(!empty($request->input('columns.1.search.value'))){  
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $description = $search;
                $invoiceSummery->where('case_of_delay','like', '%'.$description.'%');
                $count->where('case_of_delay','like', '%'.$description.'%');
            }
        }

        if(!empty($request->input('columns.2.search.value'))){  
            $search          =   $request->input('columns.2.search.value');
            if(!empty($search)){
                $eot_date_notified =  \Carbon\Carbon::parse($search)->format('Y-m-d');
                $invoiceSummery->whereDate('original_date_practical_completion', $eot_date_notified);
                $count->whereDate('original_date_practical_completion', $eot_date_notified);
            }
        }

        

        if(!empty($request->input('columns.4.search.value'))){  
            $search          =   $request->input('columns.4.search.value');
            if(!empty($search)){
                $number_of_day = $search;
                $invoiceSummery->where('number_of_day', $number_of_day);
                $count->where('number_of_day', $number_of_day);
            }
        }
        if(!empty($request->input('columns.5.search.value'))){  
            $search          =   $request->input('columns.5.search.value');
            if(!empty($search)){
                $eot_approved_day = $search;
                $invoiceSummery->where('number_of_day', $eot_approved_day);
                $count->where('number_of_day', $eot_approved_day);
            }
        }

        if(!empty($request->input('columns.6.search.value'))){  
            $search          =   $request->input('columns.6.search.value');
            if(!empty($search)){
                $eot_status = $search;
                $invoiceSummery->where('status', $eot_status);
                $count->where('status', $eot_status);
            }
        }

        if(!empty($request->input('columns.7.search.value'))){  
            $search          =   $request->input('columns.7.search.value');
            if(!empty($search)){
                $eot_variation_no = $search;
                $invoiceSummery->where('variation_no', $eot_variation_no);
                $count->where('variation_no', $eot_variation_no);
            }
        }
       
        $totalData              = $count->count();
        $totalFiltered          = $count->count();
        $invoiceSummery         = $invoiceSummery->offset($start)
        ->limit($limit)->orderBy('id','DESC')->get(); 
      
        $data = array();
        if(!empty($invoiceSummery)){
            $i = 0;
            foreach ($invoiceSummery as $row){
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
                if($row->status == 7 || $row->status = 1){
                    $route_url                       = route('hseq.project.edit.invoice.summary',[$row->project_id,$row->id]);
                    //$edit_url                        = "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Invoice'> <i class='fa-solid fa-pencil'></i></a>";
                    $edit_url                        = "<a href='javascript:void(0)' data-toggle='tooltip' data-placement='top' title='You are not authorized to edit the invoice'> <i class='fa-solid fa-pencil'></i></a>";
                }
                $nestedData['invoice_date']             =   \Carbon\Carbon::parse($row->invoice_date)->format('d-m-Y');
                $nestedData['work_purchase_no']         =   $row->work_purchase_no;
                $nestedData['invoice_number']           =   $row->invoice_no;
                $nestedData['costed_invoice_to_value']  =   $row->total;
                $nestedData['invoice_status']           =   $status;
                $nestedData['action']                   =   $edit_url;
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
}