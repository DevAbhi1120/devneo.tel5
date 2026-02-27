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
use DataTables;
class OfficeAssignmentAssetController extends Controller
{

    use OfficeAssetTrait;

	#@==== Show Office register Assets listing ====@#
	public function index(){
        $office_assets = OfficeAssets::with('officeAssetType')->get();
		return view('hr.assetAssignment.index',compact('office_assets'));
	}


	#@==== Add new office Asset ====@#
	public function addNewAssignment(){
		$assetsTypes=OfficeAssetTypes::get();
		return view('hr.assetAssignment.create',compact('assetsTypes'));
	}


	#@==== Store Office asset ====@#
	public function storeAssetAssignment(Request $request){
		$assetType=$request->asset_type;
        $assetId=$request->asset_id;

        $where=array(
            'asset_type'=>$assetType,
            'asset_id'=>$assetId,
            );
        $checkAsset=OfficeAssets::where($where)->first();
        if($checkAsset){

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
        return view('hr.assetAssignment.edit',compact('asset','assetsTypes','asset_history'));
       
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


    #@==== Check Asset Assign ====@#
    public function checkAssetAssign(Request $request){
        $where=array(
            'asset_type'=>$request->input('asset_type'),
            'asset_id'=>$request->input('asset_id'),
            );
        $checkAsset=OfficeAssets::where($where)->first();
        if($checkAsset){
            if($checkAsset->status=='assigned'){
                $status='assigned';
            }else{
                $status='unassigned';
            }            
        }else{
            $status='unassigned';
        }
        return response()->json(['status' => $status,'data'=>$checkAsset]);
    }
	
	
            
}