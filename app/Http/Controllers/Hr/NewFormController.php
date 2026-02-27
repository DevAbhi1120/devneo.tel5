<?php
namespace App\Http\Controllers\Hr;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\{User,ContractAdjustment,DisciplinaryNotice,CompanyInduction,UserForms,UserDocuments};
use App\Http\Traits\{UserTrait};
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

use App\Exports\DocumentExport;
class NewFormController extends Controller
{
	use UserTrait;
	public function index(){
		$allAdjustments=ContractAdjustment::get();
		foreach ($allAdjustments as $adjustment) {
			// $adjustment->proposed_by_id = User::where('id',$adjustment->proposed_by_id)->first()->name;
			$proposer = User::find($adjustment->proposed_by_id);
			$adjustment->proposed_by_name = $proposer ? $proposer->name : '';

			$be_approved = User::find($adjustment->to_be_approved_id);
			$adjustment->to_be_approved_name = $be_approved ? $be_approved->name : '';
		}
		return view('hr.new_form.contractAdjustment.index',compact('allAdjustments'));
	}

	#@==== Create New contract ====@#
	public function createNewContract(){
		$role_ids = ['7','8', '10','12'];
		$proposedByUsers = User::whereHas('roles', function ($q) use ($role_ids) {
		    $q->whereIn('id', $role_ids);
		})->get();	

		$role_ap_ids=['7','8','12'];
		$tobeApprovedUsers = User::whereHas('roles', function ($q) use ($role_ap_ids) {
		    $q->whereIn('id', $role_ap_ids);
		})->get();
		return view('hr.new_form.contractAdjustment.create',compact('proposedByUsers','tobeApprovedUsers'));
	}

	#@==== Get All Employees ====@#
	public function getAllEmployees(Request $request){	
		$term = $request->input('nameVal');
	    $employees = User::where('name', 'LIKE', '%' . $term . '%')->pluck('name');
	    return response()->json($employees);
	}

	#@==== store contract adjustment ====@#
	public function storeContractAdjustment(Request $request){
		$loggedInUser=Auth::user()->id;
		if($request->hasFile('signature')) {
            $fileName                    = time().'_'.$request->signature->getClientOriginalName();
            $path                        = $request->file('signature')->store('public/signature');
            $signature                 = basename($path);
        }
        $user_id=User::where('name',$request->employee_name)->first()->id;
		$ins['employee_name']=$request->employee_name;
		$ins['reason_for_adjustment']=$request->reason_for_adjustment;
		$ins['other_reason']=$request->other_reason;
		$ins['supporting_narration']=$request->supporting_narration;
		$ins['payment_type']=$request->payment_type;
		$ins['revised_payment']=$request->revised_amount;
		$ins['proposed_condition']=$request->revised_proposed_conditions;
		$ins['effective_date']=$request->proposed_effective_date;
		$ins['proposed_by_id']=$request->proposed_by;
		$ins['to_be_approved_id']=$request->to_be_approved_by;
		$ins['date']=$request->date;
		$ins['signature']=$signature ?? '';
		$client = ContractAdjustment::create($ins);
        if($client){

        	save_notification("Contract Adjustment","Contract Adjustment Created","Contract Adjustment Created",$loggedInUser,$user_id,"0");

        	$usrFrm['user_id']=User::where('name',$request->employee_name)->first()->id;
        	$usrFrm['form_Type']="contract_adjustment";
        	$usrFrm['form_id']=$client->id;
        	UserForms::create($usrFrm);
            return redirect()->route('hr.contract.adjustment.list')
                        ->with('success','Contract Added successfully');
        }
	}

