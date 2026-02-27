<?php

namespace App\Http\Traits;
use App\Models\AssetTypes;
use Illuminate\Support\Str;
trait AssetConfigurationTrait {
   public function getAssetTypeDatatable($request){
      	$columns = array( 
			0 =>'id', 
			1 =>'name', 
			2 =>'asset', 
			3 =>'action',
		);
		$totalData           =     AssetTypes::count();
		$totalFiltered       =     $totalData; 
		$limit               =     $request->input('length');
		$start               =     $request->input('start');
		$order               =     $columns[$request->input('order.0.column')];
		$dir                 =     $request->input('order.0.dir');
		$assetTypes          =     new AssetTypes();                    
		if(!empty($request->input('columns.1.search.value'))){  
			$search             =   $request->input('columns.1.search.value');
			$assetTypes         =   $assetTypes->where('name', 'LIKE', '%'.$search.'%');
		}
		$totalFiltered          = $assetTypes->count();
		$assetTypes             = $assetTypes ->offset($start)
		->limit($limit)
		->orderBy($order,$dir)
		->get();
		$data = array();
		if(!empty($assetTypes))
		{
			$i =0;
			foreach ($assetTypes as $row)
			{
				$i++;
				$edit                         =   route('admin.asset.type.configuration.edit',$row->id);
				$update_route                 =   route('admin.asset.type.configuration.update',$row->id);
				$delete                       =   route('admin.asset.type.configuration.delete',$row->id);
				$editbtn                      =   "<a href='javascript:void(0)' data-action='{$edit}' data-route='{$update_route}' class='edit_asset_type' data-toggle='tooltip' data-placement='top' title='Edit Type'> <i class='fa fa-pencil'></i></a>";
				$delbtn                       =   "<a href='javascript:void(0)' data-action='{$delete}' class='delete-asset-type' data-toggle='tooltip' data-placement='top' title='Delete Type'> <i class='fa fa-trash'></i></a>";
				$action                       =   $editbtn;
				if($row->asset_count == 0){
					$action                    =   $editbtn.''.$delbtn;
				}
				$token                        =   csrf_field();
				$nestedData['id']             =   $i;
				$nestedData['name']           =   $row->name;
				$nestedData['type']           =   $row->asset_count;
				$nestedData['action']         =   $action;
				$data[]                       =   $nestedData;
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

	public function SaveAssetType($request,$id){
		if($request->has('type') && $request->type == 'insert_type'){
			$rules =    [
				'name' => 'required',
			];
			$validatedData  = $request->validate($rules);
			$data           = ['name'=>Str::title($request->name)];
			if(AssetTypes::create($data)){
				$message  = 'Asset type added successfully';
				$response = ['success'=>true,'message'=>$message];
			}
		} else if($request->has('type') && $request->type == 'update_type'){

			$rules =    [

				'name' => 'required|unique:asset_types,name,'. $id,

			];
			$validatedData  = $request->validate($rules);
			$asset_type = AssetTypes::find($id);
			if( $asset_type){
				$data           = ['name'=>Str::title($request->name)];
				$asset_type->update($data);
				$message  = 'Asset type updated successfully';
				$response = ['success'=>true,'message'=>$message];
			} else {
				$response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
			}
		}
		return $response;
	}

    public function EditAssetType($request,$id){
		$asset_type = AssetTypes::find($id);
		if( $asset_type ){
			$message  = 'Asset type find successfully';
			$response = ['success'=>true,'message'=>$message,'value'=>$asset_type];
		} else {
			$response = ['success'=>false,'message'=>'Oops something went wrong please try again','value'=>''];
		}
		return $response;
    }

	public function DeleteAssetType($request,$id){
		$asset_type = AssetTypes::find($id);
		if( $asset_type){
			if($asset_type->asset_count == 0){
				$asset_type->delete();
				$message  = 'Asset type deleted successfully';
				$response = ['success'=>true,'message'=>$message];
			} else {
				$response = ['success'=>false,'message'=>'This Asset type already used in supplier.'];
			}
		} else {
			$response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
		}
		return $response;
	}
}