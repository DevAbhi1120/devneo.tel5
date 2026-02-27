<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Clients;
use App\Models\User;
use App\Models\CheckList;
use App\Http\Traits\ClientTrait;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CheckListExport;
class CheckListController extends Controller
{
    use ClientTrait;

    // public function index()
    // {
    //     $checklists = CheckList::with(['user:id,first_name,last_name'])->select('id', 'user_id', 'last_name', 'emp_date', 'completed_by_first_name', 'completed_by_last_name', 'completed_by_signature', 'completed_by_date')
    //     ->orderBy('id', 'DESC')
    //     ->paginate(20);
    //     return view('admin.checklist.index',compact('checklists'));
    // }

    public function index(Request $request)
    {
        $query = CheckList::with(['user:id,first_name,last_name'])
            ->select('id', 'user_id', 'last_name', 'emp_date', 'completed_by_first_name', 'completed_by_last_name', 'completed_by_signature', 'completed_by_date');
        if ($request->ajax()) {
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
                })->orWhere('last_name', 'like', "%{$search}%");
            }
            $checklists = $query->orderBy('id', 'desc')->paginate(20);
            return view('admin.checklist.partials.index', compact('checklists'))->render();
        }
        $checklists = $query->orderBy('id', 'desc')->paginate(20);
        return view('admin.checklist.index', compact('checklists'));
    }

    public function create()
    {
    	$users = User::select('id', 'first_name', 'last_name')
            ->whereHas('roles', function ($query) {
                $query->where('role_id', '!=', 1);
            })->get();
        return view('admin.checklist.create',compact('users'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'user_id'            => 'required',
        ]);
        $manageData = [
            'option' => $request->manage_notify_option,
            'condition' => $request->manage_notify_condition,
            'notes' => $request->manage_notify_notes,
        ];
        $carRentalData = [
            'option' => $request->car_rental_option,
            'condition' => $request->car_rental_condition,
            'notes' => $request->car_rental_notes,
        ];
        $fuelCardData = [
            'option' => $request->fuel_card_option,
            'condition' => $request->fuel_card_condition,
            'notes' => $request->fuel_card_notes,
        ];
        $merchantCardData = [
            'option' => $request->merchant_card_option,
            'condition' => $request->merchant_card_condition,
            'notes' => $request->merchant_card_notes,
        ];
        $toolsReturnedData = [
            'option' => $request->tools_returned_option,
            'condition' => $request->tools_returned_condition,
            'notes' => $request->tools_returned_notes,
        ];
        $dongleReturnedData = [
            'option' => $request->dongle_returned_option,
            'condition' => $request->dongle_returned_condition,
            'notes' => $request->dongle_returned_notes,
        ];
        $phoneReturnedData = [
            'option' => $request->phone_returned_option,
            'condition' => $request->phone_returned_condition,
            'notes' => $request->phone_returned_notes,
        ];
        $laptopReturnedData = [
            'option' => $request->laptop_returned_option,
            'condition' => $request->laptop_returned_condition,
            'notes' => $request->laptop_returned_notes,
        ];
        $tabletReturnedData = [
            'option' => $request->tablet_returned_option,
            'condition' => $request->tablet_returned_condition,
            'notes' => $request->tablet_returned_notes,
        ];
        $creditCardReturnedData = [
            'option' => $request->credit_card_returned_option,
            'condition' => $request->credit_card_returned_condition,
            'notes' => $request->credit_card_returned_notes,
        ];
        $officeKeyReturnedData = [
            'option' => $request->office_key_returned_option,
            'condition' => $request->office_key_returned_condition,
            'notes' => $request->office_key_returned_notes,
        ];
        $payrollNotifyData = [
            'option' => $request->payroll_notify_option,
            'condition' => $request->payroll_notify_condition,
            'notes' => $request->payroll_notify_notes,
        ];
        $surveyOfferedData = [
            'option' => $request->survey_offered_option,
            'condition' => $request->survey_offered_condition,
            'notes' => $request->survey_offered_notes,
        ];
        $itNotifiedData = [
            'option' => $request->it_notified_option,
            'condition' => $request->it_notified_condition,
            'notes' => $request->it_notified_notes,
        ];
        $empTerminatedData = [
            'option' => $request->emp_terminated_option,
            'condition' => $request->emp_terminated_condition,
            'notes' => $request->emp_terminated_notes,
        ];
        if($request->hasFile('supporting_doc')) {
            $fileName       = time().'_'.$request->supporting_doc->getClientOriginalName();
            $path           = $request->file('supporting_doc')->store('public/checklist');
            $supporting_doc = basename($path);
            $directoryPath  = storage_path('app/public/checklist');
            chmod($directoryPath, 0755);
        }
        if($request->hasFile('completed_by_signature')) {
            $fileName = time().'_'.$request->completed_by_signature->getClientOriginalName();
            $path     = $request->file('completed_by_signature')->store('public/checklist');
            $completed_by_signature = basename($path);
            $directoryPath = storage_path('app/public/checklist');
            chmod($directoryPath, 0755);
        }
        $checklist = new CheckList();
        $checklist->user_id = $request->user_id;
        $checklist->last_name = $request->last_name;
        $checklist->emp_date = $request->emp_checklist_date;
        $checklist->manager_notified = json_encode($manageData);
        $checklist->car_returned = json_encode($carRentalData);
        $checklist->fuel_card_returned = json_encode($fuelCardData);
        $checklist->merchant_card_returned = json_encode($merchantCardData);
        $checklist->tools_returned = json_encode($toolsReturnedData);
        $checklist->doungle_returned = json_encode($dongleReturnedData);
        $checklist->phone_returned = json_encode($phoneReturnedData);
        $checklist->laptop_returned = json_encode($laptopReturnedData);
        $checklist->tablet_returned = json_encode($tabletReturnedData);
        $checklist->credit_card_returned = json_encode($creditCardReturnedData);
        $checklist->office_key_returned  = json_encode($officeKeyReturnedData);
        $checklist->payroll_notified = json_encode($payrollNotifyData);
        $checklist->survey_offered = json_encode($surveyOfferedData);
        $checklist->it_notified  = json_encode($itNotifiedData);
        $checklist->emp_terminated = json_encode($empTerminatedData);
        $checklist->completed_by_first_name = $request->completed_by_first_name;
        $checklist->completed_by_last_name = $request->completed_by_last_name;
        $checklist->completed_by_date = $request->completed_by_date;
        $checklist->supporting_doc = $supporting_doc ?? '';
        $checklist->completed_by_signature = $completed_by_signature ?? '';
        $checklist->save();
        return redirect()->route('admin.checklist.index')->with('success','Checklist Added successfully');
    }

    public function edit($id)
    {
        $users = User::select('id', 'first_name', 'last_name')
            ->whereHas('roles', function ($query) {
                $query->where('role_id', '!=', 1);
            })->get();
        $checklist = CheckList::find($id);
        $checklist->manager_notified = json_decode($checklist->manager_notified, true);
        $checklist->car_returned = json_decode($checklist->car_returned, true);
        $checklist->fuel_card_returned = json_decode($checklist->fuel_card_returned, true);
        $checklist->merchant_card_returned = json_decode($checklist->merchant_card_returned, true);
        $checklist->tools_returned = json_decode($checklist->tools_returned, true);
        $checklist->doungle_returned = json_decode($checklist->doungle_returned, true);
        $checklist->phone_returned = json_decode($checklist->phone_returned, true);
        $checklist->laptop_returned = json_decode($checklist->laptop_returned, true);
        $checklist->tablet_returned = json_decode($checklist->tablet_returned, true);
        $checklist->credit_card_returned = json_decode($checklist->credit_card_returned, true);
        $checklist->office_key_returned = json_decode($checklist->office_key_returned, true);
        $checklist->payroll_notified = json_decode($checklist->payroll_notified, true);
        $checklist->survey_offered = json_decode($checklist->survey_offered, true);
        $checklist->it_notified = json_decode($checklist->it_notified, true);
        $checklist->emp_terminated = json_decode($checklist->emp_terminated, true);
        if($checklist)
        {
            return view('admin.checklist.edit',compact('checklist', 'users'));
        }else{
            abort(404, "Checklist not found");
        }
    }

    public function update(Request $request,$id)
    {
        $this->validate($request, [
            'user_id'            => 'required',
        ]);
        $checklist = CheckList::find($id);
        if($checklist){
        $manageData = [
            'option' => $request->manage_notify_option,
            'condition' => $request->manage_notify_condition,
            'notes' => $request->manage_notify_notes,
        ];
        $carRentalData = [
            'option' => $request->car_rental_option,
            'condition' => $request->car_rental_condition,
            'notes' => $request->car_rental_notes,
        ];
        $fuelCardData = [
            'option' => $request->fuel_card_option,
            'condition' => $request->fuel_card_condition,
            'notes' => $request->fuel_card_notes,
        ];
        $merchantCardData = [
            'option' => $request->merchant_card_option,
            'condition' => $request->merchant_card_condition,
            'notes' => $request->merchant_card_notes,
        ];
        $toolsReturnedData = [
            'option' => $request->tools_returned_option,
            'condition' => $request->tools_returned_condition,
            'notes' => $request->tools_returned_notes,
        ];
        $dongleReturnedData = [
            'option' => $request->dongle_returned_option,
            'condition' => $request->dongle_returned_condition,
            'notes' => $request->dongle_returned_notes,
        ];
        $phoneReturnedData = [
            'option' => $request->phone_returned_option,
            'condition' => $request->phone_returned_condition,
            'notes' => $request->phone_returned_notes,
        ];
        $laptopReturnedData = [
            'option' => $request->laptop_returned_option,
            'condition' => $request->laptop_returned_condition,
            'notes' => $request->laptop_returned_notes,
        ];
        $tabletReturnedData = [
            'option' => $request->tablet_returned_option,
            'condition' => $request->tablet_returned_condition,
            'notes' => $request->tablet_returned_notes,
        ];
        $creditCardReturnedData = [
            'option' => $request->credit_card_returned_option,
            'condition' => $request->credit_card_returned_condition,
            'notes' => $request->credit_card_returned_notes,
        ];
        $officeKeyReturnedData = [
            'option' => $request->office_key_returned_option,
            'condition' => $request->office_key_returned_condition,
            'notes' => $request->office_key_returned_notes,
        ];
        $payrollNotifyData = [
            'option' => $request->payroll_notify_option,
            'condition' => $request->payroll_notify_condition,
            'notes' => $request->payroll_notify_notes,
        ];
        $surveyOfferedData = [
            'option' => $request->survey_offered_option,
            'condition' => $request->survey_offered_condition,
            'notes' => $request->survey_offered_notes,
        ];
        $itNotifiedData = [
            'option' => $request->it_notified_option,
            'condition' => $request->it_notified_condition,
            'notes' => $request->it_notified_notes,
        ];
        $empTerminatedData = [
            'option' => $request->emp_terminated_option,
            'condition' => $request->emp_terminated_condition,
            'notes' => $request->emp_terminated_notes,
        ];
        if($request->hasFile('supporting_doc')) {
                $fileName  = time().'_'.$request->supporting_doc->getClientOriginalName();
                $path      = $request->file('supporting_doc')->store('public/checklist');
                $supporting_doc = basename($path);
                $directoryPath = storage_path('app/public/checklist');
                chmod($directoryPath, 0755);
            }
            if($request->hasFile('completed_by_signature')) {
                $fileName  = time().'_'.$request->completed_by_signature->getClientOriginalName();
                $path      = $request->file('completed_by_signature')->store('public/checklist');
                $completed_by_signature = basename($path);
                $directoryPath = storage_path('app/public/checklist');
                chmod($directoryPath, 0755);
            }
            $data = [
                'user_id' => $request->user_id,
                'last_name' => $request->last_name,
                'emp_date' => $request->emp_checklist_date,
                'manager_notified' => json_encode($manageData),
                'car_returned' => json_encode($carRentalData),
                'fuel_card_returned' => json_encode($fuelCardData),
                'merchant_card_returned' => json_encode($merchantCardData),
                'tools_returned' => json_encode($toolsReturnedData),
                'doungle_returned' => json_encode($dongleReturnedData),
                'phone_returned' => json_encode($phoneReturnedData),
                'laptop_returned' => json_encode($laptopReturnedData),
                'tablet_returned' => json_encode($tabletReturnedData),
                'credit_card_returned' => json_encode($creditCardReturnedData),
                'office_key_returned' => json_encode($officeKeyReturnedData),
                'payroll_notified' => json_encode($payrollNotifyData),
                'survey_offered' => json_encode($surveyOfferedData),
                'it_notified' => json_encode($itNotifiedData),
                'emp_terminated' => json_encode($empTerminatedData),
                'completed_by_first_name' => $request->completed_by_first_name,
                'completed_by_last_name' => $request->completed_by_last_name,
                'completed_by_date' => $request->completed_by_date,
                'supporting_doc' => $supporting_doc ?? $checklist->supporting_doc,
                'completed_by_signature' => $completed_by_signature ?? $checklist->completed_by_signature,
            ];
            $checklist = $checklist->update($data);
            if($checklist){
                return redirect()->route('admin.checklist.index')->with('success','Checklist Update successfully');
            }
        }else{
            abort(404, "Checklist not found");
        }
    }

    public function StatusUpdate(Request $request,$id){
        $client = Clients::find($id);
        if($client){
            $status = $request->status;
            $update = ['status'=>$status];
            $client->update($update);
            $response = ['success'=>true];
        }else{
            $response = ['success'=>false];
        }
        return $response;
    }

    public function show(Request $request,$id){
        $checklist = CheckList::with('user')->find($id);
        $checklist->manager_notified = json_decode($checklist->manager_notified, true);
        $checklist->car_returned = json_decode($checklist->car_returned, true);
        $checklist->fuel_card_returned = json_decode($checklist->fuel_card_returned, true);
        $checklist->merchant_card_returned = json_decode($checklist->merchant_card_returned, true);
        $checklist->tools_returned = json_decode($checklist->tools_returned, true);
        $checklist->doungle_returned = json_decode($checklist->doungle_returned, true);
        $checklist->phone_returned = json_decode($checklist->phone_returned, true);
        $checklist->laptop_returned = json_decode($checklist->laptop_returned, true);
        $checklist->tablet_returned = json_decode($checklist->tablet_returned, true);
        $checklist->credit_card_returned = json_decode($checklist->credit_card_returned, true);
        $checklist->office_key_returned = json_decode($checklist->office_key_returned, true);
        $checklist->payroll_notified = json_decode($checklist->payroll_notified, true);
        $checklist->survey_offered = json_decode($checklist->survey_offered, true);
        $checklist->it_notified = json_decode($checklist->it_notified, true);
        $checklist->emp_terminated = json_decode($checklist->emp_terminated, true);
        if($checklist){
            return view('admin.checklist.show',compact('checklist'));
        }else{
            abort(404, "Checklist not found");
        }
    }

    public function delete(Request $request,$id){
        $client = Clients::with('project')->find($id);
        if($client){
            if($client->project->count() == 0){
                $file = 'client_logo/'.$client->client_logo;
                Storage::disk('public')->delete($file);
                $client->delete();
                return redirect()->route('admin.checklist.index')
                ->with('success','Checklist Deleted successfully');
            }else{
                return redirect()->route('admin.checklist.index')
                ->with('error','You cannot delete this client because this client has already been assigned to the project');
            }
        }
        else{
            abort(404, "Checklist not found");
        }
    }

    public function DownloadCheckList(){
        $checkList = CheckList::orderBy('id', 'desc')->get();
        if (!$checkList) {
            abort(401, "Check list not found");
        }
        $fileName   = 'check_list_data' . '.xlsx';
        return Excel::download(new CheckListExport($checkList), $fileName);
    }
}