	#@==== Show Edit Contract Page ====@#
	public function editContract($id){
		$contract=ContractAdjustment::find($id);
		$role_ids = ['7','8', '10','12'];
		$proposedByUsers = User::whereHas('roles', function ($q) use ($role_ids) {
		    $q->whereIn('id', $role_ids);
		})->get();	
		$role_ap_ids=['7','8','12'];
		$tobeApprovedUsers = User::whereHas('roles', function ($q) use ($role_ap_ids) {
		    $q->whereIn('id', $role_ap_ids);
		})->get();
		return view('hr.new_form.contractAdjustment.edit',compact('proposedByUsers','tobeApprovedUsers','contract'));
	}

	#@==== update contract ====@#
	public function updateContractAdjustment(Request $request,$id){
		$contract = ContractAdjustment::find($id);
		if($contract){
			if($request->hasFile('signature')) {
                $file = 'signature/'.$contract->signature;
                Storage::disk('public')->delete($file);
                $fileName                    = time().'_'.$request->signature->getClientOriginalName();
                $path                        = $request->file('signature')->store('public/signature');
                $signature                 = basename($path);
            }
            $upd['employee_name']=$request->employee_name;
			$upd['reason_for_adjustment']=$request->reason_for_adjustment;
			$upd['other_reason']=$request->other_reason;
			$upd['supporting_narration']=$request->supporting_narration;
			$upd['payment_type']=$request->payment_type;
			$upd['revised_payment']=$request->revised_amount;
			$upd['proposed_condition']=$request->revised_proposed_conditions;
			$upd['effective_date']=$request->proposed_effective_date;
			$upd['proposed_by_id']=$request->proposed_by;
			$upd['to_be_approved_id']=$request->to_be_approved_by;
			$upd['date']=$request->date;
			$upd['signature']=$signature ?? '';
			$client = $contract->update($upd);
            if($client){
            	$getUserForm=UserForms::where('form_id',$id)->where('form_Type','contract_adjustment')->first()->id;
            	$usrUpdate=UserForms::find($getUserForm);
            	$usrFrm['user_id']=User::where('name',$request->employee_name)->first()->id;
	        	$usrUpdate->update($usrFrm);
                return redirect()->route('hr.contract.adjustment.list')
                            ->with('success','Contract Update successfully');
            }
		} else {
            abort(404, "Client not found");
        }
	}

	#@==== View Contract Details ====@#
	public function viewContract($id){
		$contract=ContractAdjustment::find($id);
		if (isset($contract)) {
			$contract->proposed_by_id = isset($contract->proposed_by_id) && $contract->proposed_by_id 
				? User::where('id', $contract->proposed_by_id)->first()->name 
				: '';
		}

		if (isset($contract) && isset($contract->to_be_approved_id)) {
			$user = User::where('id', $contract->to_be_approved_id)->first();
			$contract->to_be_approved_id = $user ? $user->name : ''; // Assign name or empty string if user not found
		}

		return view('hr.new_form.contractAdjustment.view',compact('contract'));
	}	


	#@==== delete Contract ====@#
	public function deleteContract(Request $request,$id){
		$client = ContractAdjustment::find($id);
		if($client){			
		    $file = 'signature/'.$client->signature;
		    Storage::disk('public')->delete($file);
		    $client->delete();
		    return redirect()->route('hr.contract.adjustment.list')
		    ->with('success','Contract Deleted successfully');
		}
		else{
			abort(404, "Client not found");
		}

	}



	// Disciplinary Notice Functions
	#@==== Disciplinary list index ====@#
	public function disciplinaryList(){
		$allNotices=DisciplinaryNotice::get();
		foreach ($allNotices as $notices) {
			$notices->disciplinary_action_by=User::where('id',$notices->disciplinary_action_by)->first()->name;
			$notices->to_be_reviewed_by=User::where('id',$notices->to_be_reviewed_by)->first()->name;
		}
		return view('hr.new_form.disciplinaryNotice.index',compact('allNotices'));
	}


