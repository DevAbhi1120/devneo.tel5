<?php
namespace App\Http\Controllers\Hr;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\{User,OfficeAssetTypes,OfficeAssets,OfficeAssetHistory,UserTrainingRegister};
use App\Http\Traits\{TrainingRegisterTrait};
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use DataTables;
use App\Exports\TrainingExport;
class TrainingDocumentController extends Controller
{

	#@==== Show Office register Assets listing ====@#
	public function index(Request $request){	  
		$query=UserTrainingRegister::orderBy('id','DESC'); 
		if($request->employee_name){  
			if ($request->has('employee_name')) {
                $employee_name = $request->input('employee_name');
                $query->where('employee_name', 'like', '%' . $employee_name . '%');
            }
		}
		if($request->category){  
			if ($request->has('category')) {
                $category = $request->input('category');
                $query->where('category',$category);
            }
		} 	
		$allCertificates = $query->paginate(10);  
		return view('hr.trainingRegister.index',compact('allCertificates'));
	}


	#@==== Create new Tarining ====@#
	public function create(){
		return view('hr.trainingRegister.create');
	}

	#@==== Store Training Registers ====@#
	public function storeTrainingRegister(Request $request){
		if($request->hasFile('training_file')) {
            $fileName                    = time().'_'.$request->training_file->getClientOriginalName();
            $path                        = $request->file('training_file')->store('public/training_file');
            $training_file                 = basename($path);
        }

        $ins['employee_name']=$request->employee_name;
		$ins['category']=$request->category;
		$ins['expiry_date']=$request->expiry_date;
		$ins['training_file']=$training_file ?? '';
		$client = UserTrainingRegister::create($ins);
        if($client){        	
            return redirect()->route('hr.training.document.registers')
                        ->with('success','Contract Added successfully');
        }
	}


	#@==== Edit Training ====@#
	public function editTrainingRegister($id){
		$id=decrypt($id);
		$training=UserTrainingRegister::find($id);
		return view('hr.trainingRegister.edit',compact('training'));
	}


	#@==== Update Training certificates ==== @#
	public function updateTrainingRegister(Request $request,$id){
		$training = UserTrainingRegister::find($id);
		if($training){
			if($request->hasFile('training_file')) {
                $file = 'training_file/'.$contract->training_file;
                Storage::disk('public')->delete($file);
                $fileName                    = time().'_'.$request->training_file->getClientOriginalName();
                $path                        = $request->file('training_file')->store('public/training_file');
                $training_file                 = basename($path);
            }	

            $upd['employee_name']=$request->employee_name;
			$upd['category']=$request->category;
			$upd['expiry_date']=$request->expiry_date;
			$upd['training_file']=$training_file ?? $training->training_file;
			$client = $training->update($upd);
			if($client){
				return redirect()->route('hr.training.document.registers')
                            ->with('success','Training Update successfully');
			}
		}else{
            abort(404, "Client not found");
        }
	}


	#@==== Delete Training Register ====@#
	public function deleteTrainingRegister(Request $request){
		$id=$request->id;
		$trainingRegister = UserTrainingRegister::find($id);
	    if (!$trainingRegister) {
	        return response()->json(['error' => 'Training register not found.'], 404);
	    }
	    $trainingRegister->delete();
    	return response()->json(['message' => 'Training register deleted successfully.']);
    }


    #@==== Download Training Document ====@#
    public function DownloadTrainingDocument(){
    	$allCertificates=UserTrainingRegister::get();   	
    	// echo "<pre>";
    	// print_r($allCertificates);die;

    	$fileName   = time().'_training' . '.xlsx';
        return Excel::download(new TrainingExport($allCertificates), $fileName);
    }
}