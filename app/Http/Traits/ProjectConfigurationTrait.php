<?php

namespace App\Http\Traits;
use App\Models\{ProjectCodeCategories,PlantTypes,PlantCapacities};
use Illuminate\Support\Str;

trait ProjectConfigurationTrait {
   public function getCodeCategoryDatatable($request){
      $columns        =   array( 
         0 =>'id', 
         1 =>'name', 
         2 =>'code', 
         3 =>'assign_margin', 
         4 =>'action',
      );
      $totalData      = ProjectCodeCategories::count();
      $totalFiltered  = $totalData; 
      $limit          = $request->input('length');
      $start          = $request->input('start');
      $order          = $columns[$request->input('order.0.column')];
      $dir            = $request->input('order.0.dir');
      $usertitles     =  new ProjectCodeCategories();                    
      if(!empty($request->input('columns.1.search.value'))){  
         $search     =   $request->input('columns.1.search.value');
         $usertitles =   $usertitles->where('name', 'LIKE', '%'.$search.'%');
      }
      if(!empty($request->input('columns.2.search.value'))){  
         $search     =   $request->input('columns.2.search.value');
         $usertitles =   $usertitles->where('code_name', 'LIKE', '%'.$search.'%');
      }
      if(!empty($request->input('columns.3.search.value'))){  
         $search     =   $request->input('columns.3.search.value');
         $usertitles =   $usertitles->where('assign_margin', 'LIKE', '%'.$search.'%');
      }
      $totalFiltered          = $usertitles->count();
      $usertitles             = $usertitles ->offset($start)
      ->limit($limit)
      ->orderBy($order,$dir)
      ->get();
      $data = array();
      if(!empty($usertitles))
      {
         $i =0;
         foreach ($usertitles as $row)
         {
            $i++;
            $edit                         =   route('admin.project.configuration.code.category.edit',$row->id);
            $update_route                 =   route('admin.project.configuration.code.category.update',$row->id);
            $delete                       =   route('admin.project.configuration.code.category.delete',$row->id);
            $editbtn                      =   "<a href='javascript:void(0)' data-action='{$edit}' data-route='{$update_route}' class='edit_code_category' data-form='edit-code-category' data-modal='edit-user-title-modal' data-toggle='tooltip' data-placement='top' title='Edit Category'> <i class='fa fa-pencil'></i></a>";
            $delbtn                       =   "<a href='javascript:void(0)' data-action='{$delete}' class='delete-code-category' data-toggle='tooltip' data-placement='top' title='Delete Category'> <i class='fa fa-trash'></i></a>";
            $action                       =   $editbtn.''.$delbtn;
            $token                        =   csrf_field();
            $nestedData['id']             =   $i;
            $nestedData['name']           =   $row->name;
            $nestedData['code']           =   $row->code_name;
            $nestedData['assign_margin']  =   $row->assign_margin ?? '';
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

   public function SaveCodeCategory($request,$id){
      if($request->has('type') && $request->type == 'insert_category'){
         $rules =    [
            'category_name' => 'required',
            'code_name' => 'required',
         ];
         $messages = [
            "category_name" => "Please enter category name",
            "code_name" => "Please enter code name",
         ];
         $validatedData  = $request->validate($rules, $messages);
         $data           = ['name'=>Str::title($request->category_name),'code_name'=>$request->code_name,'assign_margin'=>$request->assign_margin ?? ''];
         if(ProjectCodeCategories::create($data)){
            $message  = 'Code category added successfully';
            $response = ['success'=>true,'message'=>$message];
         }
      } else if($request->has('type') && $request->type == 'update_category'){
         $rules =    [
            'category_name' => 'required|unique:project_code_categories,name,'. $id,
            'code_name' => 'required|unique:project_code_categories,code_name,'. $id
         ];
         $messages = [
            "category_name" => "Please enter category name",
            "code_name" => "Please enter code name",
         ];
         $validatedData  = $request->validate($rules, $messages);
         $category = ProjectCodeCategories::find($id);
         if( $category){
            $data           = ['name'=>Str::title($request->category_name),'code_name'=>$request->code_name,'assign_margin'=>$request->assign_margin ?? ''];
            $category->update($data);
            $message  = 'Code category updated successfully';
            $response = ['success'=>true,'message'=>$message];
         } else {
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
         }
      }
      return $response;
   }

   public function EditCodeCategory($request,$id){
      $category = ProjectCodeCategories::find($id);
      if( $category ){
         $message  = 'Code category find successfully';
         $response = ['success'=>true,'message'=>$message,'value'=>$category];
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again','value'=>''];
      }
      return $response;
   }

   public function DeleteCodeCategory($request,$id){
      $category = ProjectCodeCategories::find($id);
      if( $category ){
         $category->delete();
         $message  = 'Category deleted successfully';
         $response = ['success'=>true,'message'=>$message];
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
      }
      return $response;
   }

   public function getPlantTypeListDatatable($request){
      $columns        =    array( 
         0 =>'id', 
         1 =>'name', 
         2 =>'action',
      );
      $totalData      = PlantTypes::count();
      $totalFiltered  = $totalData; 
      $limit          = $request->input('length');
      $start          = $request->input('start');
      $order          = $columns[$request->input('order.0.column')];
      $dir            = $request->input('order.0.dir');
      $PlantTypeList  = new PlantTypes();                    
      if(!empty($request->input('columns.1.search.value'))){  
         $search        =   $request->input('columns.1.search.value');
         $PlantTypeList =   $PlantTypeList->where('name', 'LIKE', '%'.$search.'%');
      }
      if(!empty($request->input('columns.2.search.value'))){  
         $search        =   $request->input('columns.2.search.value');
         $PlantTypeList =   $PlantTypeList->where('code_name', 'LIKE', '%'.$search.'%');
      }
      if(!empty($request->input('columns.3.search.value'))){  
         $search        =   $request->input('columns.3.search.value');
         $PlantTypeList =   $PlantTypeList->where('assign_margin', 'LIKE', '%'.$search.'%');
      }
      $totalFiltered          = $PlantTypeList->count();
      $PlantTypeList          = $PlantTypeList ->offset($start)
      ->limit($limit)
      ->get();
      $data = array();
      if(!empty($PlantTypeList))
      {
         $i =0;
         foreach ($PlantTypeList as $row)
         {
            $i++;
            $edit_route                   =   route('admin.project.configuration.plant.type.edit',[$row->id]);
            $update_route                 =   route('admin.project.configuration.plant.type.update',[$row->id]);
            $delete_route                 =   route('admin.project.configuration.plant.type.delete',[$row->id]);
            $delbtn                       =   "<a href='javascript:void(0)' data-action='{$delete_route}' class='delete-plant-type' data-toggle='tooltip' data-placement='top' title='Delete Plant Type'> <i class='fa fa-trash'></i></a>";
            $editbtn                      =   "<a href='javascript:void(0)' data-action='{$edit_route}' data-route='{$update_route}' class='edit_plant_type' data-form='edit-plant-type' data-modal='edit-plant-type-modal' data-toggle='tooltip' data-placement='top' title='Edit Plant Type'> <i class='fa fa-pencil'></i></a>";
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

   public function EditPlantType($request,$id){
      $plant_type = PlantTypes::find($id);
      if( $plant_type ){
         $message  = 'Plant Type find successfully';
         $response = ['success'=>true,'message'=>$message,'plant_type'=>$plant_type];
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again','plant_type'=>''];
      }
      return $response;
   }

   public function SavePlantType($request,$id){
      if($request->has('type') && $request->type == 'insert'){
         $rules          =     ['name' => 'required',];
         $messages       =     ["name" => "Please enter plant name",];
         $validatedData  =     $request->validate($rules, $messages);
         $data           =     ['name'=>Str::title($request->name)];
         if(PlantTypes::create($data)){
            $message  = 'Plant Type added successfully';
            $response = ['success'=>true,'message'=>$message];
         }
      } else if($request->has('type') && $request->type == 'edit'){
         $rules          = ['name' => 'required'];
         $messages       = ["name" => "Please enter plant name"];
         $validatedData  = $request->validate($rules, $messages);
         $plantType      = PlantTypes::find($id);
         if( $plantType){
            $data           = ['name'=>Str::title($request->name)];
            $plantType->update($data);
            $message  = 'Plant Type updated successfully';
            $response = ['success'=>true,'message'=>$message];
         } else {
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
         }
      }
      return $response;
   }

   public function DeletePlantType($request,$id){
      $plantType = PlantTypes::find($id);
      if( $plantType ){
         $plantType->delete();
         $message  = 'Plant Type deleted successfully';
         $response = ['success'=>true,'message'=>$message];
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
      }
      return $response;
   }

   public function getPlantCapacityListDatatable($request){
      $columns             =    array( 
         0 =>'id', 
         1 =>'name', 
         2 =>'plant_type', 
         3 =>'action',
      );
      $totalData           = PlantCapacities::count();
      $totalFiltered       = $totalData; 
      $limit               = $request->input('length');
      $start               = $request->input('start');
      $order               = $columns[$request->input('order.0.column')];
      $dir                 = $request->input('order.0.dir');
      $PlantCapacityList   = PlantCapacities::with('type');                    
      if(!empty($request->input('columns.1.search.value'))){  
         $search            =   $request->input('columns.1.search.value');
         $PlantCapacityList =   $PlantCapacityList->where('name', 'LIKE', '%'.$search.'%');
      }
      if(!empty($request->input('columns.2.search.value'))){  
         $plant_type_id            =   $request->input('columns.2.search.value');
         $PlantCapacityList        =   $PlantCapacityList->whereHas('type', function ($query) use ($plant_type_id) {
            $query->where('id', $plant_type_id);
         });
      }
      $totalFiltered          = $PlantCapacityList->count();
      $PlantCapacityList      = $PlantCapacityList ->offset($start)
      ->limit($limit)
      ->orderBy('id','DESC')
      ->get();
      $data = array();
      if(!empty($PlantCapacityList))
      {
         $i =0;
         foreach ($PlantCapacityList as $row)
         {
            $i++;
            $edit_route                   =   route('admin.project.configuration.plant.capacity.edit',[$row->id]);
            $update_route                 =   route('admin.project.configuration.plant.capacity.update',[$row->id]);
            $delete_route                 =   route('admin.project.configuration.plant.capacity.delete',[$row->id]);
            $delbtn                       =   "<a href='javascript:void(0)' data-action='{$delete_route}' class='delete-plant-capacity' data-toggle='tooltip' data-placement='top' title='Delete Plant Capacity'> <i class='fa fa-trash'></i></a>";
            $editbtn                      =   "<a href='javascript:void(0)' data-action='{$edit_route}' data-route='{$update_route}' class='edit_plant_capacity' data-form='edit-plant-capacity-form' data-modal='edit-plant-capacity-modal' data-toggle='tooltip' data-placement='top' title='Edit Plant Capacity'> <i class='fa fa-pencil'></i></a>";
            $action                       =   $editbtn.$delbtn;
            $token                        =   csrf_field();
            $nestedData['id']             =   $i;
            $nestedData['name']           =   $row->name;
            $nestedData['plant_type']     =   $row->type->name ?? '';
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

   public function SavePlantCapacity($request,$id){
      if($request->has('type') && $request->type == 'insert'){
         $rules          =     ['name' => 'required','plant_type'=>'required|exists:plant_types,id'];
         $messages       =     ["name" => "Please enter plant name"];
         $validatedData  =     $request->validate($rules, $messages);
         $data           =     ['name'=>Str::title($request->name),'plant_type_id'=>$request->plant_type];
         if(PlantCapacities::create($data)){
            $message  = 'Plant capacity added successfully';
            $response = ['success'=>true,'message'=>$message];
         }
      } else if($request->has('type') && $request->type == 'edit'){
         $rules          = ['name' => 'required'];
         $messages       = ["name" => "Please enter plant name"];
         $validatedData  = $request->validate($rules, $messages);
         $plantType      = PlantCapacities::find($id);
         if( $plantType){
            $data           = ['name'=>Str::title($request->name),'plant_type_id'=>$request->plant_type];
            $plantType->update($data);
            $message  = 'Plant Type updated successfully';
            $response = ['success'=>true,'message'=>$message];
         } else{
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
         }
      }
      return $response;
   }

   public function EditPlantCapacity($request,$id){
      $plant_capacity = PlantCapacities::find($id);
      if( $plant_capacity ){
         $message  = 'Plant Capacity find successfully';
         $response = ['success'=>true,'message'=>$message,'plant_capacity'=>$plant_capacity];
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again','plant_capacity'=>''];
      }
      return $response;
   }

   public function DeletePlantCapacity($request,$id){
      $plant_capacity = PlantCapacities::find($id);
      if( $plant_capacity ){
         $plant_capacity->delete();
         $message  = 'Plant Capacity deleted successfully';
         $response = ['success'=>true,'message'=>$message];
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
      }
      return $response;
   }
}