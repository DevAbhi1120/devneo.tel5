<?php

namespace App\Http\Traits;

use App\Models\{SubcontractorNameList,SubcontractorTypeWork};
use Illuminate\Support\Str;

trait SubcontractorConfigurationTrait {
   public function getSubcontractorNameListDatatable($request){
      $columns        =    array( 
         0 => 'id', 
         1 => 'name', 
         2 => 'representative_name',
         3 => 'action',
      );
      $totalData      = SubcontractorNameList::count();
      $totalFiltered  = $totalData; 
      $limit          = $request->input('length');
      $start          = $request->input('start');
      $order          = $columns[$request->input('order.0.column')];
      $dir            = $request->input('order.0.dir');
      $SubcontractorNameList       = new SubcontractorNameList();                    
      if(!empty($request->input('columns.1.search.value'))){  
         $search      = $request->input('columns.1.search.value');
         $SubcontractorNameList    = $SubcontractorNameList->where('name', 'LIKE', '%'.$search.'%');
      }
      if(!empty($request->input('columns.2.search.value'))){  
         $search      = $request->input('columns.2.search.value');
         $SubcontractorNameList    = $SubcontractorNameList->where('rep_name', 'LIKE', '%'.$search.'%');
      }
      $totalFiltered  = $SubcontractorNameList->count();
      $SubcontractorNameList       = $SubcontractorNameList ->offset($start)
      ->limit($limit)
      ->get();
      $data = array();
      if(!empty($SubcontractorNameList))
      {
         $i =0;
         foreach ($SubcontractorNameList as $row)
         {
            $i++;
            $edit_route                           =   route('admin.subcontractor.name.configuration.edit',[$row->id]);
            $update_route                         =   route('admin.subcontractor.name.configuration.update',[$row->id]);
            $delete_route                       =   route('admin.subcontractor.name.configuration.delete',[$row->id]);
            $delbtn                            =   "<a href='javascript:void(0)' data-action='{$delete_route}' class='delete-subcontractor-list' data-toggle='tooltip' data-placement='top' title='Delete Subcontractor Name List'> <i class='fa fa-trash'></i></a>";
            $editbtn                              =   "<a href='javascript:void(0)' data-action='{$edit_route}' data-route='{$update_route}' class='edit_subcontractor' data-form='edit-subcontractor-form' data-modal='edit-subcontractor-modal' data-toggle='tooltip' data-placement='top' title='Edit Subcontractor'> <i class='fa fa-pencil'></i></a>";
            $action                               =   $editbtn.$delbtn;
            $token                                =   csrf_field();
            $nestedData['id']                     =   $i;
            $nestedData['name']                   =   $row->name;
            $nestedData['representative_name']    =   $row->rep_name;
            $nestedData['action']                 =   $action;
            $data[]                               =   $nestedData;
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

   public function EditSubcontractorNameList($request,$id){
      $subcontractor_name_list = SubcontractorNameList::find($id);
      if( $subcontractor_name_list ){
         $message  = 'Subcontractor find successfully';
         $response = ['success'=>true,'message'=>$message,'subcontractor_name_list'=>$subcontractor_name_list];
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again','subcontractor_name_list'=>''];
      }
      return $response;
   }

   public function SaveSubcontractorNameList($request,$id){
      if($request->has('type') && $request->type == 'insert'){
         $rules          =     ['name' => 'required',];
         $messages       =     ["name" => "Please enter subcontractor name",];
         $validatedData  =     $request->validate($rules, $messages);
         $data           =     ['name'=>Str::title($request->name),'rep_name'=>$request->representative_name];
         if(SubcontractorNameList::create($data)){
            $message  = 'Subcontractor  added successfully';
            $response = ['success'=>true,'message'=>$message];
         }
      } else if($request->has('type') && $request->type == 'edit'){
         $rules          = ['name' => 'required'];
         $messages       = ["name" => "Please enter subcontractor name"];
         $validatedData  = $request->validate($rules, $messages);
         $subcontractor_name_list           = SubcontractorNameList::find($id);
         if( $subcontractor_name_list){
            $data        = ['name'=>Str::title($request->name),'rep_name'=>$request->representative_name];
            $subcontractor_name_list->update($data);
            $message  = 'subcontractor updated successfully';
            $response = ['success'=>true,'message'=>$message];
         } else {
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
         }
      }
      return $response;
   }

   public function getSubContractorWorkListDatatable($request){
      $columns        =    array( 
         0 => 'id', 
         1 => 'name', 
         2 => 'action',
      );
      $totalData      = SubcontractorTypeWork::count();
      $totalFiltered  = $totalData; 
      $limit          = $request->input('length');
      $start          = $request->input('start');
      $order          = $columns[$request->input('order.0.column')];
      $dir            = $request->input('order.0.dir');
      $SubcontractorTypeWork       = new SubcontractorTypeWork();                    
      if(!empty($request->input('columns.1.search.value'))){  
         $search      = $request->input('columns.1.search.value');
         $SubcontractorTypeWork    = $SubcontractorTypeWork->where('name', 'LIKE', '%'.$search.'%');
      }
      $totalFiltered  = $SubcontractorTypeWork->count();
      $SubcontractorTypeWork       = $SubcontractorTypeWork ->offset($start)
      ->limit($limit)
      ->get();
      $data = array();
      if(!empty($SubcontractorTypeWork)){
         $i =0;
         foreach ($SubcontractorTypeWork as $row){
            $i++;
            $edit_route                           =   route('admin.subcontractor.work.configuration.edit',[$row->id]);
            $update_route                         =   route('admin.subcontractor.work.configuration.update',[$row->id]);
            $delete_route                       =   route('admin.subcontractor.work.configuration.delete',[$row->id]);
            $delbtn                            =   "<a href='javascript:void(0)' data-action='{$delete_route}' class='delete-subcontractor-type' data-toggle='tooltip' data-placement='top' title='Delete Subcontractor Work Type'> <i class='fa fa-trash'></i></a>";
            $editbtn                              =   "<a href='javascript:void(0)' data-action='{$edit_route}' data-route='{$update_route}' class='edit_subcontractor_work' data-form='edit-subcontractor-work-form' data-modal='edit-subcontractor-work-modal' data-toggle='tooltip' data-placement='top' title='Edit Subcontractor Work'> <i class='fa fa-pencil'></i></a>";
            $action                               =   $editbtn.$delbtn;
            $token                                =   csrf_field();
            $nestedData['id']                     =   $i;
            $nestedData['name']                   =   $row->name;
            $nestedData['action']                 =   $action;
            $data[]                               =   $nestedData;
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

   public function EditSubcontractorWorkList($request,$id){
      $subcontractor_type_of_work = SubcontractorTypeWork::find($id);
      if( $subcontractor_type_of_work ){
         $message  = 'Subcontractor find successfully';
         $response = ['success'=>true,'message'=>$message,'subcontractor_type_of_work'=>$subcontractor_type_of_work];
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again','subcontractor_type_of_work'=>''];
      }
      return $response;
   }
   
   public function SaveSubcontractorWorkList($request,$id){
      if($request->has('type') && $request->type == 'insert'){
         $rules          =     ['name' => 'required',];
         $messages       =     ["name" => "Please enter subcontractor name",];
         $validatedData  =     $request->validate($rules, $messages);
         $data           =     ['name'=>Str::title($request->name)];
         if(SubcontractorTypeWork::create($data)){
            $message  = 'Subcontractor work type added successfully';
            $response = ['success'=>true,'message'=>$message];
         }
      } else if($request->has('type') && $request->type == 'edit'){
         $rules          = ['name' => 'required'];
         $messages       = ["name" => "Please enter subcontractor name"];
         $validatedData  = $request->validate($rules, $messages);
         $subcontractor_type_of_work           = SubcontractorTypeWork::find($id);
         if( $subcontractor_type_of_work){
            $data        = ['name'=>Str::title($request->name)];
            $subcontractor_type_of_work->update($data);
            $message  = 'subcontractor work type  updated successfully';
            $response = ['success'=>true,'message'=>$message];
         } else {
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
         }
      }
      return $response;
   }

   public function DeleteSubcontractorWorkList($request,$id){
      $subcontractor_type_of_work = SubcontractorNameList::find($id);
      if( $subcontractor_type_of_work ){
         $subcontractor_type_of_work->delete();
         $message  = 'Subcontractor Work List deleted successfully';
         $response = ['success'=>true,'message'=>$message];
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
      }
      return $response;
   }
   public function DeleteSubcontractorWorkType($request,$id){
      $subcontractor_type_of_work = SubcontractorTypeWork::find($id);
      if( $subcontractor_type_of_work ){
         $subcontractor_type_of_work->delete();
         $message  = 'Subcontractor Work Type deleted successfully';
         $response = ['success'=>true,'message'=>$message];
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
      }
      return $response;
   }
}