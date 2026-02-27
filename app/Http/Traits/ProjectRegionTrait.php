<?php

namespace App\Http\Traits;
use App\Models\ProjectRegions;
use Illuminate\Support\Str;

trait ProjectRegionTrait {
   public function getProjectRegionListDatatable($request){
      $columns        =    array( 
         0 =>'id', 
         1 =>'name', 
         2 =>'action',
      );
      $totalData      = ProjectRegions::count();
      $totalFiltered  = $totalData; 
      $limit          = $request->input('length');
      $start          = $request->input('start');
      $order          = $columns[$request->input('order.0.column')];
      $dir            = $request->input('order.0.dir');
      $ProjectRegionList  = new ProjectRegions();                    
      if(!empty($request->input('columns.1.search.value'))){  
         $search        =   $request->input('columns.1.search.value');
         $ProjectRegionList =   $ProjectRegionList->where('name', 'LIKE', '%'.$search.'%');
      }
      $totalFiltered          = $ProjectRegionList->count();
      $ProjectRegionList          = $ProjectRegionList ->offset($start)
      ->limit($limit)
      ->get();
      $data = array();
      if(!empty($ProjectRegionList))
      {
         $i =0;
         foreach ($ProjectRegionList as $row)
         {
            $i++;
            $edit_route                   =   route('admin.project.configuration.project.region.edit',[$row->id]);
            $update_route                 =   route('admin.project.configuration.project.region.update',[$row->id]);
            $delete_route                 =   route('admin.project.configuration.project.region.delete',[$row->id]);
            $editbtn                      =   "<a href='javascript:void(0)' data-action='{$edit_route}' data-route='{$update_route}' class='edit-project-region' data-form='edit-project-region' data-modal='edit-project-region-modal' data-toggle='tooltip' data-placement='top' title='Edit Project Region'> <i class='fa fa-pencil'></i></a>";
             $delbtn                       =   "<a href='javascript:void(0)' data-action='{$delete_route}' class='delete-project-region' data-toggle='tooltip' data-placement='top' title='Delete Project Region'> <i class='fa fa-trash'></i></a>";
            $action                       =   $editbtn.$delbtn;
            $token                        =   csrf_field();
            $nestedData['id']             =   $i;
            $nestedData['name']           =   $row->name;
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

   public function EditProjectRegion($request,$id){
      $project_region = ProjectRegions::find($id);
      if( $project_region ){
         $message  = 'Project Region find successfully';
         $response = ['success'=>true,'message'=>$message,'project_region'=>$project_region];
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again','project_region'=>''];
      }
      return $response;
   }

   public function SaveProjectRegion($request,$id){
      if($request->has('type') && $request->type == 'insert'){
         $rules          =     ['name' => 'required',];
         $messages       =     ["name" => "Please enter project name",];
         $validatedData  =     $request->validate($rules, $messages);
         $data           =     ['name'=>Str::title($request->name)];
         if(ProjectRegions::create($data)){
            $message  = 'Project Region  added successfully';
            $response = ['success'=>true,'message'=>$message];
         }
      } else if($request->has('type') && $request->type == 'edit'){
         $rules          = ['name' => 'required'];
         $messages       = ["name" => "Please enter Project name"];
         $validatedData  = $request->validate($rules, $messages);
         $projectRegion      = ProjectRegions::find($id);
         if( $projectRegion){
            $data           = ['name'=>Str::title($request->name)];
            $projectRegion->update($data);
            $message  = 'Project Region updated successfully';
            $response = ['success'=>true,'message'=>$message];
         } else{
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
         }
      }
      return $response;
   }

   public function DeleteProjectRegion($request,$id){
      $projectRegion = ProjectRegions::find($id);
      if( $projectRegion ){
         $projectRegion->delete();
         $message  = 'Project Region deleted successfully';
         $response = ['success'=>true,'message'=>$message];
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
      }
      return $response;
   }
}