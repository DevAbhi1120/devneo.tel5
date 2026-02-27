<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Projects,Documents,Forecasts,Variation,ProjectClaimsInvoices,ExtensionTime,ProjectPlants,ProjectCodeCategories,SupplierCategories,ProjectLabours,ClaimProgressSchedules};

class ProjectReportController extends Controller
{
    public function index(){
        return view('admin.report.project.index');
    }

    #@====Claim Project Register ===@#
    public function claimProjectRegister(){
        $claim_summaries = Projects::select('projects.project_name', 'cps.*')
                ->join('claim_payment_summaries as cps', 'cps.project_id', '=', 'projects.id')
                ->get();
        if (!$claim_summaries) {
            abort(401, "Project not found");
        }
        return view('admin.report.project.claim_register',compact('claim_summaries'));
    }

    #@====Invoice Summary ===@#
    public function invoiceSummary(){
        $invoiceSummery   = ProjectClaimsInvoices::orderBy('id','DESC')->get();
        $data = array();
        $i = 0;
        foreach ($invoiceSummery as $key => $row) {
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
                $route_url                       = route('admin.project.edit.invoice.summary',[$row->project_id,$row->id]);
                $edit_url                        = "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Invoice'> <i class='fa-solid fa-pencil'></i></a>";
            }
            $nestedData['invoice_date']             =   \Carbon\Carbon::parse($row->invoice_date)->format('d-m-Y');
            $nestedData['work_purchase_no']         =   $row->work_purchase_no;
            $nestedData['invoice_number']           =   $row->invoice_no;
            $nestedData['costed_invoice_to_value']  =   $row->total;
            $nestedData['invoice_status']           =   $status;
            $nestedData['action']                   =   $edit_url;
            $data[]                                 =   $nestedData;
        }
        return view('admin.report.project.invoice_summary',compact('invoiceSummery','data'));
    }

    #@====Variation Register ===@#
    public function variationRegister(){
        $allVariations=Variation::with('project_data')->get();
        return view('admin.report.project.variation_register',compact('allVariations'));
    }

    #@====Eot Register ===@#
    public function eotRegister(){
        $eots       =  ExtensionTime::with('project')->get();
        return view('admin.report.project.eot_register',compact('eots'));
    }

    #@====Plant Register ===@#
    public function plantRegister(){
        $plants=ProjectPlants::with('project','supplier_item')->get();
        $suppliers=SupplierCategories::where('status','1')->get();
        return view('admin.report.project.plant_register',compact('plants','suppliers'));
    }

    #@====Field Doc Register ===@#
    public function fieldDocRegister(){
        $allDocuments=Documents::select('documents.*','document_categories.title as category_title')->leftJoin('document_categories','document_categories.id','=','documents.category_id')->get();
        $allProjects=Projects::get();
        return view('admin.report.project.field_doc_register',compact('allDocuments','allProjects'));
    }

    #@====Labour Register ===@#
    public function labourRegister()
    {
        $allLabours=ProjectLabours::with('project')
        ->select('project_labours.*','user_emp_type.name as employee_name','project.project_name as project_name','labour_position.name as labour_position_name','supplier_category.name as supplier_category_name','project_region.name as project_region_name')
        ->leftJoin('user_employment_types as user_emp_type','user_emp_type.id','=','project_labours.employment_type')
        ->leftJoin('projects as project','project.id','=','project_labours.project_id')
        ->leftJoin('labour_positions as labour_position','labour_position.id','=','project_labours.position')
        ->leftJoin('supplier_categories as supplier_category','supplier_category.id','=','project_labours.employer_supplier')
        ->leftJoin('project_regions as project_region','project_region.id','=','project_labours.region_id')
        ->get();
        $allProjects=Projects::get();
        return view('admin.report.project.labour_register',compact('allLabours','allProjects'));
    }

    #@====Claim Progress Schedule ===@#
    public function claimProgressSchedule($id)
    {
        $getId=Projects::pluck('id')->first();
        $allProjects=Projects::get();
        $project     = Projects::with('client','pricing_schedules','assign_codes','materials')->find($getId);
        $claimProgressSchedules             =   ClaimProgressSchedules::with('approval_variation','less_certified_claim')->get();
        return view('admin.report.project.claim_progress_schedule',compact('claimProgressSchedules','project','allProjects'));
    }

    #@====Job Cost control ===@#
    public function jobCostControl($id){
        if(!empty($id)){
            $project    =   Projects::with('client','pricing_schedules','assign_codes','materials')->where('id',$id)->first();
            $projects   =   Projects::with('client','pricing_schedules','assign_codes','materials')->get();
        }else{
            $project    =   Projects::with('client','pricing_schedules','assign_codes','materials')->first();
            $projects   =   Projects::with('client','pricing_schedules','assign_codes','materials')->get();
        }
        if($project){
            $project_codes = ProjectCodeCategories::where('status', 1)->get();
            $project_id       = $project->id;
            if($project_codes){
                $job_control_jobs = $this->getJobCostControlList($project_id);
            }
            $allProjects=Projects::get();
            return view('admin.report.project.job_cost_control',compact('projects','project','job_control_jobs','allProjects'));
        }else{
            abort(404, "Project not found");
        }
    }

    #@====Forecasting Report ===@#
    public function forecastingReport(){
        $allSetup=Forecasts::with('project')->get();
        return view('admin.report.project.forecasting',compact('allSetup'));
    }

    public function getJobCostControlList($id)
    {
        $project =   Projects::with('client','pricing_schedules','assign_codes','materials')->where(['id'=>$id])->first();
        if($project)
        {
            $project_codes = ProjectCodeCategories::where('status', 1)->get();
            $project_id       = $project->id;
            if($project_codes)
            {
                $data                    = [];
                $total_contract_amount   =  0;
                $total_budget_amount     =  0;
                $total_cost_to_date      =  0;
                $total_current_margin    =  0;
                $total_final_cost        =  0;
                $total_budget_variance   =  0;
                foreach($project_codes as $row)
                {
                    $contract_amount           = getJccContractAmount($row->code_name,$project_id);
                    $budget_amount             = getJccBudgetAmount($row->code_name,$project_id);
                    $cost_to_date              = getJccCostToDate($row->code_name,$project_id);
                    $percentage_complete       = getJccPercentageComplete($budget_amount,$cost_to_date);
                    $cost_to_date              = getJccCostToDate($row->code_name,$project_id);
                    $current_margin            = getJccCurrentMargin($percentage_complete,$contract_amount,$cost_to_date);
                    if($percentage_complete > 0){
                        $final_cost            = getJccFinalCost($percentage_complete,$cost_to_date);
                    } else {
                        $final_cost            = 0.0;
                    }
                    if(!empty($current_margin)){
                        $current_margin_data        = $current_margin.'%';
                    } else {
                        $current_margin_data        = 0.0;
                    }
                    if($percentage_complete > 0){
                        $budget_variance        = $budget_amount - $final_cost;
                    } else {
                        $budget_variance        = 0.0;
                    }
                    $data[] = [
                        'project_code'          => $row->code_name,
                        'description_of_works'  => $row->name,
                        'contract_amount'       => $contract_amount,
                        'budget_amount'         => $budget_amount,
                        'cost_to_date'          => $cost_to_date,
                        'percentage_complete'   => $percentage_complete.'%',
                        'current_margin'        => $current_margin_data,
                        'final_cost'            => $final_cost,
                        'budget_variance'       => $budget_variance,
                    ];
                    $total_contract_amount      +=  $contract_amount;
                    $total_budget_amount        +=  $budget_amount;
                    $total_cost_to_date         +=  $cost_to_date;
                    $total_current_margin       +=  $current_margin;
                    $total_final_cost           +=  $final_cost;
                    $total_budget_variance      +=  $budget_variance;
                }
                if($total_contract_amount > 0){
                    $total                 = [
                        'total_contract_amount'     =>  $total_contract_amount,
                        'total_budget_amount'       =>  $total_budget_amount,
                        'total_cost_to_date'        =>  $total_cost_to_date,
                        'total_current_margin'      =>  $total_current_margin,
                        'total_final_cost'          =>  $total_final_cost,
                        'total_budget_variance'     =>  $total_budget_variance,
                    ];
                } else {
                    $total                 = [
                        'total_contract_amount'     =>  $total_contract_amount,
                        'total_budget_amount'       =>  $total_budget_amount,
                        'total_cost_to_date'        =>  $total_cost_to_date,
                        'total_current_margin'      =>  $total_current_margin,
                        'total_final_cost'          =>  $total_final_cost,
                        'total_budget_variance'     =>  $total_budget_variance,
                    ];
                }
            }
            return ['data'=>$data,'total'=>$total];
        } else {
            return [];
        }
    }
}
