<?php
namespace App\Http\Controllers\Hr;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\{User,OfficeAssetTypes,OfficeAssets,OfficeAssetHistory};
use App\Http\Traits\{OfficeAssetTrait};
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use DataTables;
use App\Exports\OfficeAssetsExport;
use Carbon\Carbon;
class OfficeRegisterAssetController extends Controller
{

    use OfficeAssetTrait;

	#@==== Show Office register Assets listing ====@#
	public function index(Request $request){
        $query  = OfficeAssets::with('officeAssetType')->orderBy('id','DESC');
        $assetsTypes=OfficeAssetTypes::get();

        if($request->asset_type){ 
            if ($request->has('asset_type')) {
                $asset_type = $request->input('asset_type');
                $query->where('asset_type', $asset_type);
            }
        }

        if($request->asset_id){  
            if ($request->has('asset_id')) {
                $asset_id = $request->input('asset_id');
                $query->where('asset_id', 'like', '%' . $asset_id . '%');
            }
        }

        if($request->status){ 
            if ($request->has('status')) {
                $status = $request->input('status');
                // Add where clause to filter leaves by leave type
                $query->where('status', $status);
            }
        }

        if($request->recieve_date){ 
            if ($request->has('recieve_date')) {
                $recieve_date = $request->input('recieve_date');
                $formattedRecieveDate = Carbon::parse($recieve_date)->format('d-m-Y');
                // Add where clause to filter leaves by leave type
                $query->where('date_to_employee', $formattedRecieveDate);
            }
        }

        if($request->return_date){ 
            if ($request->has('return_date')) {
                $return_date = $request->input('return_date');
                $formattedReturnedDate = Carbon::parse($return_date)->format('d-m-Y');
                // Add where clause to filter leaves by leave type
                $query->where('returned_date', $formattedReturnedDate);               
            }
        }

        $office_assets = $query->paginate(10);

		return view('hr.assetRegister.index',compact('office_assets','assetsTypes'));
	}


	#@==== Add new office Asset ====@#
	public function addAsset(){
		$assetsTypes=OfficeAssetTypes::get();
		return view('hr.assetRegister.create',compact('assetsTypes'));
	}


	#@==== Store Office asset ====@#
	public function storeAsset(Request $request){
		if($request->hasFile('attachment')) {
            $fileName                    = time().'_'.$request->attachment->getClientOriginalName();
            $path                        = $request->file('attachment')->store('public/attachment');
            $attachment                 = basename($path);
        }

        $ins['asset_type']=$request->asset_type;
		$ins['asset_id']=$request->asset_id;
		$ins['status']=$request->status;
		$ins['employee_name']=$request->employee_name;
		$ins['date_to_employee']=$request->date_to_employee;
		$ins['rate']=$request->rate;
		$ins['notes']=$request->notes;		
		$ins['attachment']=$attachment ?? '';
		$assets=OfficeAssets::create($ins);
		if($assets){
            $insHis['office_asset_id']=$assets->id;
            $insHis['date']=today();
            $insHis['status']=$request->status;
            $insHis['assigned_to']=$request->employee_name;
            OfficeAssetHistory::create($insHis);
            return redirect()->route('hr.office.asset.register.list')
                        ->with('success','Asset Added successfully');
        }
	}


    #@==== Edit Asset Function ====@#
    public function editOfficeAsset($id){
       
        $asset=OfficeAssets::find($id);
        $assetsTypes=OfficeAssetTypes::get();
        $asset_history=OfficeAssetHistory::where('office_asset_id',$id)->get();      
        return view('hr.assetRegister.edit',compact('asset','assetsTypes','asset_history'));
       
    }


    #@==== update assest function ====@#
    public function updateOfficeAsset(Request $request,$id){
        $asset = OfficeAssets::find($id);
        if($asset){
            if($request->hasFile('attachment')) {
                $file = 'attachment/'.$asset->attachment;
                Storage::disk('public')->delete($file);
                $fileName                    = time().'_'.$request->attachment->getClientOriginalName();
                $path                        = $request->file('attachment')->store('public/attachment');
                $attachment                 = basename($path);
            }
            $upd['asset_type']=$request->asset_type;
            $upd['asset_id']=$request->asset_id;
            $upd['status']=$request->status;
            $upd['employee_name']=$request->employee_name;
            $upd['returned_date']=$request->returned_date;
            $upd['effective_date']=$request->effective_date;
            $upd['rate']=$request->rate;        
            $upd['attachment']=$attachment ?? $asset->attachment;
            $upd['notes']=$request->notes;
            $client = $asset->update($upd);
            if($client){
                $insHis['office_asset_id']=$id;
                $insHis['date']=today();
                $insHis['status']=$request->status;
                $insHis['assigned_to']=$request->employee_name;
                OfficeAssetHistory::create($insHis);

                return redirect()->route('hr.office.asset.register.list')
                            ->with('success','Contract Update successfully');
            }
        }else{
            abort(404, "Client not found");
        }  

    }


    #@==== Download Office assets ====@#
    public function DownloadOfficeAssets(){
        $office_assets = OfficeAssets::with('officeAssetType')->get();       
         if (!$office_assets) {
            abort(401, "Asset not found");
        }
        $fileName   = time().'_office_assets' . '.xlsx';
        return Excel::download(new OfficeAssetsExport($office_assets), $fileName);
    }

	
	
            
}