	#@==== Create notice function ====@#
	public function createNewNotice(){
		$role_ids = ['3','4','7','12'];
		$proposedByUsers = User::whereHas('roles', function ($q) use ($role_ids) {
		    $q->whereIn('id', $role_ids);
		})->get();	

		$role_ap_ids=['7','8','12'];
		$tobeApprovedUsers = User::whereHas('roles', function ($q) use ($role_ap_ids) {
		    $q->whereIn('id', $role_ap_ids);
		})->get();
		return view('hr.new_form.disciplinaryNotice.create',compact('proposedByUsers','tobeApprovedUsers')	);
	}


	#@==== Store Notice Function ====@#
	public function storeNotice(Request $request)
	{
		$loggedInUser=Auth::user()->id;
		if($request->hasFile('hr_sign')) {
            $fileName                    = time().'_'.$request->hr_sign->getClientOriginalName();
            $path                        = $request->file('hr_sign')->store('public/hr_sign');
            $hr_sign                 = basename($path);
        }
        if($request->hasFile('employee_sign')) {
            $fileName                    = time().'_'.$request->employee_sign->getClientOriginalName();
            $path                        = $request->file('employee_sign')->store('public/employee_sign');
            $employee_sign                 = basename($path);
        }
        $user_id=User::where('name',$request->employee_name)->first()->id;
		$ins['employee_name']=$request->employee_name;
		$ins['date']=$request->date;
		$ins['disciplinary_action_by']=$request->disciplinary_action_by;
		$ins['to_be_reviewed_by']=$request->to_be_reviewed_by;
		$ins['event_narration']=$request->event_narration;
		$ins['displinary_action']=$request->displinary_action;
		$ins['remediation_narration']=$request->remediation_narration;
		$ins['employee_email']=$request->employee_email;
		$ins['hr_sign']=$hr_sign ?? '';
		$ins['employee_sign']=$employee_sign ?? '';
		$discipline=DisciplinaryNotice::create($ins);
		if($discipline){

			save_notification("Disciplinary Notice","Disciplinary Notice Created","Disciplinary Notice Created",$loggedInUser,$user_id,"0");

			$usrFrm['user_id']=User::where('name',$request->employee_name)->first()->id;
        	$usrFrm['form_Type']="disciplinary_action";
        	$usrFrm['form_id']=$discipline->id;
        	UserForms::create($usrFrm);
            return redirect()->route('hr.disciplinary.notice.list')
                        ->with('success','Notice Added successfully');
        }
	}


	#@==== show edit page ====@#
	public function editNotice($id){
		$notice=DisciplinaryNotice::find($id);

		$role_ids = ['3','4','7','12'];
		$proposedByUsers = User::whereHas('roles', function ($q) use ($role_ids) {
		    $q->whereIn('id', $role_ids);
		})->get();	

		$role_ap_ids=['7','8','12'];
		$tobeApprovedUsers = User::whereHas('roles', function ($q) use ($role_ap_ids) {
		    $q->whereIn('id', $role_ap_ids);
		})->get();
		return view('hr.new_form.disciplinaryNotice.edit',compact('proposedByUsers','tobeApprovedUsers','notice')	);
	}


