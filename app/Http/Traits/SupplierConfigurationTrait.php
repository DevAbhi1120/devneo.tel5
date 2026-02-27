<?php

namespace App\Http\Traits;

use App\Models\SupplierCategories;
use Illuminate\Support\Str;

trait SupplierConfigurationTrait {
   public function getSupplierCategoriesDatatable($request){
      $columns             =     array( 
         0 =>'id', 
         1 =>'name',                                    
         2 =>'action',
      );
      $totalData           =     SupplierCategories::count();
      $totalFiltered       =     $totalData; 
      $limit               =     $request->input('length');
      $start               =     $request->input('start');
      $order               =     $columns[$request->input('order.0.column')];
      $dir                 =     $request->input('order.0.dir');
      $supplierCategories  =  new SupplierCategories();                    
      if(!empty($request->input('columns.1.search.value'))){  
         $search             =   $request->input('columns.1.search.value');
         $supplierCategories =   $supplierCategories->where('name', 'LIKE', '%'.$search.'%');
      }
      $totalFiltered          = $supplierCategories->count();
      $supplierCategories     = $supplierCategories ->offset($start)
      ->limit($limit)
      ->orderBy($order,$dir)
      ->get();
      $data = array();
      if(!empty($supplierCategories)){
         $i =0;
         foreach ($supplierCategories as $row){
            $i++;
            $edit                         =   route('admin.supplier.configuration.category.edit',$row->id);
            $update_route                 =   route('admin.supplier.configuration.category.update',$row->id);
            $delete                       =   route('admin.supplier.configuration.category.delete',$row->id);
            $editbtn                      =   "<a href='javascript:void(0)' data-action='{$edit}' data-route='{$update_route}' class='edit_supplier_category' data-toggle='tooltip' data-placement='top' title='Edit Category'> <i class='fa fa-pencil'></i></a>";
            $delbtn                       =   "<a href='javascript:void(0)' data-action='{$delete}' class='delete-supplier-category' data-toggle='tooltip' data-placement='top' title='Delete Category'> <i class='fa fa-trash'></i></a>";
            $action                    =   $editbtn.''.$delbtn;           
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

   public function SaveSupplierCategory($request,$id){
      if($request->has('type') && $request->type == 'insert_category'){
         $rules =    [
            'category_name' => 'required',
         ];
         $validatedData  = $request->validate($rules);
         $data           = ['name'=>Str::title($request->category_name)];
         if(SupplierCategories::create($data)){
            $message  = 'Supplier category added successfully';
            $response = ['success'=>true,'message'=>$message];
         }
      } else if($request->has('type') && $request->type == 'update_category'){
         $rules =    [
            'category_name' => 'required|unique:supplier_categories,name,'. $id,
        ];
        $validatedData  = $request->validate($rules);
        $category = SupplierCategories::find($id);
        if( $category){
            $data           = ['name'=>Str::title($request->category_name)];
            $category->update($data);
            $message  = 'Supplier category updated successfully';
            $response = ['success'=>true,'message'=>$message];
        } else {
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
         }
      }
      return $response;
   }

   public function EditSupplierCategory($request,$id){
      $category = SupplierCategories::find($id);
      if( $category ){
         $message  = 'Supplier category find successfully';
         $response = ['success'=>true,'message'=>$message,'value'=>$category];
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again','value'=>''];
      }
      return $response;
   }

   public function DeleteSupplierCategory($request,$id){
      $category = SupplierCategories::find($id);
      if( $category){
         if($category->supplier_count == 0){
            $category->delete();
            $message  = 'Category deleted successfully';
            $response = ['success'=>true,'message'=>$message];
         } else {
            $response = ['success'=>false,'message'=>'This category already used in supplier.'];
         }
      } else {
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
      }
      return $response;
   }
}