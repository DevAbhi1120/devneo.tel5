<?php

namespace App\Http\Traits;
use App\Models\Units;
use Illuminate\Support\Str;

trait UnitConfigurationTrait {
   public function getUnitListDatatable($request){
      $columns        =    array( 
         0 => 'id', 
         1 => 'name', 
         2 => 'unit_type',
         3 => 'action',
      );
      $totalData      = Units::count();
      $totalFiltered  = $totalData; 
      $limit          = $request->input('length');
      $start          = $request->input('start');
      $order          = $columns[$request->input('order.0.column')];
      $dir            = $request->input('order.0.dir');
      $UnitList       = new Units();                    
      if(!empty($request->input('columns.1.search.value'))){  
         $search      = $request->input('columns.1.search.value');
         $UnitList    = $UnitList->where('name', 'LIKE', '%'.$search.'%');
      }
      if(!empty($request->input('columns.2.search.value'))){  
         $unit_type      = $request->input('columns.2.search.value');
         $UnitList       = $UnitList->where('type',$unit_type) ;
      }
      $totalFiltered  = $UnitList->count();
      $UnitList       = $UnitList ->offset($start)
      ->limit($limit)
      ->get();
      $data = array();
      if(!empty($UnitList)){
         $i =0;
         foreach ($UnitList as $row){
            $i++;
            $edit_route                   =   route('admin.unit.configuration.edit',[$row->id]);
            $update_route                 =   route('admin.unit.configuration.update',[$row->id]);
            $delete_route                 =   route('admin.unit.configuration.delete',[$row->id]);
            $delbtn                       =   "<a href='javascript:void(0)' data-action='{$delete_route}' class='delete-unit' data-toggle='tooltip' data-placement='top' title='Delete Unit'> <i class='fa fa-trash'></i></a>";
            $editbtn                      =   "<a href='javascript:void(0)' data-action='{$edit_route}' data-route='{$update_route}' class='edit_unit' data-form='edit-unit-form' data-modal='edit-unit-modal' data-toggle='tooltip' data-placement='top' title='Edit Unit'> <i class='fa fa-pencil'></i></a>";
            $action                       =   $editbtn.$delbtn;
            $token                        =   csrf_field();
            $nestedData['id']             =   $i;
            $nestedData['name']           =   $row->name;
            $nestedData['unit_type']      =   ($row->type == 1 ) ? 'Material' : 'Plant';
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

   public function EditUnit($request,$id){
      $unit = Units::find($id);
      if( $unit ){
         $message  = 'Unit find successfully';
         $response = ['success'=>true,'message'=>$message,'unit'=>$unit];
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again','unit'=>''];
      }
      return $response;
   }

   public function SaveUnit($request,$id){
      if($request->has('type') && $request->type == 'insert'){
         $rules          =     ['name' => 'required',];
         $messages       =     ["name" => "Please enter unit name",];
         $validatedData  =     $request->validate($rules, $messages);
         $data           =     ['name'=>Str::title($request->name),'type'=>$request->unit_type];
         if(Units::create($data)){
            $message  = 'Unit  added successfully';
            $response = ['success'=>true,'message'=>$message];
         }
      } else if($request->has('type') && $request->type == 'edit'){
         $rules          = ['name' => 'required'];
         $messages       = ["name" => "Please enter unit name"];
         $validatedData  = $request->validate($rules, $messages);
         $unit           = Units::find($id);
         if( $unit){
            $data        = ['name'=>Str::title($request->name),'type'=>$request->unit_type];
            $unit->update($data);
            $message  = 'Unit updated successfully';
            $response = ['success'=>true,'message'=>$message];
         } else {
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
         }
      }
      return $response;
   }

   public function DeleteUnit($request,$id){
      $unit = Units::find($id);
      if( $unit ){
         $unit->delete();
         $message  = 'Unit deleted successfully';
         $response = ['success'=>true,'message'=>$message];
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
      }
      return $response;
   }
}