	#@==== Update Notice ====@#
	public function updateDisciplinaryNotice(Request $request,$id){
		$notice = DisciplinaryNotice::find($id);
		if($notice){
			if($request->hasFile('hr_sign')) {
                $file = 'hr_sign/'.$notice->hr_sign;
                Storage::disk('public')->delete($file);
                $fileName                    = time().'_'.$request->hr_sign->getClientOriginalName();
                $path                        = $request->file('hr_sign')->store('public/hr_sign');
                $hr_sign                 = basename($path);
            }
            if($request->hasFile('employee_sign')) {
                $file = 'employee_sign/'.$notice->employee_sign;
                Storage::disk('public')->delete($file);
                $fileName                    = time().'_'.$request->employee_sign->getClientOriginalName();
                $path                        = $request->file('employee_sign')->store('public/employee_sign');
                $employee_sign                 = basename($path);
            }
            $upd['employee_name']=$request->employee_name;
			$upd['date']=$request->date;
			$upd['disciplinary_action_by']=$request->disciplinary_action_by;
			$upd['to_be_reviewed_by']=$request->to_be_reviewed_by;
			$upd['event_narration']=$request->event_narration;
			$upd['displinary_action']=$request->displinary_action;
			$upd['remediation_narration']=$request->remediation_narration;
			$upd['employee_email']=$request->employee_email;
			$upd['hr_sign']=$hr_sign ?? '';
			$upd['employee_sign']=$employee_sign ?? '';
			$update = $notice->update($upd);
            if($update){
            	$getUserForm=UserForms::where('form_id',$id)->where('form_Type','disciplinary_action')->first()->id;
            	$usrUpdate=UserForms::find($getUserForm);
            	$usrFrm['user_id']=User::where('name',$request->employee_name)->first()->id;
	        	$usrUpdate->update($usrFrm);
                return redirect()->route('hr.disciplinary.notice.list')
                            ->with('success','Notice Update successfully');
            }
		}else{
            abort(404, "Client not found");
        }
	}


	#@==== View Notice ====@#
	public function viewNotice($id){
		$notice=DisciplinaryNotice::find($id);

		$notice->disciplinary_action_by=User::where('id',$notice->disciplinary_action_by)->first()->name;
		$notice->to_be_reviewed_by=User::where('id',$notice->to_be_reviewed_by)->first()->name;

		return view('hr.new_form.disciplinaryNotice.view',compact('notice'));
	}


	#@=== Delete Notice ====@#
	public function deleteNotice(Request $request,$id){
		$notice = DisciplinaryNotice::find($id);
		if($notice){
		    $notice->delete();
		    return redirect()->route('hr.disciplinary.notice.list')
		    ->with('success','Notice Deleted successfully');
		}
		else{
			abort(404, "Notice not found");
		}
	}


	// Company induction 
	#@==== Show All company Induction List ====@#
	public function companyInductionList(){
		$allInductions=CompanyInduction::get();
		foreach ($allInductions as $induction) {
			$induction->induction_conducted_by=User::where('id',$induction->induction_conducted_by)->first()->name;
		}
		return view('hr.new_form.companyInduction.index',compact('allInductions'));	
	}

	#@==== Create new Induction ====@#
	public function createNewInduction(){
		$role_ids = ['3','7','11','12'];
		$conductedBy = User::whereHas('roles', function ($q) use ($role_ids) {
		    $q->whereIn('id', $role_ids);
		})->get();	
		return view('hr.new_form.companyInduction.create',compact('conductedBy'));
	}

	#@==== Store Induction ====@#
	public function storeInduction(Request $request){
		$loggedInUser=Auth::user()->id;
		$user_id=User::where('name',$request->employee_name)->first()->id;

		if($request->hasFile('inductor_sign')) {
            $fileName                    = time().'_'.$request->inductor_sign->getClientOriginalName();
            $path                        = $request->file('inductor_sign')->store('public/inductor_sign');
            $inductor_sign                 = basename($path);
        }
        if($request->hasFile('employee_sign')) {
            $fileName                    = time().'_'.$request->employee_sign->getClientOriginalName();
            $path                        = $request->file('employee_sign')->store('public/employee_sign');
            $employee_sign                 = basename($path);
        }
		$ins['employee_name']=$request->employee_name;
		$ins['date_of_induction']=$request->date_of_induction;
		$ins['emp_com_date']=$request->emp_com_date;
		$ins['induction_conducted_by']=$request->induction_conducted_by;
		$ins['bank_details_provided']=$request->bank_details_provided;
		$ins['tax_file_number']=$request->tax_file_number;
		$ins['superannuation']=$request->superannuation;
		$ins['neo_policies']=$request->neo_policies;
		$ins['neo_hseq_procedure']=$request->neo_hseq_procedure;
		$ins['app_demonstration']=$request->app_demonstration;
		$ins['uniform_provided']=$request->uniform_provided;
		$ins['office_alarm_system']=$request->office_alarm_system;
		$ins['vehicle_handover']=$request->vehicle_handover;
		$ins['employee_email']=$request->employee_email;
		$ins['inductor_sign']=$inductor_sign ?? '';
		$ins['employee_sign']=$employee_sign ?? '';
		$induction=CompanyInduction::create($ins);
		if($induction){
			save_notification("Company Induction","Company Induction Created","Company Induction Created",$loggedInUser,$user_id,"0");

			$usrFrm['user_id']=User::where('name',$request->employee_name)->first()->id;
        	$usrFrm['form_Type']="company_induction";
        	$usrFrm['form_id']=$induction->id;
        	UserForms::create($usrFrm);
            return redirect()->route('hr.company.induction.list')
                        ->with('success','Induction Added successfully');
        }
	}

