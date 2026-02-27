<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\{User,Clients,Projects,GstRates,ProjectCodeCategories,ProjectPricingSchedules,ProjectAssignCodes,ProjectMaterials,ProjectPlants,ProjectLabours,SupplierCategories,Assets,PlantTypes,PlantCapacities,Units,UserEmploymentTypes,LabourPositions,ProjectRegions,DiaryProductCategories,DiaryProducts, ClaimProgressScheduleList};
use App\Http\Traits\{ClientTrait, UserTrait, SettingTrait,ProjectTrait,ProjectConfigurationTrait};
use App\Imports\PricingSchedule;
use App\Mail\ProjectEmail;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProjectExport;
use App\Exports\ProjectLabourExport;
use Carbon\Carbon;

class ProjectController extends Controller
{
    use ClientTrait,UserTrait,SettingTrait,ProjectTrait,ProjectConfigurationTrait;

    public function configuration(){
        $setting        = $this->getSetting('project',1);
        $asset_types    = PlantTypes::all();
        return view('admin.configuration.project.index',compact('setting','asset_types'));
    }

    public function index(){
        return view('admin.project.index');
    }

    public function getProjectNumberGenerate(Request $request){
        return ProjectNumberGenerate($request);
    }

    public function DownloadProjectList(){
        $project = Projects::orderBy('id', 'desc')->get();
        if (!$project) {
            abort(401, "Project list not found");
        }
        $fileName   = 'project_list_data' . '.xlsx';
        return Excel::download(new ProjectExport($project), $fileName);
    }

    public function updateStatus(Request $request)
    {
        $project = Projects::find($request->id);
        if (!$project) {
            return response()->json(['success' => false, 'message' => 'Project not found']);
        }

        $project->status = $request->status;
        $project->save();

        return response()->json(['success' => true, 'message' => 'Project status updated successfully']);
    }

    public function ProjectDatatable(Request $request)
    {
        $columns  = [
            0  => 'id',
            1  => 'project_name',
            2  => 'project_number',
            3  => 'project_code_id',
            4  => 'project_region',
            5  => 'client_id',
            6  => 'construction_manager',
            7  => 'project_manager',
            8  => 'supervisor',
            9  => 'project_engineer',
            10 => 'contract_admin',
            11 => 'commencement_date',
            12 => 'status',
            13 => 'action',
        ];

        $totalData     = Projects::count();
        $totalFiltered = $totalData;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir   = $request->input('order.0.dir');

        $projects = Projects::with('client');

        // ✅ Global Search
        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $projects = $projects->where(function ($query) use ($search) {
                $query->where('project_name', 'LIKE', "%{$search}%")
                    ->orWhere('project_number', 'LIKE', "%{$search}%")
                    ->orWhere('project_code_id', 'LIKE', "%{$search}%")
                    ->orWhere('project_region', 'LIKE', "%{$search}%")
                    ->orWhereHas('client', function ($q) use ($search) {
                        $q->where('client_name', 'LIKE', "%{$search}%");
                    })
                    ->orWhere('commencement_date', 'LIKE', "%{$search}%")
                    ->orWhere('status', 'LIKE', "%{$search}%");
            });
        }

        $totalFiltered = $projects->count();

        $projects = $projects->offset($start)
                            ->limit($limit)
                            ->orderBy($order, $dir)
                            ->get();

        $data = [];
        $i = $start;

        foreach ($projects as $row) {
            $i++;

            // Action buttons
            $edit   = route('admin.project.edit', $row->id);
            $delete = route('admin.project.delete', $row->id);
            $my_project_register_route = route('admin.my.project.register', $row->id);

            $action = '
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">Action</button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="'.$edit.'"><i class="fa fa-pencil"></i> Project Edit</a></li>
                        <li><a class="dropdown-item" href="'.$my_project_register_route.'"><i class="fa-solid fa-network-wired"></i> My Project Register</a></li>
                    </ul>
                </div>';

            // Project Region Mapping
            $project_region = '';
            if ($row->project_region == 1) {
                $project_region = 'Metro & Hills';
            } elseif ($row->project_region == 2) {
                $project_region = 'North';
            } elseif ($row->project_region == 3) {
                $project_region = 'South';
            } elseif ($row->project_region == 4) {
                $project_region = 'Regional';
            }

            // Status Mapping
            // $status = 'Active';
            // if ($row->status == 2) {
            //     $status = 'Pending';
            // } elseif ($row->status == 3) {
            //     $status = 'Archive';
            // } elseif ($row->status == 4) {
            //     $status = 'Defects Period';
            // } elseif ($row->status == 5) {
            //     $status = 'Complete';
            // }

            $statusOptions = [
                1 => 'Active',
                2 => 'Defects Period',
                3 => 'Complete',
            ];

            $statusDropdown = "<select class='form-select form-select-sm project-status' style='width: 130px;' data-id='{$row->id}'>";
            foreach ($statusOptions as $key => $label) {
                $selected = $row->status == $key ? 'selected' : '';
                $statusDropdown .= "<option value='{$key}' {$selected}>{$label}</option>";
            }
            $statusDropdown .= "</select>";

            $nestedData['id']                   = $i;
            $nestedData['project_name']         = $row->project_name ?? '';
            $nestedData['project_number']       = $row->project_number ?? '';
            $nestedData['project_code_id']      = $row->project_code_id ?? '';
            $nestedData['project_region']       = $project_region ?? '';
            $nestedData['client_id']            = $row->client->client_name ?? '';
            $nestedData['construction_manager'] = getUserName($row->construction_manager) ?? '';
            $nestedData['project_manager']      = getUserName($row->project_manager) ?? '';
            $nestedData['supervisor']           = getUserName($row->supervisor) ?? '';
            $nestedData['project_engineer']     = getUserName($row->project_engineer) ?? '';
            $nestedData['contract_admin']       = getUserName($row->contract_admin) ?? '';
            $nestedData['commencement_date']    = isset($row->commencement_date) ? date('d-m-Y', strtotime($row->commencement_date)) : '';
            $nestedData['status']               = $statusDropdown;
            $nestedData['action']               = $action;

            $data[] = $nestedData;
        }

