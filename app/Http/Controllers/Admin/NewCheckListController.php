<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AssetCheckList;

class NewCheckListController extends Controller
{
    public function index(){
        $checklists = AssetCheckList::with(['user:id,first_name,last_name'])->select('id', 'user_id', 'last_name', 'emp_date', 'completed_by_first_name', 'completed_by_last_name', 'completed_by_signature', 'completed_by_date')
        ->orderBy('id', 'DESC')
        ->paginate(20);
        return view('admin.new_checklist.index',compact('checklists'));
    }

    public function create(){
    	$users = User::select('id', 'first_name', 'last_name')
			    ->whereHas('roles', function ($query) {
			        $query->where('role_id', '!=', 1);
			    })->get();
        return view('admin.new_checklist.create',compact('users'));
    }

    public function store(Request $request){
        $this->validate($request, [
            'user_id'            => 'required',
        ]);
        $companyCarData = [
            'option' => $request->company_car_option,
            'condition' => $request->company_car_condition,
            'asset' => $request->company_car_asset,
            'notes' => $request->company_car_notes,
        ];
        $fuelCardData = [
            'option' => $request->fuel_card_option,
            'condition' => $request->fuel_card_condition,
            'asset' => $request->fuel_card_asset,
            'notes' => $request->fuel_card_notes,
        ];
        $merchantCardData = [
            'option' => $request->merchant_card_option,
            'condition' => $request->merchant_card_condition,
            'asset' => $request->merchant_card_asset,
            'notes' => $request->merchant_card_notes,
        ];
        $toolsData = [
            'option' => $request->tools_option,
            'condition' => $request->tools_condition,
            'asset' => $request->tools_asset,
            'notes' => $request->tools_notes,
        ];
        $dongleData = [
            'option' => $request->dongle_option,
            'condition' => $request->dongle_condition,
            'asset' => $request->dongle_asset,
            'notes' => $request->dongle_notes,
        ];
        $phoneData = [
            'option' => $request->mobile_phone_option,
            'condition' => $request->mobile_phone_condition,
            'asset' => $request->mobile_phone_asset,
            'notes' => $request->mobile_phone_notes,
        ];
        $laptopData = [
            'option' => $request->laptop_option,
            'condition' => $request->laptop_condition,
            'asset' => $request->laptop_asset,
            'notes' => $request->laptop_notes,
        ];
        $tabletData = [
            'option' => $request->tablet_option,
            'condition' => $request->tablet_condition,
            'asset' => $request->tablet_asset,
            'notes' => $request->tablet_notes,
        ];
        $creditCardData = [
            'option' => $request->credit_card_option,
            'condition' => $request->credit_card_condition,
            'asset' => $request->credit_card_asset,
            'notes' => $request->credit_card_notes,
        ];
        $officeKeyData = [
            'option' => $request->office_key_option,
            'condition' => $request->office_key_condition,
            'asset' => $request->office_key_asset,
            'notes' => $request->office_key_notes,
        ];
        if($request->hasFile('supporting_doc')) {
            $fileName       = time().'_'.$request->supporting_doc->getClientOriginalName();
            $path           = $request->file('supporting_doc')->store('public/checklist');
            $supporting_doc = basename($path);
            $directoryPath  = storage_path('app/public/checklist');
            chmod($directoryPath, 0755);
        }
        if($request->hasFile('completed_by_signature')) {
            $fileName                    = time().'_'.$request->completed_by_signature->getClientOriginalName();
            $path                   = $request->file('completed_by_signature')->store('public/checklist');
            $completed_by_signature = basename($path);
            $directoryPath          = storage_path('app/public/checklist');
            chmod($directoryPath, 0755);
        }
        if($request->hasFile('employee_signature')) {

            $fileName = time().'_'.$request->employee_signature->getClientOriginalName();
            $path     = $request->file('employee_signature')->store('public/checklist');
            $employee_signature = basename($path);
            $directoryPath      = storage_path('app/public/checklist');
            chmod($directoryPath, 0755);
        }
        $checklist = new AssetCheckList();
        $checklist->user_id = $request->user_id;
        $checklist->last_name = $request->last_name;
        $checklist->emp_date = $request->emp_checklist_date;
        $checklist->company_car = json_encode($companyCarData);
        $checklist->fuel_card = json_encode($fuelCardData);
        $checklist->merchant_card = json_encode($merchantCardData);
        $checklist->tools = json_encode($toolsData);
        $checklist->dongle = json_encode($dongleData);
        $checklist->mobile_phone = json_encode($phoneData);
        $checklist->laptop = json_encode($laptopData);
        $checklist->tablet = json_encode($tabletData);
        $checklist->credit_card = json_encode($creditCardData);
        $checklist->office_key  = json_encode($officeKeyData);
        $checklist->completed_by_first_name = $request->completed_by_first_name;
        $checklist->completed_by_last_name = $request->completed_by_last_name;
        $checklist->completed_by_date = $request->completed_by_date;
        $checklist->supporting_doc = $supporting_doc ?? '';
        $checklist->completed_by_signature = $completed_by_signature ?? '';
        $checklist->employee_signature = $employee_signature ?? '';
        $checklist->employee_date = $request->employee_date;
        $checklist->save();
        return redirect()->route('admin.asset.checklist.index')
                    ->with('success','Checklist Added successfully');
    }