	#@==== Edit Page show function ====@#
	public function editInduction($id){
		$induction=CompanyInduction::find($id);

		$role_ids = ['3','7','11','12'];
		$conductedBy = User::whereHas('roles', function ($q) use ($role_ids) {
		    $q->whereIn('id', $role_ids);
		})->get();	
		return view('hr.new_form.companyInduction.edit',compact('conductedBy','induction'));	
	}

	#@==== Update Company Induction ====@#
	public function updateCompanyInduction(Request $request,$id){
		$induction = CompanyInduction::find($id);
		if($induction){
			if($request->hasFile('inductor_sign')) {
                $file = 'inductor_sign/'.$induction->inductor_sign;
                Storage::disk('public')->delete($file);
                $fileName                    = time().'_'.$request->inductor_sign->getClientOriginalName();
                $path                        = $request->file('inductor_sign')->store('public/inductor_sign');
                $inductor_sign                 = basename($path);
            }
            if($request->hasFile('employee_sign')) {
                $file = 'employee_sign/'.$induction->employee_sign;
                Storage::disk('public')->delete($file);
                $fileName                    = time().'_'.$request->employee_sign->getClientOriginalName();
                $path                        = $request->file('employee_sign')->store('public/employee_sign');
                $employee_sign                 = basename($path);
            }
            $upd['employee_name']=$request->employee_name;
			$upd['date_of_induction']=$request->date_of_induction;
			$upd['emp_com_date']=$request->emp_com_date;
			$upd['induction_conducted_by']=$request->induction_conducted_by;
			$upd['bank_details_provided']=$request->bank_details_provided;
			$upd['tax_file_number']=$request->tax_file_number;
			$upd['superannuation']=$request->superannuation;
			$upd['neo_policies']=$request->neo_policies;
			$upd['neo_hseq_procedure']=$request->neo_hseq_procedure;
			$upd['app_demonstration']=$request->app_demonstration;
			$upd['uniform_provided']=$request->uniform_provided;
			$upd['office_alarm_system']=$request->office_alarm_system;
			$upd['vehicle_handover']=$request->vehicle_handover;
			$upd['employee_email']=$request->employee_email;
			$upd['inductor_sign']=$inductor_sign ?? $induction->inductor_sign;
			$upd['employee_sign']=$employee_sign ?? $induction->employee_sign;
			$update = $induction->update($upd);
            if($update){
            	$getUserForm=UserForms::where('form_id',$id)->where('form_Type','company_induction')->first()->id;
            	$usrUpdate=UserForms::find($getUserForm);
            	$usrFrm['user_id']=User::where('name',$request->employee_name)->first()->id;
	        	$usrUpdate->update($usrFrm);
                return redirect()->route('hr.company.induction.list')
                            ->with('success','Induction Update successfully');
            }
		}else{
            abort(404, "Induction not found");
        }
	}

	#@==== View Induction ====@#
	public function viewInduction($id){
		$induction=CompanyInduction::find($id);
		$induction->induction_conducted_by=User::where('id',$induction->induction_conducted_by)->first()->name;
		return view('hr.new_form.companyInduction.view',compact('induction'));
	}