        return response()->json([
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        ]);
    }

    public function create(){
        $lastCode = Projects::max('project_code_id'); 
        if ($lastCode && preg_match('/NEOP(\d+)/', $lastCode, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
            if ($nextNumber < 100) {
                $nextNumber = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            }
        } else {
            $nextNumber = "001";
        }
        $generatedProjectId = "NEOP" . $nextNumber;
        
        $project            = Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->first();
        $clients            = Clients::all();
        $project_managers   = $this->getAreaManager(4);
        $construction_managers   = $this->getAreaManager(8);
        $project_engineers  = $this->getProjectEngineer(9);
        $contract_admins    = $this->getContractAdmin(13);
        $supervisors        = $this->getuserByRole(5);
        $contract_type      = $this->getContractTypes();
        $payment_terms      = $this->getPaymentTerms();
        $gst_rate           = GstRates::first();
        $assign_codes       = ProjectCodeCategories::where('status', 1)->get();

        $step_mode          = 'add';
        $suppliers          = SupplierCategories::get()->map->only('name', 'id');
        $asset_types        = PlantTypes::all();
        $assets             = Assets::all();
        $labour_list        = $this->getuserByRole(6);
        $plant_units        = Units::where('type',2)->get();
        $material_units     = Units::where('type',1)->get();
        $employment_types   = UserEmploymentTypes::all();
        $labour_positions   = LabourPositions::all();
        $project_regions    = ProjectRegions::all();
        $project_regions = $project_regions->sortBy(function($region) {
            return $region->id == 6 ? PHP_INT_MAX : $region->id;
        });
        $product_categories = DiaryProductCategories::all();
        return view('admin.project.create',compact(
            'project','clients','project_managers','project_engineers',
            'supervisors','contract_type','suppliers',
            'payment_terms','gst_rate','assign_codes','step_mode','asset_types',
            'assets','labour_list','contract_admins','plant_units','material_units',
            'employment_types','labour_positions','project_regions','product_categories','construction_managers','generatedProjectId'
        ));
    }

    public function edit(Request $request,$id){
        $lastCode = Projects::max('project_code_id'); 
        if ($lastCode && preg_match('/NEOP(\d+)/', $lastCode, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
            if ($nextNumber < 100) {
                $nextNumber = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            }
        } else {
            $nextNumber = "001";
        }
        $generatedProjectId = "NEOP" . $nextNumber;
        $project                = Projects::with('pricing_schedules','assign_codes','materials')->find($id);
        if($project){
            $clients            = Clients::all();
            $project_managers   = $this->getAreaManager(4);
            $construction_managers   = $this->getAreaManager(8);
            $project_engineers  = $this->getProjectEngineer(9);
            $contract_admins    = $this->getContractAdmin(13);
            $supervisors        = $this->getuserByRole(5);
            $contract_type      = $this->getContractTypes();
            $payment_terms      = $this->getPaymentTerms();
            $gst_rate           = GstRates::first();
            $assign_codes       = ProjectCodeCategories::where('status', 1)->get();            
            $step_mode          = 'edit';
            $suppliers          = SupplierCategories::get()->map->only('name', 'id');
            $asset_types        = PlantTypes::all();
            $assets             = Assets::all();
            $labour_list        = $this->getuserByRole(6);
            $plant_units        = Units::where('type',2)->get();
            $material_units     = Units::where('type',1)->get();
            $employment_types   = UserEmploymentTypes::all();
            $labour_positions   = LabourPositions::all();
            $project_regions    = ProjectRegions::all();
            $project_regions = $project_regions->sortBy(function($region) {
                return $region->id == 6 ? PHP_INT_MAX : $region->id;
            });
            $product_categories =DiaryProductCategories::all();
            $directoryPath = storage_path('app/public/uploads/pricing_schedules/' . $project->id);
            if (File::exists($directoryPath)) {
                $files = File::files($directoryPath);
            
                if (!empty($files)){
                    $file = $files[0]; 
                    $fileName = $file->getFilename();
                    $fileUrl = asset('storage/uploads/pricing_schedules/' . $project->id . '/' . $fileName);
                } else {
                    $fileName = null;
                    $fileUrl = null; 
                }
            } else {
                $files = [];
                $fileName = null;
                $fileUrl = null; 
            }
            return view('admin.project.create',compact(
                'project','clients','project_managers','project_engineers',
                'supervisors','contract_type','suppliers',
                'payment_terms','gst_rate','assign_codes','step_mode','asset_types',
                'assets','labour_list','contract_admins','plant_units','material_units',
                'employment_types','labour_positions','project_regions','product_categories','construction_managers','fileUrl','generatedProjectId'
            ));
        } else {
            abort(404, "Project not found");
        }
    }

    public function getClient(Request $request){
        if($request->client_id){
            $client     = $this->getClientById($request->client_id);
            if($client){
                $response   = ['success'=>true,'message'=>'Client get successfully','client'=>$client];
            } else {
                $response   = ['success'=>false,'message'=>'Oops Something went wrong','client'=>''];
            }
        } else {
            $response = ['success'=>false,'message'=>'Oops Something went wrong','client'=>''];
        }
       return $response;
    }

    public function store(Request $request){

        if(isset($request->step)){
            switch ($request->step){
                case 1:
                    $response = $this->SaveProject($request);
                break;
                case 2:
                    $response = $this->SaveClient($request);
                break;
                case 3:
                    $response = $this->SaveProjectManager($request);
                break;
                case 4:
                    $response = $this->SaveContractDetail($request);
                break;
                case 5:
                    $response = $this->SaveScheduleOfRates($request);
                break;
                case 6:
                    $response = $this->SaveBankGuarantee($request);
                break;
                case 7:
                    $response = $this->SaveCashRetentions($request);
                break;
                case 8:
                    $response = $this->SavePricingSchedule($request);
                break;
                case 9:
                    $response = $this->SaveAssignCodes($request);
                break;
                case 10:
                    $response = $this->UpdatePricingSchedule($request);
                break;
                case 11:
                    $response = $this->MoveMaterialStep($request);
                break;
                case 12:
                    $response = $this->MovePlantStep($request);
                break;
                case 13:
                    $response = $this->FinalStep($request);
                break;
            }
        }
        return response()->json($response,200);
    }

    public function delete(Request $request,$id){
        $project = Projects::find($id);
        if($project){
            $project->delete();
            $response = ['success'=>true,'message'=>'Project deleted successfully.'];
        } else {
            $response = ['success'=>false,'message'=>'Oops Something went wrong. Please try again after refresh page.'];
        }
        return $response;
    }

    public function SaveProject($request){
        $this->validate($request, [
            'project_name' =>'required',
            'region'       =>'required|exists:project_regions,id',
            'project_number' => 'required|string',
        ]);
        if(isset($request->project_id) && !empty($request->project_id)){
            $data = [
                'project_code_id'       =>$request->project_code_id,
                'project_name'          =>$request->project_name,
                'project_region'        =>$request->region,
                'project_other_region'  =>$request->other_region,
                'project_number'        =>$request->project_number,
                'project_description'   =>$request->project_description ?? '',
                'project_address'       =>$request->project_address ?? '',
                'project_notes'         =>$request->project_notes ?? '',
            ];

            $project = Projects::find($request->project_id);
            $project->update($data);
        } else {
            $data = [
                'project_code_id'       =>$request->project_code_id,
                'project_name'          =>$request->project_name,
                'project_region'        =>$request->region,
                'project_other_region'  =>$request->other_region,
                'project_number'        =>$request->project_number,
                'project_description'   =>$request->project_description ?? '',
                'project_address'       =>$request->project_address ?? '',
                'project_notes'         =>$request->project_notes ?? '',
                'step'                  =>$request->step ?? '',
            ];
            $project = Projects::create($data);
        }
        $response = [
            'success'=>true,
            'message'=>'Project setup successfully.',
            'project'=>$project
        ];
        return $response;
    }

    public function SaveClient($request){
        $this->validate($request, [
            'client_id' =>'required|exists:clients,id',
            'client_representative' => 'required|string',
            'client_rep_email' => 'required|email',
            'invoices_sent_to' => 'required|string',
            'superintendent'    => 'required|string',
            'superintendent_rep'=>'required|string',
            'client_phone_number'=>'required|string',
            'client_address'=>'required|string',
        ]);
        if(isset($request->project_id) && !empty($request->project_id)){
            $project = Projects::find($request->project_id);
            $data    =  [
                'client_id'             =>$request->client_id,
                'client_representative' =>$request->client_representative,
                'client_rep_email'      =>$request->client_rep_email,
                'invoices_sent_to'      =>$request->invoices_sent_to,
                'superintendent'        =>  $request->superintendent,
                'step'                  =>($project->client_id ? $project->step : $request->step),
                'superintendent_rep'    =>  $request->superintendent_rep,
                'client_phone_number'    =>  $request->client_phone_number,
                'client_address'    =>  $request->client_address,
                'superintendent_rep'    =>  $request->client_address,
                'superintendent_rep_email'    =>  $request->superintendent_rep_email,
            ];
            $project->update($data);
            $response = ['success'=>true,'message'=>'Client added successfully.','project'=>$project];
        }else{
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>''];
        }
        return $response;
    }

    public function SaveProjectManager($request){
        $supervisorDetail = User::find($request->get('supervisor'));
        $this->validate($request, [
            'project_manager'   => 'required|exists:users,id',
            'construction_manager' => 'required|exists:users,id',
            'supervisor'        => 'required|exists:users,id',
        ]);
        if(isset($request->project_id) && !empty($request->project_id)){
            $project = Projects::find($request->project_id);
            $data    =  [
                'project_manager'       =>  $request->project_manager,
                'construction_manager'  =>  $request->construction_manager,
                'project_engineer'      =>  $request->project_engineer,
                'contract_admin'        =>  $request->contract_admin,
                'supervisor'            =>  $request->supervisor,                            
                'step'                  =>  ($project->project_manager ? $project->step : $request->step),
            ];
            $project->update($data);
            Mail::to($supervisorDetail['email'])->send(new ProjectEmail($supervisorDetail,$project));
            $response = [
                'success'=>true,
                'message'=>'Project Manager added successfully.',
                'project'=>$project
            ];
        }else{
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>''];
        }
        return $response;
    }

    public function SaveContractDetail($request)
    {
        $this->validate($request, [
            'contract_type'         => 'required',
            'contract_type_other'   => Rule::requiredIf(function () use ($request) {
                return $request->input('contract_type') === 24;
            }),
            'contract_number'       => 'required',
            'commencement_date'     => 'required|date',
            'completion_date'       => 'required|date',
            'payment_term'          => 'required',
            'payment_term_other'    => Rule::requiredIf(function () use ($request) {
                return $request->input('payment_term') === 'other';
            }),
            'claims_certification_period'          => 'required',
            'claims_certification_period_other'    => Rule::requiredIf(function () use ($request) {
                return $request->input('claims_certification_period') === 'other';
            })
        ]);
        if(isset($request->project_id) && !empty($request->project_id))
        {
            $project = Projects::find($request->project_id);

            if($request->contract_type != 24){
                $contract_type_other = '';
            }else{
                $contract_type_other = $request->contract_type_other;
            }
            $data = [
                'contract_type'                      =>  $request->contract_type,
                'contract_type_other'                =>  $contract_type_other ?? '',
                'contract_number'                    =>  $request->contract_number,
                'commencement_date'                  =>  Carbon::parse($request->commencement_date)->format('Y-m-d'),
                'completion_date'                    =>  Carbon::parse($request->completion_date)->format('Y-m-d'),
                'payment_term'                       =>  $request->payment_term,
                'contractor_type'                    =>  $request->contractor,
                'defect_liability_period'            =>  $request->defect_liability_period,
                'payment_term_other'                 =>  $request->payment_term_other ?? '',
                'claims_certification_period'        =>  $request->claims_certification_period,
                'claims_certification_period_other'  =>  $request->claims_certification_period_other ?? '',
                'step'                               =>  ($project->contract_type ? $project->step : $request->step),
            ];
            $project->update($data);
            $response = [
                'success'=>true,
                'message'=>'Contract detail added successfully.',
                'project'=>$project
            ];
        } else {
            $response = [
                'success'=>false,
                'message'=>'Oops Something went wrong',
                'project'=>''
            ];
        }
        return $response;
    }

    public function SaveScheduleOfRates($request)
    {
        $this->validate($request, [
            'contract_value'             => 'required',
            'contract_value_gst'         => 'required',
            'provisional_sum_total'      => 'required',
            'provisional_sum_total_gst'  => 'required',
            'assign_profit_margin'       => 'required',
            'assign_profit_margin_value' => 'required',
            'insurance_percentage'       => 'required',
            'insurance_percentage_value' => 'required',
        ]);
        if(isset($request->project_id) && !empty($request->project_id))
        {
            $project = Projects::find($request->project_id);
            $data = [
                'lump_sum'                      =>  $request->lump_sum ?? 0,
                'schedule_of_rate'              =>  $request->schedule_of_rate ?? 0,
                'contract_value'                =>  $request->contract_value,
                'contract_value_gst'            =>  $request->contract_value_gst,
                'provisional_sum_total'         =>  $request->provisional_sum_total,
                'provisional_sum_total_gst'     =>  $request->provisional_sum_total_gst,
                'assign_profit_margin'          =>  $request->assign_profit_margin,
                'assign_profit_margin_value'    =>  $request->assign_profit_margin_value,
                'insurance_percentage'          =>  $request->insurance_percentage,
                'insurance_percentage_value'    =>  $request->insurance_percentage_value,
                'profit_value'                  =>  $request->profit_value,
                'step'                          =>  ($project->contract_value ? $project->step : $request->step),
            ];
            $practical_completion           = $project->practical_completion;
            $practical_completion_amount    = $project->practical_completion_amount;
            if(!empty($practical_completion) && !empty($practical_completion_amount)){
                $amount         = UpdateCompletionAmount($project->id,$request->contract_value);
                $finalamount    = UpdateFinalCompletion($project->id,$request->provisional_sum_total);
                if(!empty($amount) && !empty($finalamount)){
                    $data['practical_completion_amount']      = $amount;
                    $data['final_completion_amount']          = $project->final_completion_amount;
                    $data['cash_practical_completion_amount'] = UpdatePracticalCompletion($project->id,$request->contract_value);
                    $data['cash_final_completion_amount']     = UpdateFinalCashCompletion($project->id,$request->contract_value);
                    $project->update($data);
                }
            } else {
                $project->update($data);
            }
            $response = ['success'=>true,'message'=>'Schedule of Rates added successfully.','project'=>$project];
        } else {
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>''];
        }
        return $response;
    }

    public function SaveBankGuarantee($request)
    {
        $this->validate($request, [
            'bank_guarantee_required'      => 'required',
            'practical_completion'         => 'required',
            'practical_completion_amount'  => 'required',
            'custom_practical_completion'  =>  Rule::requiredIf(function () use ($request) {
                return $request->input('practical_completion') === 'custom';
            }),
            'final_completion'             => 'required',
            'final_completion_amount'      => 'required',
            'custom_final_completion'      =>  Rule::requiredIf(function () use ($request) {
                return $request->input('final_completion') === 'custom';
            }),
        ]);
        if(isset($request->project_id) && !empty($request->project_id)){
            $project = Projects::find($request->project_id);
            $data    =  [
                'bank_guarantee_required'       =>  $request->bank_guarantee_required ?? 0,
                'practical_completion'          =>  $request->practical_completion,
                'practical_completion_amount'   =>  $request->practical_completion_amount,
                'custom_practical_completion'   =>  $request->custom_practical_completion ?? '',
                'final_completion'              =>  $request->final_completion,
                // 'final_completion_amount'       => (float)$request->final_completion_amount,
                'final_completion_amount'       => number_format((float)$request->final_completion_amount, 2, '.', ''),
                'custom_final_completion'       =>  $request->custom_final_completion ?? '',
                'step'                          =>  ($project->practical_completion ? $project->step : $request->step),
            ];
            
            $project->update($data);
            $response = ['success'=>true,'message'=>'Bank Guarantee added successfully.','project'=>$project];
        } else {
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>''];
        }
        return $response;
    }

    public function SaveCashRetentions($request){
        $this->validate($request, [
            'cash_retentions_required'          => 'required',
            'cash_practical_completion'         => 'required',
            'cash_practical_completion_amount'  => 'required',
            'custom_cash_practical_completion'  =>  Rule::requiredIf(function () use ($request) {
                return $request->input('cash_practical_completion') === 'custom';
            }),
            'cash_final_completion'             => 'required',
            'cash_final_completion_amount'      => 'required',
            'custom_cash_final_completion'      =>  Rule::requiredIf(function () use ($request) {
                return $request->input('cash_final_completion') === 'custom';
            }),
        ]);
        if(isset($request->project_id) && !empty($request->project_id)){

            $project = Projects::find($request->project_id);

            $directoryPath = storage_path('app/public/uploads/pricing_schedules/' . $request->project_id);
            if (File::exists($directoryPath)) {
                $files = File::files($directoryPath);
            
                if (!empty($files)) {
                    $file = $files[0]; 
                    $fileName = $file->getFilename();
                    $fileUrl = asset('storage/uploads/pricing_schedules/' . $request->project_id . '/' . $fileName);
                } else {
                    $fileName = null;
                    $fileUrl = null; 
                }
            } else {
                $files = [];
                $fileName = null;
                $fileUrl = null;
            }
            $data    =  [
                'cash_retentions_required'         =>  $request->cash_retentions_required ?? 0,
                'cash_practical_completion'        =>  $request->cash_practical_completion,
                'custom_cash_practical_completion' =>  $request->custom_cash_practical_completion,
                'cash_practical_completion_amount' =>  $request->cash_practical_completion_amount ?? '',
                'cash_final_completion'            =>  $request->cash_final_completion,
                'custom_cash_final_completion'     =>  $request->custom_cash_final_completion,
                'cash_final_completion_amount'     =>  $request->cash_final_completion_amount ?? '',
                'step'                             =>  ($project->cash_practical_completion ? $project->step : $request->step),
            ];
            $project->update($data);
            $response = ['success'=>true,'message'=>'Cash Retentions added successfully.','project'=>$project,'fileUrl'=>$fileUrl];
        } else {
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>''];
        }
        return $response;
    }

    public function SavePricingSchedule($request)
    {
        $codes = $request->code;
        if ($request->hasFile('pricing_schedule')) {
            $pricing_schedule = $request->file('pricing_schedule');
                             
            $project_id = $request->project_id;
            $step = $request->step;

            $import = new PricingSchedule($project_id, $step);
            Excel::import($import, $pricing_schedule);

            if (count($import->getErrors()) > 0) {
                return [
                    'success' => false, 
                    'message' => $import->getErrors(),
                    'errorpage' => 'pricing_schedule',
                    'project' => ''
                ];
            } else {

            $originalFileName = $pricing_schedule->getClientOriginalName();
            $folderPath = 'uploads/pricing_schedules/' . $project_id; 
            $fileExists = Storage::disk('public')->files($folderPath); 
            if (!empty($fileExists)) {
                foreach ($fileExists as $file) {
                    Storage::disk('public')->delete($file);
                }
            }
            $filePath = $folderPath . '/' . $originalFileName;
            Storage::disk('public')->putFileAs($folderPath, $pricing_schedule, $originalFileName);
            $fullFilePath = storage_path('app/public/' . $filePath);
                if (isset($project_id) && !empty($project_id)) {
                    $project = Projects::find($project_id);
                }
                if (isset($codes) && $codes) {
                    foreach ($codes as $key => $row) {
                        $assignCodes = ProjectCodeCategories::where('project_code_categories.id',$row)->get();
                        $schedule = ProjectPricingSchedules::where([
                            'project_id' => $project_id, 
                            'description' => $assignCodes[0]->name
                        ])->first();
                        if ($schedule) {
                            $codeName = $this->getProjectCodeName($row);
                            $schedule->update(
                                [
                                    'code' => $codeName,
                                    'code_id' => $assignCodes[0]->id
                                ]
                            );
                        }
                    }
                }
                Session::flash('message', "Pricing schedule file has been successfully uploaded");
                return [
                    'success' => true, 
                    'message' => 'Pricing schedule saved successfully',
                    'project' => $project
                ];
            }
        }
    }

    public function SaveAssignCodes($request)
    {
        $assign_margins  = $request->assign_margin;
        $count           = count(array_filter($assign_margins));
        $project_id      = $request->project_id;
        if(isset($project_id) && !empty($project_id)){
            $project = Projects::with('pricing_schedules')->find($project_id);
    
            $count   =  ProjectAssignCodes::where('project_id',$project_id)->count();
            $data    = ['step'=>  ($count > 0 ? $project->step : $request->step)];
            $project->update($data);
            foreach ($assign_margins as $key => $row) {
                $assign_code = ProjectAssignCodes::where(['project_id'=>$project_id,'assign_margin'=>$row,'code_id'=>$key])->first();
                           
                $getAssignDesc = ProjectCodeCategories::where('status', 1)->get();

                if (isset($request->desc_name)) 
                {
                    foreach ($request->desc_name as $kk => $des) 
                    {
                        $assignCodeName = $getAssignDesc->firstWhere('id', $kk);
                        if ($assignCodeName) 
                        {
                            $assignCodeName->update([
                                'name' => $des 
                            ]);
                        }
                    }
                }
                if($assign_code)
                {
                    $assign_code->update(['project_id'=>$project_id,'code_id'=>$key,'assign_margin'=>$row ?? '']);
                }else{
                    ProjectAssignCodes::create(['project_id'=>$project_id,'code_id'=>$key,'assign_margin'=>$row ?? '']);
                }
            }
            return ['success' => true, 'message'=>'Assign code saved successfully','project'=>$project];
        }else{
            return ['success'=>false,'message'=>'Oops Something went wrong','project'=>''];
        }
    }

    public function UpdatePricingSchedule($request) 
    {
        $codes = $request->code;
        $count = count(array_filter($codes));
        $project_id = $request->project_id;
        if (isset($project_id) && !empty($project_id)) {
            $project = Projects::find($project_id);
            $count = ProjectPricingSchedules::where('project_id', $project_id)->count();
            $data = [
                'step' => ($project->is_project_pricing_schedule == 1 ? $project->step : $request->step),
                'is_project_pricing_schedule' => 1
            ];
            $project->update($data);
            foreach ($codes as $key => $row) 
            {
                $schedule = ProjectPricingSchedules::where(['project_id' => $project_id,'id'=>$key])->first();
                if ($schedule) {
                    if($schedule){
                        $codeName = $this->getProjectCodeName($row);
                        $schedule->update(['code'=>$codeName]);
                    }
                    $getCodeDesc = ProjectPricingSchedules::where(['project_id' => $project_id])->get();
                    if (isset($request->description)) {
                        foreach ($request->description as $kk => $des) {
                            $schedule = $getCodeDesc->firstWhere('id', $kk); 
                            if ($schedule) {
                                $schedule->update([
                                    'description' => $des
                                ]);
                            }
                        }
                    }
                }
            }
            return ['success' => true, 'message' => 'Project pricing schedules updated successfully', 'project' => $project];
        } else {
            return ['success' => false, 'message' => 'Oops Something went wrong', 'project' => ''];
        }
    }
    
    public function MoveMaterialStep($request){
        if(isset($request->project_id) && !empty($request->project_id)){
            $project  = Projects::find($request->project_id);
            $count    = ProjectMaterials::where('project_id',$request->project_id)->count();
            if($count == 0)
            {
                $pdata    = ['step'=>$request->step,'is_project_material'=>1];
                $project->update($pdata);
            }
            $response = ['success'=>true,'message'=>'Project material record added.','project'=>$project];

        } else {
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>''];
        }
        return $response;
    }
    
    public function SaveMaterials(Request $request)
    {
        $this->validate($request, [
            'material_item'          => 'required',
            'material_supplier'      => 'required',
            'material_unit'          => 'required',
            'material_rate'          => 'required|numeric',
            'is_docket_required'     => 'required',
        ]);
        if($request->material_item == 'other' &&  $request->product_name !="") {
            $material_item = DiaryProducts::create([
                'name' => $request->product_name,
                'category_id' => $request->material_category,
            ]);
            $request->material_item = $material_item->id;
        }
        if(isset($request->pid) && !empty($request->pid)){
            $project = Projects::find($request->pid);
            $count   = ProjectMaterials::where('project_id',$request->pid)->count();
            if($count ==0){
                $pdata    = ['step'=>$request->sid,'is_project_material'=>1];
                $project->update($pdata);
            }
            $data    =  [
                'project_id'    =>  $request->pid,
                'item'          =>  $request->material_item,
                'category_id'   =>  $request->material_category,
                'supplier'      =>  $request->material_supplier,
                'unit'          =>  $request->material_unit,
                'rate'          =>  $request->material_rate,
                'is_docket'     =>  $request->is_docket_required ?? 0,
            ];
            ProjectMaterials::create($data);
            $checkSlug = $request->add_material_data;
            if($checkSlug === 'add-material-data'){
                return redirect()->route('admin.project.material.listing')
                        ->with('success','Material created successfully');
            } else {
                $response = ['success'=>true,'message'=>'Project material added successfully.','project'=>$project];
            }
        } else {
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>''];
        }
        return $response;
    }

    public function EditMaterials(Request $request,$id){
        $material = ProjectMaterials::find($id);
        if($material){
            $response = [
                'success'=>true,
                'message'=>'Project material find successfully.','material'=>$material
            ];
        } else {
            $response = [
                'success'=>false,
                'message'=>'Oops Something went wrong',
                'material'=>''
            ];
        }
        return $response;
    }

    public function UpdateMaterials(Request $request,$id)
    {
        $this->validate($request, [
            'material_item'          => 'required',
            'material_supplier'      => 'required',
            'material_unit'          => 'required',
            'material_rate'          => 'required|numeric',
            'is_docket_required'     => 'required',
        ]);
        if($request->material_item == 'other' &&  $request->edit_product_name !="") 
        {
            $material_item = DiaryProducts::create([
                'name' => $request->edit_product_name,
                'category_id' => $request->material_category,
            ]);
            $request->material_item = $material_item->id;
        }
        if(isset($request->pid) && !empty($request->pid)){
            $project  = Projects::find($request->pid);
            $material = ProjectMaterials::find($id);
            $data     =  [
                'project_id'    =>  $request->pid,
                'item'          =>  $request->material_item,
                'category_id'   =>  $request->material_category,
                'supplier'      =>  $request->material_supplier,
                'unit'          =>  $request->material_unit,
                'rate'          =>  $request->material_rate,
                'is_docket'     =>  $request->is_docket_required ?? 0,
            ];
            $material->update($data);
            $checkSlug = $request->add_material_data;
            if($checkSlug === 'add-material-data'){
                return redirect()->route('admin.project.material.listing')
                        ->with('success','Material detail update successfully');
            } else {
                $response = ['success'=>true,'message'=>'Project material updated successfully.','project'=>$project];
            }
        } else {
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>''];
        }
        return $response;
    }

    public function insertClient(Request $request){
        $this->validate($request, [
            'client_name'            => 'required',
            'client_abn'             => 'required|numeric|digits:11|unique:clients,client_abn',
            'client_phone'           => 'required|numeric|digits:9|unique:clients,client_phone',
            'client_representative'  => 'required|string',
            'client_rep_email'       => 'required|email|unique:clients,client_rep_email',            
            'client_address'         => 'required',
        ]);
        if($request->hasFile('client_logo')) {
            $fileName                    = time().'_'.$request->client_logo->getClientOriginalName();
            $path                        = $request->file('client_logo')->store('public/client_logo');
            $client_logo                 = basename($path);
        }
        $data = [
            'client_name'=>Str::title($request->client_name),
            'client_abn'=>$request->client_abn,
            'client_phone'=>$request->client_phone,
            'client_representative'=>Str::title($request->client_representative),
            'client_rep_email'=>$request->client_rep_email,                    
            'client_address'=>$request->client_address,
            'client_logo'=>$client_logo ?? '',
            'internal_note'=>$request->internal_note ?? '',
            'created_by'=>Auth::user()->id,
            'updated_by'=>Auth::user()->id,
        ];
        $client = Clients::create($data);
        if($client){
            $response = ['success'=>true,'message'=>'Client added successfully','client'=>$client];
        } else {
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again','client'=>''];
        }
        return $response;
    }

    public function configurationStore(Request $request){
        $input       = $request->all();
        $newinputArr = [];
        if(isset($input['project']['payment_eom']) && !empty($input['project']['payment_eom'])){
            $newinputArr['_token']          = $input['_token'];
            $newinputArr['action_type']     = $input['action_type'];
            $newinputArr['payment_term_id'] = $input['payment_term_id'] ?? '';
            $newinputArr['action_edit']     = !empty($input['action_edit']) ? $input['action_edit'] : '';
            $newinputArr['project']['payment_term_day'] = $input['project']['payment_term_day'].' EOM';
            $newinputArr['project']['payment_eom'] = $input['project']['payment_eom'];
            unset($input['project']['payment_term_day']);
            $request = new \Illuminate\Http\Request($newinputArr);
        }
        $response       = $this->saveSetting($request,'project',1);
        return $response;
    }

    public function configurationDelete(Request $request){
        $response       = $this->deleteSetting($request);
        return $response;
    }

    public function getBankGuaranteeAmount(Request $request){
        $response       = $this->CalculatorCompletionAmount($request);
        return $response;
    }

    public function getCashRetentionsAmount(Request $request){
        $response       = $this->CalculatorCompletionAmount($request);
        return $response;
    }

    public function ProjectCodeCategoryList(Request $request){
        return $this->getCodeCategoryDatatable($request);
    }
    public function ProjectConfigPlantTypeList(Request $request){
        return $this->getPlantTypeListDatatable($request);
    }

    public function ProjectCodeCategorySave(Request $request,$id =null){
        return $this->SaveCodeCategory($request,$id);
    }

    public function ProjectCodeCategoryEdit(Request $request,$id){
        return $this->EditCodeCategory($request,$id);
    }

    public function ProjectCodeCategoryDelete(Request $request,$id){
        return $this->DeleteCodeCategory($request,$id);
    }

    public function getProjectCodeName($id){
        $code = ProjectCodeCategories::find($id);
        if($code){
            return $code->code_name;
        }
    }

    public function ProjectMaterialList(Request $request){
        return $this->getMaterialList($request);
    }

    public function UpdateAddToDairy(Request $request){
        return $this->StatusUpdateAddToDairy($request);
    }

    public function DeleteMaterials(Request $request,$id){
        return $this->MaterialDelete($request,$id);
    }

    public function ProjectPlantList(Request $request){
        return $this->getPlantList($request);
    }

    public function MovePlantStep($request){
        if(isset($request->project_id) && !empty($request->project_id)){
            $project  = Projects::find($request->project_id);
            $count    = ProjectPlants::where('project_id',$request->project_id)->count();
            if($count == 0){
                $pdata    = ['step'=>$request->step,'is_project_plant'=>1];
                $project->update($pdata);
            }
            $response = [
                'success'=>true,
                'message'=>'Project plant record added.',
                'project'=>$project
            ];

        }else{
            $response = [
                'success'=>false,
                'message'=>'Oops Something went wrong',
                'project'=>''
            ];
        }
        return $response;
    }

    public function SavePlant(Request $request)
    {
        $asset   = Assets::where('asset_number',$request->plant_id)->first();
        if($asset){
            $this->validate($request, [
                'plant_id'              => 'required|exists:assets,asset_number',
                'plant_type'            => 'required|exists:plant_types,id',
                'plant_registration_number' => 'required',
                'plant_capacity'        => 'required|exists:plant_capacities,id',
                'plant_supplier'        => 'required|exists:supplier_categories,id',
                'plant_name'            => 'required',                
                'plant_unit'            => 'required|exists:units,id',
                'plant_rate'            => 'required|numeric',
                'plant_make_of_asset'   => 'required',
                'plant_model_of_asset'  => 'required',
            ]);
        }else{
            $this->validate($request, [
                'plant_type'            => 'required|exists:plant_types,id',
                'plant_capacity'        => 'required|exists:plant_capacities,id',
                'plant_id'              => 'required|unique:assets,asset_number',
                'plant_name'            => 'required',
                'supplier'              => 'required|exists:supplier_categories,id',               
                'plant_registration_number' => 'required|unique:assets,registration_number',
                'registration_expiry_date' => 'nullable|date',
                'plant_make_of_asset'      => 'required',
                'plant_model_of_asset'     => 'required',
                'plant_unit'               => 'required|exists:units,id',
                'plant_rate'               => 'required',
            ]);
        }
        if(isset($request->pid) && !empty($request->pid)){
            $project  = Projects::find($request->pid);
            $count    = ProjectPlants::where('project_id',$request->pid)->count();
            if($count ==0){
                $pdata    = ['step'=>$request->sid,'is_project_plant'=>1];
                $project->update($pdata);
            }
            if($asset){
                $data    =  [
                    'project_id'                        =>  $request->pid,
                    'plant_id'                          =>  $asset->id,
                    'plant_type'                        =>  $request->plant_type,
                    'plant_capacity'                    =>  $request->plant_capacity,
                    'supplier'                          =>  $request->plant_supplier,
                    'plant_name'                        =>  $request->plant_name,
                    'plant_code'                        =>  $request->plant_code,
                    'registration_number'               =>  $request->plant_registration_number,
                    'registration_expiry_date'          =>  ($request->registration_expiry_date ? \Carbon\Carbon::parse($request->registration_expiry_date)->format('Y-m-d') : ''),
                    'make_of_asset'                     =>  $request->plant_make_of_asset,
                    'model_of_asset'                    =>  $request->plant_model_of_asset,
                    'unit'                              =>  $request->plant_unit,
                    'rate'                              =>  $request->plant_rate,
                    'is_docket'                         =>  $request->is_plant_docket_required ?? 0,
                ];
                ProjectPlants::create($data);
            }else{
                $data = [
                    'asset_type'             => $request->plant_type,
                    'asset_capacity'         => $request->plant_capacity,
                    'asset_number'           => $request->plant_id,
                    'asset_name'             => $request->plant_name,
                    'asset_code'             => $request->plant_code,
                    'supplier'               => $request->supplier,
                    'registration_number'    => $request->plant_registration_number,
                    'registration_expiry_date' => ($request->registration_expiry_date ? \Carbon\Carbon::parse($request->registration_expiry_date)->format('Y-m-d') : ''),
                    'make_of_asset'          => $request->plant_make_of_asset,
                    'model_of_asset'         => $request->plant_model_of_asset,
                    'unit'                   => $request->plant_unit,
                    'rate'                   => $request->plant_rate,
                    'asset_description'      => '',
                    'created_by'             => Auth::user()->id,
                ];
                $asset = Assets::create($data);
                $data = [
                    'project_id'        =>  $request->pid,
                    'plant_id'          =>  $asset->id,
                    'plant_type'        =>  $request->plant_type,
                    'plant_capacity'    =>  $request->plant_capacity,
                    'supplier'          =>  $request->plant_supplier,
                    'plant_name'        =>  $request->plant_name,
                    'plant_code'        =>  $request->plant_code,
                    'plant_registration_number' =>  $request->plant_registration_number,
                    'registration_expiry_date'  =>  $request->registration_expiry_date ?? '',
                    'make_of_asset'      =>  $request->plant_make_of_asset,
                    'model_of_asset'     =>  $request->plant_model_of_asset,
                    'unit'               =>  $request->plant_unit,
                    'rate'               =>  $request->plant_rate,
                    'is_docket'          =>  $request->is_plant_docket_required ?? 0,
                ];
                ProjectPlants::create($data);
            }
            $response = ['success'=>true,'message'=>'Project plant added successfully.','project'=>$project];
        }else{
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>''];
        }
        return $response;
    }

    public function EditPlant(Request $request,$id)
    {
        $plant = ProjectPlants::find($id);
        if($plant){
            $response = ['success'=>true,'message'=>'Project plant find successfully.','plant'=>$plant];
        }
        else{
            $response = ['success'=>false,'message'=>'Oops Something went wrong','material'=>''];
        }
        return $response;
    }

    public function UpdatePlant(Request $request,$id)
    {
        $asset   = Assets::where('asset_number',$request->plant_id)->first();
        if($asset){
            $this->validate($request, [
                'plant_id'                  => 'required|exists:assets,asset_number',
                'plant_type'                => 'required|exists:plant_types,id',
                'plant_registration_number' => 'required',
                'plant_capacity'            => 'required|exists:plant_capacities,id',
                'plant_supplier'            => 'required|exists:supplier_categories,id',
                'plant_name'                => 'required',
                'plant_code'                => "required|unique:assets,asset_code,{$asset->id}",
                'plant_unit'                => 'required|exists:units,id',
                'plant_rate'                => 'required|numeric',
                'plant_make_of_asset'       => 'required',
                'plant_model_of_asset'      => 'required',
                'is_plant_docket_required'  => 'required',
            ]);
        } else {
            $this->validate($request, [
                'plant_type'           => 'required|exists:plant_types,id',
                'plant_capacity'       => 'required|exists:plant_capacities,id',
                'plant_id'             => "required|unique:assets,asset_number,{$id}",
                'plant_name'           => 'required',
                'supplier'             => 'required|exists:supplier_categories,id',
                'plant_code'           => "required|unique:assets,asset_code,{$id}",
                'plant_registration_number' => "required|unique:assets,registration_number,{$id}",
                'registration_expiry_date'  => 'nullable|date',
                'plant_make_of_asset'   => 'required',
                'plant_model_of_asset'  => 'required',
                'plant_unit'            => 'required|exists:units,id',
                'plant_rate'            => 'required',
            ]);
        }
        if(isset($request->pid) && !empty($request->pid)){
           $project  = Projects::find($request->pid);
           $plant    = ProjectPlants::find($id);
            if($asset) {
                $data = [
                    'project_id'        =>  $request->pid,
                    'plant_id'          =>  $asset->id,
                    'plant_type'        =>  $request->plant_type,
                    'plant_capacity'    =>  $request->plant_capacity,
                    'supplier'          =>  $request->plant_supplier,
                    'plant_name'        =>  $request->plant_name,
                    'plant_code'        =>  $request->plant_code,
                    'registration_number'   =>  $request->plant_registration_number,
                    'registration_expiry_date'=>  ($request->registration_expiry_date ? \Carbon\Carbon::parse($request->registration_expiry_date)->format('Y-m-d') : ''),
                    'make_of_asset'     =>  $request->plant_make_of_asset,
                    'model_of_asset'    =>  $request->plant_model_of_asset,
                    'unit'              =>  $request->plant_unit,
                    'rate'              =>  $request->plant_rate,
                    'is_docket'         =>  $request->is_plant_docket_required ?? 0,
                ];
                $plant->update($data);
            } else {
                $data = [
                    'asset_type'          => $request->plant_type,
                    'asset_capacity'      => $request->plant_capacity,
                    'asset_number'        => $request->plant_id,
                    'asset_name'          => $request->plant_name,
                    'asset_code'          => $request->plant_code,
                    'supplier'            => $request->supplier,
                    'registration_number' => $request->plant_registration_number,
                    'registration_expiry_date' => ($request->registration_expiry_date ? \Carbon\Carbon::parse($request->registration_expiry_date)->format('Y-m-d') : ''),
                    'make_of_asset'       => $request->plant_make_of_asset,
                    'model_of_asset'      => $request->plant_model_of_asset,
                    'unit'                => $request->plant_unit,
                    'rate'                => $request->plant_rate,
                    'asset_description'   => '',
                    'created_by'          => Auth::user()->id,
                ];
                $asset =   Assets::create($data);
                $data  =   [
                    'project_id'        =>  $request->pid,
                    'plant_id'          =>  $asset->id,
                    'plant_type'        =>  $request->plant_type,
                    'plant_capacity'    =>  $request->plant_capacity,
                    'supplier'          =>  $request->plant_supplier,
                    'plant_name'        =>  $request->plant_name,
                    'plant_code'        =>  $request->plant_code,
                    'registration_number' =>  $request->plant_registration_number,
                    'registration_expiry_date' =>  $request->registration_expiry_date ?? '',
                    'make_of_asset'     =>  $request->plant_make_of_asset,
                    'model_of_asset'    =>  $request->plant_model_of_asset,
                    'unit'              =>  $request->plant_unit,
                    'rate'              =>  $request->plant_rate,
                    'is_docket'         =>  $request->is_plant_docket_required ?? 0,
                ];
                $plant->update($data);
            }
            $response = ['success'=>true,'message'=>'Project plant updated successfully.','project'=>$project];
        } else {
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>''];
        }
        return $response;
    }

    public function UpdatePlantAddToDairy(Request $request){
        return $this->StatusPlantUpdateAddToDairy($request);
    }

    public function DeletePlant(Request $request,$id){
        return $this->PlantDelete($request,$id);
    }

    public function ProjectLabourList(Request $request){
        return $this->getLabourList($request);
    }

    public function search(Request $request)
    {
        $query = $request->search;

        $labours = ProjectLabours::query()
            ->when($query, function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                ->orWhere('employment_type', 'like', "%{$query}%")
                ->orWhere('position', 'like', "%{$query}%")
                ->orWhere('rate', 'like', "%{$query}%")
                ->orWhere('region_id', 'like', "%{$query}%")
                ->orWhere('employer_supplier', 'like', "%{$query}%");
            })
            ->latest()
            ->get();

        return view('admin.project.labour.labour_table_body', compact('labours'))->render();
    }

    public function DownloadProjectLabourList($id =null){
        return Excel::download(new ProjectLabourExport($id), 'project_labour.xlsx');
    }

    public function AutocompleteLabour(Request $request)
    {
        if(isset($request->id) && !empty($request->id)){
            $user        = User::with('contract')->find($request->id);
            return $user;
        }else if(isset($request['query']) && !empty($request['query'])){

            $field       = $this->getFieldUser(6,$request['query']);
            return $field;
        }
    }

    /**Save labour when filled a modal  */
    public function Savelabour(Request $request)
    { 
        $userData = User::get();  
        $userId = null; 
        foreach ($userData as $user) {
            if ($user->name == $request->name) {
                $userId = $user->id; 
                break;
            }
        }
        $this->validate($request, [
            'name'              => 'required',
            'employment_type'   => 'nullable|exists:user_employment_types,id',
            //'employer_type'      => 'nullable|in:1,2',
            'region'            => 'nullable',
            'employer_position' => 'required|exists:labour_positions,id',
            'employer_supplier' => 'required|exists:supplier_categories,id',
            'employer_rate'     => 'required|numeric',
            //'labour_type'        => 'required',
        ]);
        if($request->region == 6 &&  $request->region_name !="") {
            $region = ProjectRegions::create([
                'name' => $request->region_name,
            ]);
            $request->region = $region->id;
        }
        if(isset($request->pid) && !empty($request->pid)){
            $project  = Projects::find($request->pid);
            $count    = ProjectLabours::where('project_id',$request->pid)->count();
            $checkLabTypeData = $request->add_labour_data;
            if($checkLabTypeData !=='add-labour-data'){
                if($count == 0){
                    $pdata    = ['step'=>$request->sid,'is_project_plant'=>1];
                    $project->update($pdata);
                }
            }
            if($request->user_id){
                $user    =  User::with('contract')->find($request->user_id);
            } else {
                $user    =  User::with('contract')->find($userId);
            }
            if($user){
                $data    =  [
                    'project_id'       =>  $request->pid,
                    'user_id'          =>  $user->id,
                    'name'             =>  $user->name,
                    'employment_type'  =>  $request->employment_type,
                    'rate'             =>  $user->contract->salary_rate ?? $request->employer_rate,
                    'position'         =>  $request->employer_position,
                    'employer_supplier'=>  $request->employer_supplier,
                    'labour_type'      =>  ($user->id ? 1:2),
                    'region_id'        => $request->region,
                ];
            } else {
                $data    =  [
                    'project_id'        =>  $request->pid,
                    'user_id'           =>  $request->user_id,
                    'name'              =>  $request->name,
                    'employment_type'   =>  $request->employment_type,
                    'rate'              =>  $request->employer_rate,
                    'position'          =>  $request->employer_position,
                    'employer_supplier' =>  $request->employer_supplier,
                    'labour_type'       =>  2,
                    'region_id'         => $request->region,
                ];
            }
            ProjectLabours::create($data);
            $checkLabTypeData = $request->add_labour_data;
            if($checkLabTypeData == 'add-labour-data'){
                return redirect()->route('admin.project.labour.listing')
                ->with('success','Labour create successfully');;
            }else{
                $response = ['success'=>true,'message'=>'Project labour added successfully.','project'=>$project];
            }
        } else {
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>''];
        }
        return $response;
    }

    public function EditLabour(Request $request,$id){
        $labour = ProjectLabours::find($id);
        if($labour){
            $response = ['success'=>true,'message'=>'Project labour find successfully.','labour'=>$labour];
        } else {
            $response = ['success'=>false,'message'=>'Oops Something went wrong','material'=>''];
        }
        return $response;
    }

    public function UpdateLabour(Request $request,$id)
    {
        $this->validate($request, [
            'name'               => 'required',
            'employment_type'    => 'nullable|exists:user_employment_types,id',
            'region'             => 'nullable',
            'employer_position'  => 'required|exists:labour_positions,id',
            'employer_supplier'  => 'required|exists:supplier_categories,id',
            'employer_rate'      => 'required|numeric',
        ]);
        if($request->region == 6 &&  $request->region_name !="") {
            $region = ProjectRegions::create([
                'name' => $request->region_name,
            ]);
            $request->region = $region->id;
        }
        if(isset($request->pid) && !empty($request->pid)){
            $project   = Projects::find($request->pid);
            $labour    = ProjectLabours::find($id);
            if($request->user_id){
                $user    =  User::with('contract')->find($request->user_id);
            } else {
                $user    =  User::with('contract')->find($project->user_id);
            }
            $data   = [
                'project_id'        =>  $request->pid,
                'user_id'           =>  $user->id,
                'name'              =>  $request->name,
                'employment_type'   =>  $request->employment_type,
                'region_id'         =>  $request->region,
                'rate'              =>   $request->employer_rate,
                'employer_supplier' =>  $request->employer_supplier,
                'position'          =>  $request->employer_position,
            ];
            $labour->update($data);

            $checkLabTypeData = $request->add_labour_data;
            if($checkLabTypeData == 'add-labour-data'){
                return redirect()->route('admin.project.labour.listing')
                ->with('success','Labour detail update successfully');;
            }else{
                $response = ['success'=>true,'message'=>'Project labour updated successfully.','project'=>$project];
            }
        }else{
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>''];
        }
        return $response;
    }

    public function UpdateLabourAddToDairy(Request $request){
        return $this->StatusLabourUpdateAddToDairy($request);
    }

    public function DeleteLabour(Request $request,$id){
        return $this->LabourDelete($request,$id);
    }

    public function FinalStep($request)
    {
        if(isset($request->project_id) && !empty($request->project_id)){
            $project  = Projects::find($request->project_id);
            $project->update(['step'=>$request->step,'status'=>1]);
            $count    = ProjectLabours::where('project_id',$request->project_id)->count();
            if($count > 0){
                $response = ['success'=>true,'form_step'=>13,'message'=>'Project labour record added.','project'=>$project];
            }else{
                $response = ['success'=>false,'form_step'=>13,'message'=>'Please Add labour at least one','project'=>''];
            }
        }else{
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>''];
        }
        return $response;
    }

    public function MyProjectRegister($id){
        $project              = Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        if($project){
            $project_id       = $project->id;
            $job_control_jobs = $this->getJobCostControlList($project_id);
            return view('admin.project.my_project_register',compact('project','job_control_jobs'));
        }else{
            abort(404, "Project not found");
        }
    }

    public function MyProjectRegisterList(){
        $count =  Projects::where('step',13)->count();
        return view('admin.project.my_project_register_list',compact('count'));
    }

    public function MyProjectRegisterDatatableList(Request $request){
        $columns = array(
            0 =>'id',
            1 =>'project_code',
            2 =>'invoice_summary',
            3 =>'claim_progress_schedule',
            4 =>'claim_payment_summary',
            5 =>'variations_register',
            6 =>'eot_register',
            7 =>'action'
        );
        $totalData      = Projects::where('step',13)->count();
        $projects       = Projects::where('step',13)->withCount('invoice_summary','claim_progress_schedule','claim_payment_summary','variations_register','eot_register');
        $totalFiltered  = $totalData;
        $limit          = $request->input('length');
        $start          = $request->input('start');
        $order          = $columns[$request->input('order.0.column')];
        $dir            = $request->input('order.0.dir');
        if(!empty($request->input('columns.1.search.value'))){
            $search        =   $request->input('columns.1.search.value');
            $projects      =   $projects->where('name', 'LIKE', '%'.$search.'%');
        }
        if(!empty($request->input('columns.2.search.value'))){
            $search        =   $request->input('columns.2.search.value');
            $projects      =   $projects->where('code_name', 'LIKE', '%'.$search.'%');
        }
        if(!empty($request->input('columns.3.search.value'))){
            $search        =   $request->input('columns.3.search.value');
            $projects      =   $projects->where('assign_margin', 'LIKE', '%'.$search.'%');
        }
        $totalFiltered = $projects->where('step',13)->count();
        $projects    = $projects ->offset($start)->limit($limit)->orderBy('id',$dir)->get();

        $data = array();
        if(!empty($projects))
        {
            $i =0;
            foreach ($projects as $row)
            {
                $i++;
                $my_project_register_route                  =  route('admin.my.project.register',$row->id);
                $action                                     =  "<a href='{$my_project_register_route}' class='btn btn-sm btn-primary view-project-register'>View Project Register</a>";
                $nestedData['id']                           =   $i;
                $nestedData['project_code']                 =   $row->project_number;
                $nestedData['invoice_summary']              =   '<a href="'.route('admin.project.invoice.summary',[$row->id]).'">'.$row->invoice_summary_count.'</a>';
                $nestedData['claim_progress_schedule']      =   '<a href="'.route('admin.project.claim.summary',[$row->id]).'">'.$row->claim_progress_schedule_count.'</a>';
                $nestedData['claim_payment_summary']        =   '<a href="'.route('admin.project.claim.payment.summary.list',[$row->id]).'">'.$row->claim_payment_summary_count.'</a>';
                $nestedData['variations_register']          =   '<a href="'.route('admin.project.variation.list',[$row->id]).'">'.$row->variations_register_count.'</a>';
                $nestedData['eot_register']                 =   '<a href="'.route('admin.project.eot.list',[$row->id]).'">'.$row->eot_register_count.'</a>';
                $nestedData['action']                       =   $action;
                $data[]                                     =   $nestedData;
            }
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );
        return json_encode($json_data,true);
    }

    public function ProjectAutocomplete(Request $request)
    {
        if(isset($request['query']) && !empty($request['query'])){
            $keyword      = $request['query'];
            $assets        = Assets::where('asset_number', 'like', '%' . $keyword . '%')->get();
            if($assets->count() > 0){
                $output = array();
                foreach($assets as $asset){
                    $output[] = array('id'=>$asset->id,'name'=>$asset->asset_number);
                }
                return $output;
            }else{
                return array();
            }
        }
        if(isset($request->id) && !empty($request->id)){
            $asset        = Assets::find($request->id);
            if($asset){
                return $asset;
            }
        }
        if (isset($request->asset_type) && !empty($request->asset_type)) {
            $plant_capacities = PlantCapacities::where('plant_type_id', $request->asset_type)->get();
            $asset_capacity = $request->asset_capacity;
            $options = [];
            $selected = '';
            foreach ($plant_capacities as $key => $capacity) {
                $selected = ($asset_capacity == $capacity->id) ? 'selected' : '';
                $options[] = '<option value="' . $capacity->id . '" ' . $selected . '>' . $capacity->name . '</option>';
            }
            return json_encode(['html' => $options]);
        } else {
            return json_encode(['html' => '']);
        }
    }

    public function ProjectConfigPlantTypeEdit(Request $request,$id){
        return $this->EditPlantType($request,$id);
    }

    public function ProjectConfigPlantTypeSave(Request $request,$id =null){
        return $this->SavePlantType($request,$id);
    }

    public function ProjectConfigPlantTypeDelete(Request $request,$id){
        return $this->DeletePlantType($request,$id);
    }

    public function ProjectConfigPlantCapacityList(Request $request){
        return $this->getPlantCapacityListDatatable($request);
    }

    public function ProjectConfigPlantTypes(){
        $plant_types = PlantTypes::all();
        if($plant_types){
            $html  = '<select id="plant_capacity_2" class="form-select filter-input search-flatpick">';
            $html .= '<option value="">Select Plant Type</option>';
            foreach($plant_types as $type){
                $html .= "<option value='{$type->id}'>{$type->name}</option>";
            }
            $html .= '</select>';
            $response = ['success'=>true,'html'=>$html];
        }else{
            $response = ['success'=>true,'html'=>''];
        }
        return $response;
    }

    public function ProjectConfigPlantCapacitySave(Request $request,$id =null){
        return $this->SavePlantCapacity($request,$id);
    }

    public function ProjectConfigPlantCapacityEdit(Request $request,$id){
        return $this->EditPlantCapacity($request,$id);
    }

    public function ProjectConfigPlantCapacityDelete(Request $request,$id){
        return $this->DeletePlantCapacity($request,$id);
    }

    public function getJobCostControlList($id){
        $project =   Projects::with('client','pricing_schedules','assign_codes','materials')->where(['id'=>$id])->first();
        if($project){
            $project_codes = ProjectCodeCategories::where('status', 1)->get();
            $project_id       = $project->id;
            if($project_codes){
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
                    // $percentage_complete       = getJccPercentageComplete($budget_amount,$cost_to_date);
                    if ($contract_amount > 0) {
                        $totalPer = ($budget_amount / $contract_amount) * 100;
                    } else {
                        $totalPer = 0; 
                    }
                    
                    $percentage_complete       = getJccPercentageComplete($row, $project_id);
                    $current_margin            = getJccCurrentMargin($percentage_complete,$contract_amount,$cost_to_date);

                    if($percentage_complete > 0){
                        $final_cost            = getJccFinalCost($percentage_complete,$cost_to_date,$totalPer);
                    }else{
                        $final_cost            = 0.0;
                    }
                    if(!empty($current_margin)){
                        $current_margin_data        = $current_margin.'%';
                    }else{
                        $current_margin_data        = 0.0;
                    }
                    if($percentage_complete > 0){
                        $budget_variance        = $final_cost - $budget_amount;
                    }else{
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
                    $total_contract_amount      += (float) $contract_amount;
                    $total_budget_amount        += (float) $budget_amount;
                    $total_cost_to_date         += (float) $cost_to_date;
                    $total_current_margin       += (float) $current_margin;
                    $total_final_cost           += (float) $final_cost;
                    $total_budget_variance      += (float) $budget_variance;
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
                }else{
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

            foreach ($data as $key => $value) {
                $sumQty = ClaimProgressScheduleList::where('project_id', $project_id)
                    ->where('code_id', $value['project_code'])
                    ->sum('qty');
                $matchedSchedule = $project->pricing_schedules->firstWhere('code_id', $value['project_code']);
                if ($matchedSchedule) {
                    $data[$key]['claim_value'] = $sumQty * $matchedSchedule->rate;
                } else {
                    $data[$key]['claim_value'] = 0;
                }
            }
            return ['data'=>$data,'total'=>$total];
        }else{
            return [];
        }
    }

    public function getJobCostControl($id = null){
        if(!empty($id)){
            $project    =   Projects::with('client','pricing_schedules','assign_codes','materials')->where('id',$id)->first();
            $projects   =   Projects::with('client','pricing_schedules','assign_codes','materials')->get();
        }else{
            $project    =   Projects::with('client','pricing_schedules','assign_codes','materials')->first();
            $projects   =   Projects::with('client','pricing_schedules','assign_codes','materials')->get();
        }
        if($project){
            $project_codes    = ProjectCodeCategories::all();
            $project_id       = $project->id;
            if($project_codes){
                $job_control_jobs = $this->getJobCostControlList($project_id);
            }
            return view('admin.project.job_cost_control_list',compact('projects','project','job_control_jobs'));
        }else{
            abort(404, "Project not found");
        }
    }

    public function AddLabour(Request $request, $pid)
    {
        $project_regions    = ProjectRegions::all();
        $project_regions = $project_regions->sortBy(function($region) {
            return $region->id == 6 ? PHP_INT_MAX : $region->id;
        });
        $employment_types   = UserEmploymentTypes::all();
        $labour_positions   = LabourPositions::all();
        $suppliers          = SupplierCategories::get()->map->only('name', 'id');
        $labour_list        = $this->getuserByRole(6);
        return view('admin.project.labour.create_labour', compact('project_regions','employment_types','labour_positions','suppliers','pid','labour_list'));
    }

    public function editLabourData(Request $request,$id,$pid)
    {
        $projectLabour = ProjectLabours::find($id);
        if($projectLabour){
            $project_regions    = ProjectRegions::all();
            $project_regions = $project_regions->sortBy(function($region) {
                return $region->id == 6 ? PHP_INT_MAX : $region->id;
            });
            $employment_types   = UserEmploymentTypes::all();
            $labour_positions   = LabourPositions::all();
            $suppliers          = SupplierCategories::get()->map->only('name', 'id');
            $labour_list        = $this->getuserByRole(6);
            return view('admin.project.labour.update_labour', compact('projectLabour','project_regions','employment_types','labour_positions','suppliers','pid','labour_list'));
        }else{
            abort(404, "Project not found");
        }
    }

    public function labourListing(Request $request){
        return view('admin.project.labour.labour_listing');
    }

    public function createMaterial(Request $request, $pid)
    {
        $project = Projects::find($pid);
        if($project){
            $material_units     = Units::where('type',1)->get();
            $suppliers          = SupplierCategories::get()->map->only('name', 'id');
            $product_categories =DiaryProductCategories::all();
            return view('admin.project.material.create_material',compact(
                'product_categories','suppliers','material_units','pid'
            ));
        }else{
            abort(404, "Project not found");
        }
    }

    public function editMaterialData(Request $request,$id,$pid)
    {
        $projectMaterial = ProjectMaterials::find($id);
        if($projectMaterial){
            $material_units     = Units::where('type',1)->get();
            $suppliers          = SupplierCategories::get()->map->only('name', 'id');
            $product_categories =DiaryProductCategories::all();
            $dairyProduct = DiaryProducts::where('category_id', $projectMaterial->category_id)->get();
            return view('admin.project.material.update_material',compact('projectMaterial',
                'product_categories','suppliers','material_units','pid','dairyProduct'
            ));
        }else{
            abort(404, "Project not found");
        }
    }

    public function materialListing(Request $request)
    {
        $columns = array(
            0 => 'item',        
            1 => 'category_id', 
            2 => 'supplier',    
            3 => 'unit',        
            4 => 'rate',       
            5 => 'dockets',     
            6 => 'add_to_diary' 
        );
        $totalData = ProjectMaterials::count();
        $totalFiltered = $totalData;
        $materialsQuery = ProjectMaterials::query();
        if ($request->has('search') && !empty($request->search['value'])) {
            $search = $request->search['value'];
            $materialsQuery->where('item', 'like', "%$search%")
                ->orWhere('category_id', 'like', "%$search%")
                ->orWhere('supplier', 'like', "%$search%")
                ->orWhere('unit', 'like', "%$search%")
                ->orWhere('rate', 'like', "%$search%")
                ->orWhere('dockets', 'like', "%$search%");
            $totalFiltered = $materialsQuery->count();
        }
        $start = is_numeric($request->start) ? (int) $request->start : 0;
        $length = is_numeric($request->length) ? (int) $request->length : 10;
        $materials = $materialsQuery->skip($start)->take($length)->get();
        $data = [];
        foreach ($materials as $row) {
            $category_name = $row->category_id ? $row->category_id : '';
            $supplier_name = $row->supplier ? $row->supplier : '';
            $nestedData = [
                'item' => $row->item,
                'category_id' => $category_name,
                'supplier' => $supplier_name,
                'unit' => $row->unit,
                'rate' => $row->rate,
                'dockets' => $row->is_docket ? 'YES' : 'NO',
                'add_to_diary' => '<input type="checkbox" ' . ($row->add_to_diary ? 'checked' : '') . ' disabled>',
                'action' => '<a href="edit_route">Edit</a> <a href="delete_route">Delete</a>'
            ];
            $data[] = $nestedData;
        }
        return view('admin.project.material.material_listing', compact('data'));
    }

    public function searchMaterial(Request $request){
        $query = trim($request->search);

        $materials = ProjectMaterials::with(['supplier_item'])
            ->when($query, function ($q) use ($query) {
                $q->where(function ($innerQuery) use ($query) {
                    // 🔹 Search in supplier name
                    $innerQuery->whereHas('supplier_item', function ($subQ) use ($query) {
                        $subQ->where('name', 'like', "%{$query}%");
                    })

                    // 🔹 Search in material table fields
                    ->orWhere('rate', 'like', "%{$query}%")
                    ->orWhere('item', 'like', "%{$query}%");

                    // 🔹 Search in related DiaryProducts (product)
                    $innerQuery->orWhere(function ($subQ) use ($query) {
                        $subQ->whereIn('item', function ($subSub) use ($query) {
                            $subSub->select('id')
                                ->from('diary_products')
                                ->where('name', 'like', "%{$query}%");
                        });
                    });

                    // 🔹 Search in related DiaryProductCategories (category)
                    $innerQuery->orWhere(function ($subQ) use ($query) {
                        $subQ->whereIn('category_id', function ($subSub) use ($query) {
                            $subSub->select('id')
                                ->from('diary_product_categories')
                                ->where('name', 'like', "%{$query}%");
                        });
                    });
                });
            })
            ->latest()
            ->get();

        // 🔹 Attach product & category names like your DataTable
        foreach ($materials as $material) {
            $material->category_name = '';
            $material->item_name = '';

            if ($material->category_id) {
                $category = \App\Models\DiaryProductCategories::find($material->category_id);
                $material->category_name = $category->name ?? '';
            }

            if (!empty($material->item) && is_numeric($material->item)) {
                $item = \App\Models\DiaryProducts::find($material->item);
                $material->item_name = $item->name ?? '';
            }
        }

        return view('admin.project.material.material_table_body', compact('materials'))->render();
    }

    public function DownloadProjectMaterialList($id =null){
        return Excel::download(new ProjectMaterialExport($id), 'project_labour.xlsx');
    }
}