    public function edit($id){
        $users = User::select('id', 'first_name', 'last_name')
                ->whereHas('roles', function ($query) {
                    $query->where('role_id', '!=', 1);
                })->get();
        $checklist = AssetCheckList::find($id);
        $checklist->company_car = json_decode($checklist->company_car, true);
        $checklist->fuel_card = json_decode($checklist->fuel_card, true);
        $checklist->merchant_card = json_decode($checklist->merchant_card, true);
        $checklist->tools = json_decode($checklist->tools, true);
        $checklist->dongle = json_decode($checklist->dongle, true);
        $checklist->mobile_phone = json_decode($checklist->mobile_phone, true);
        $checklist->laptop = json_decode($checklist->laptop, true);
        $checklist->tablet = json_decode($checklist->tablet, true);
        $checklist->credit_card = json_decode($checklist->credit_card, true);
        $checklist->office_key = json_decode($checklist->office_key, true);
        if($checklist){
            return view('admin.new_checklist.edit',compact('checklist', 'users'));
        }else{
            abort(404, "Checklist not found");
        }
    }



    public function update(Request $request,$id){
        $this->validate($request, [
            'user_id'            => 'required',
        ]);
        $checklist = AssetCheckList::find($id);
        if($checklist){
        $companyCarData = [
            'option' => $request->company_car_option,
            'condition' => $request->company_car_condition,
            'asset' => $request->company_car_asset,
            'notes' => $request->company_car_notes,
        ];
        $fuelCardData = [
            'option' => $request->fuel_card_option,
            'condition' => $request->fuel_card_condition,
            'asset' => $request->fuel_card_asset,
            'notes' => $request->fuel_card_notes,
        ];
        $merchantCardData = [
            'option' => $request->merchant_card_option,
            'condition' => $request->merchant_card_condition,
            'asset' => $request->merchant_card_asset,
            'notes' => $request->merchant_card_notes,
        ];
        $toolsData = [
            'option' => $request->tools_option,
            'condition' => $request->tools_condition,
            'asset' => $request->tools_asset,
            'notes' => $request->tools_notes,
        ];
        $dongleData = [
            'option' => $request->dongle_option,
            'condition' => $request->dongle_condition,
            'asset' => $request->dongle_asset,
            'notes' => $request->dongle_notes,
        ];
        $phoneData = [
            'option' => $request->mobile_phone_option,
            'condition' => $request->mobile_phone_condition,
            'asset' => $request->mobile_phone_asset,
            'notes' => $request->mobile_phone_notes,
        ];
        $laptopData = [
            'option' => $request->laptop_option,
            'condition' => $request->laptop_condition,
            'asset' => $request->laptop_asset,
            'notes' => $request->laptop_notes,
        ];
        $tabletData = [
            'option' => $request->tablet_option,
            'condition' => $request->tablet_condition,
            'asset' => $request->tablet_asset,
            'notes' => $request->tablet_notes,
        ];
        $creditCardData = [
            'option' => $request->credit_card_option,
            'condition' => $request->credit_card_condition,
            'asset' => $request->credit_card_asset,
            'notes' => $request->credit_card_notes,
        ];
        $officeKeyData = [
            'option' => $request->office_key_option,
            'condition' => $request->office_key_condition,
            'asset' => $request->office_key_asset,
            'notes' => $request->office_key_notes,
        ];
        if($request->hasFile('supporting_doc')) {
            $fileName       = time().'_'.$request->supporting_doc->getClientOriginalName();
            $path           = $request->file('supporting_doc')->store('public/checklist');
            $supporting_doc = basename($path);
            $directoryPath  = storage_path('app/public/checklist');
            chmod($directoryPath, 0755);
        }
        if($request->hasFile('completed_by_signature')) {
            $fileName               = time().'_'.$request->completed_by_signature->getClientOriginalName();
            $path                   = $request->file('completed_by_signature')->store('public/checklist');
            $completed_by_signature = basename($path);
            $directoryPath = storage_path('app/public/checklist');
            chmod($directoryPath, 0755);
        }

        if($request->hasFile('employee_signature')) {
            $fileName           = time().'_'.$request->employee_signature->getClientOriginalName();
            $path               = $request->file('employee_signature')->store('public/checklist');
            $employee_signature = basename($path);
            $directoryPath = storage_path('app/public/checklist');
            chmod($directoryPath, 0755);
        }

        $data = [
                'user_id' => $request->user_id,
                'last_name' => $request->last_name,
                'emp_date' => $request->emp_checklist_date,
                'company_car' => json_encode($companyCarData),
                'fuel_card' => json_encode($fuelCardData),
                'merchant_card' => json_encode($merchantCardData),
                'tools' => json_encode($toolsData),
                'dongle' => json_encode($dongleData),
                'mobile_phone' => json_encode($phoneData),
                'laptop' => json_encode($laptopData),
                'tablet' => json_encode($tabletData),
                'credit_card' => json_encode($creditCardData),
                'office_key' => json_encode($officeKeyData),
                'completed_by_first_name' => $request->completed_by_first_name,
                'completed_by_last_name' => $request->completed_by_last_name,
                'completed_by_date' => $request->completed_by_date,
                'supporting_doc' => $supporting_doc ?? $checklist->supporting_doc,
                'completed_by_signature' => $completed_by_signature ?? $checklist->completed_by_signature,
                'employee_signature' => $employee_signature ?? $checklist->employee_signature,
                'employee_date' => $request->employee_date,
            ];
            $checklist = $checklist->update($data);
            if($checklist){
                return redirect()->route('admin.asset.checklist.index')
                        ->with('success','Checklist Update successfully');
            }
        }else{
            abort(404, "Checklist not found");
        }
    }

    public function show(Request $request,$id){
        $checklist = AssetCheckList::with('user')->find($id);
        $checklist->company_car = json_decode($checklist->company_car, true);
        $checklist->fuel_card = json_decode($checklist->fuel_card, true);
        $checklist->merchant_card = json_decode($checklist->merchant_card, true);
        $checklist->tools = json_decode($checklist->tools, true);
        $checklist->dongle = json_decode($checklist->dongle, true);
        $checklist->mobile_phone = json_decode($checklist->mobile_phone, true);
        $checklist->laptop = json_decode($checklist->laptop, true);
        $checklist->tablet = json_decode($checklist->tablet, true);
        $checklist->credit_card = json_decode($checklist->credit_card, true);
        $checklist->office_key = json_decode($checklist->office_key, true);
        if($checklist){
            return view('admin.new_checklist.show',compact('checklist'));
        }else{
            abort(404, "Checklist not found");
        }
    }
}