	#@==== Delete Inuction Function ====@#
	public function deleteInduction(Request $request,$id){
		$induction = CompanyInduction::find($id);
		if($induction){
		    $induction->delete();
		    return redirect()->route('hr.company.induction.list')
		    ->with('success','Induction Deleted successfully');
		}
		else{
			abort(404, "Induction not found");
		}
	}


	#@==== Document And forms ====@#
	public function documentAndForms(){
		// Replace with the user_id you want to match

		$userForms = UserForms::get();

		// Retrieve records from user_documents table
		$userDocuments = UserDocuments::get();

		// Combine the collections
		$combinedRecords = $userForms->merge($userDocuments);

		// Iterate over the combined records
		foreach ($combinedRecords as $record) {		    
		    $tableName = $record->getTable();
		    if($tableName=='user_documents'){
		    	$record->title=$record->title;
		    	$record->type="DOCUMENT";
		    	$record->employee_name=User::where('id',$record->user_id)->first()->name;
		    	$record->date=$record->created_at;
		    	$record->attachment=asset('storage/user_document/' . $record->document);
		    }else{
		    	if($record->form_Type== 'contract_adjustment'){
		    		$record->title="CONTRACT ADJUSTMENT";
		    		$record->attachment=route('hr.contract.view',[$record->form_id]);
		    	}elseif($record->form_Type== 'company_induction'){
		    		$record->title="COMPANY INDUCTION";
		    		$record->attachment=route('hr.induction.view',[$record->form_id]);
		    	}elseif($record->form_Type== 'disciplinary_action'){
		    		$record->title="DISCIPLINARY ACTION";
		    		$record->attachment=route('hr.notice.view',[$record->form_id]);
		    	}else{

		    	}
		    	$record->type="FORM";
		    	$record->employee_name=User::where('id',$record->user_id)->first()->name;
		    	$record->date=$record->created_at;

		    }
		   	$record->tableName= $tableName;
		}

		return view('hr.new_form.documentForms.index',compact('combinedRecords'));
	}


	#@==== Download Documents and forms ====@#
	public function DownloadDocument(){
		$userForms = UserForms::get();

		// Retrieve records from user_documents table
		$userDocuments = UserDocuments::get();

		// Combine the collections
		$combinedRecords = $userForms->merge($userDocuments);

		// Iterate over the combined records
		foreach ($combinedRecords as $record) {		    
		    $tableName = $record->getTable();
		    if($tableName=='user_documents'){
		    	$record->title=$record->title;
		    	$record->type="DOCUMENT";
		    	$record->employee_name=User::where('id',$record->user_id)->first()->name;
		    	$record->date=$record->created_at;
		    	$record->attachment=asset('storage/user_document/' . $record->document);
		    }else{
		    	if($record->form_Type== 'contract_adjustment'){
		    		$record->title="CONTRACT ADJUSTMENT";
		    		$record->attachment=route('hr.contract.view',[$record->form_id]);
		    	}elseif($record->form_Type== 'company_induction'){
		    		$record->title="COMPANY INDUCTION";
		    		$record->attachment=route('hr.induction.view',[$record->form_id]);
		    	}elseif($record->form_Type== 'disciplinary_action'){
		    		$record->title="DISCIPLINARY ACTION";
		    		$record->attachment=route('hr.notice.view',[$record->form_id]);
		    	}else{

		    	}
		    	$record->type="FORM";
		    	$record->employee_name=User::where('id',$record->user_id)->first()->name;
		    	$record->date=$record->created_at;

		    }
		   	$record->tableName= $tableName;
		}
		
        if (!$combinedRecords) {
            abort(401, "Asset not found");
        }
        $fileName   = time().'_document' . '.xlsx';
        return Excel::download(new DocumentExport($combinedRecords), $fileName);
	}
}
