<?php

namespace App\Http\Traits;
use App\Models\{FrequencyPayments};
use Illuminate\Support\Str;

trait PaymentRuleConfigurationTrait {
   public function getFrequencyPaymentDatatable($request)
   {
      $columns = [
         0 => 'id',
         1 => 'name',
         2 => 'payment_rule',
         3 => 'action',
      ];
      $totalData = FrequencyPayments::count();
      $totalFiltered = $totalData;
      $limit = $request->input('length', 10); 
      $start = $request->input('start', 0);  
      $orderColumnIndex = $request->input('order.0.column', 0); 
      $order = $columns[$orderColumnIndex] ?? 'id';             
      $dir = $request->input('order.0.dir', 'asc');             
      $frequencyPaymentsQuery = FrequencyPayments::query();
      if (!empty($request->input('columns.1.search.value'))) {
         $search = $request->input('columns.1.search.value');
         $frequencyPaymentsQuery->where('name', 'LIKE', '%' . $search . '%');
      }
      $totalFiltered = $frequencyPaymentsQuery->count();
      $frequencyPayments = $frequencyPaymentsQuery
         ->offset($start)
         ->limit($limit)
         ->orderBy($order, $dir)
         ->get();
      $data = [];
      if (!empty($frequencyPayments)) {
         $i = $start + 1; 
         foreach ($frequencyPayments as $row) {
            $edit = route('admin.payment.rule.configuration.edit', $row->id);
            $update_route = route('admin.payment.rule.configuration.update', $row->id);
            $delete = route('admin.payment.rule.configuration.delete', $row->id);
            $editbtn = "<a href='javascript:void(0)' data-action='{$edit}' data-route='{$update_route}' class='edit_frequency_payment' data-toggle='tooltip' data-placement='top' title='Edit Frequency Payment'><i class='fa fa-pencil'></i></a>";
            $delbtn = "<a href='javascript:void(0)' data-action='{$delete}' class='delete-frequency-payment' data-toggle='tooltip' data-placement='top' title='Delete Frequency Payment'><i class='fa fa-trash'></i></a>";
            $action = $editbtn;
            if ($row->payment_rule_count == 0) {
               $action .= $delbtn;
            }
            $nestedData['id'] = $i++;
            $nestedData['name'] = $row->name;
            $nestedData['payment_rule'] = $row->payment_rule_count;
            $nestedData['action'] = $action;
            $data[] = $nestedData;
         }
      }
      $json_data = [
         "draw" => intval($request->input('draw')),
         "recordsTotal" => intval($totalData),
         "recordsFiltered" => intval($totalFiltered),
         "data" => $data,
      ];
      return response()->json($json_data);
   }

   public function SaveFrequencyPayment($request,$id){
      if($request->has('type') && $request->type == 'insert_type'){
         $rules =    [
            'name' => 'required',
         ];
         $validatedData  = $request->validate($rules);
         $data           = ['name'=>Str::title($request->name)];
         if(FrequencyPayments::create($data)){
            $message  = 'Frequency Payment added successfully';
            $response = ['success'=>true,'message'=>$message];
         }
      }else if($request->has('type') && $request->type == 'update_type'){
         $rules =    [
            'name' => 'required|unique:asset_types,name,'. $id,
         ];
         $validatedData  = $request->validate($rules);
         $frequency_payment     = FrequencyPayments::find($id);
         if( $frequency_payment){
            $data           = ['name'=>Str::title($request->name)];
            $frequency_payment->update($data);
            $message  = 'Frequency Payment updated successfully';
            $response = ['success'=>true,'message'=>$message];
         }else{
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
         }
      }
      return $response;
   }

   public function EditFrequencyPayment($request,$id){
      $frequency_payment = FrequencyPayments::find($id);
      if( $frequency_payment ){
         $message  = 'Frequency Payment find successfully';
         $response = ['success'=>true,'message'=>$message,'value'=>$frequency_payment];
      }else{
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again','value'=>''];
      }
      return $response;
   }

   public function DeleteFrequencyPayment($request,$id){
      $frequency_payment = FrequencyPayments::find($id);
      if( $frequency_payment){
         if($frequency_payment->payment_rule_count == 0){
            $frequency_payment->delete();
            $message  = 'Frequency Payment deleted successfully';
            $response = ['success'=>true,'message'=>$message];
         }else{
            $response = ['success'=>false,'message'=>'This Frequency Payment already used in supplier.'];
         }
      }else{
         $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
      }
      return $response;
   }
}