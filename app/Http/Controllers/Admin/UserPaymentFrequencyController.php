<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\{User,UserPaymentFrequency};
use Spatie\Permission\Models\Role;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Jobs\SendEmail;
use App\Http\Traits\EmailTemplatetTrait;
use URL;
use DB;

class UserPaymentFrequencyController extends Controller
{
    //

    public function getUserPaymentFrequencyList(Request $request){
        
        $columns        =   array( 
                                0 =>'id', 
                                1 =>'name', 
                                2 =>'action',
                            );
        $totalData      = UserPaymentFrequency::count();
        $totalFiltered  = $totalData; 

        $limit          = $request->input('length');
        $start          = $request->input('start');
        $order          = $columns[$request->input('order.0.column')];
        $dir            = $request->input('order.0.dir');

        if(!empty($request->input('columns.1.search.value'))){  
            $search                =  $request->input('columns.1.search.value');
            $PaymentFrequency      =  UserPaymentFrequency::where('name', 'LIKE', '%'.$search.'%');
            
        }else{
            $PaymentFrequency      =  new UserPaymentFrequency();
        }
        $totalFiltered             = $PaymentFrequency->count();
        $PaymentFrequency          = $PaymentFrequency->offset($start)
        ->limit($limit)
        ->orderBy($order,$dir)
        ->get();


        $data = array();
        if(!empty($PaymentFrequency))
        {
            $i =0;
            foreach ($PaymentFrequency as $row)
            {
                $i++;
                $edit                   =   route('admin.user.payment.frequency.edit',$row->id);
                $update_route           =   route('admin.user.payment.frequency.update',$row->id);
                $delete                 =   route('admin.user.payment.frequency.delete',$row->id);
                $editBtn                =   "<a href='javascript:void(0)' data-action='{$edit}' data-route='{$update_route}' class='payment-frequency-action-form' data-form='edit-payment-frequency' data-modal='edit-user-payment-frequency-modal' data-toggle='tooltip' data-placement='top' title='Edit Frequency'> <i class='fa fa-pencil'></i></a>";
                $delBtn                 =   "<a href='javascript:void(0)' data-action='{$delete}' class='delete-user-payment-frequency' data-toggle='tooltip' data-placement='top' title='Delete Frequency'> <i class='fa fa-trash'></i></a>";
                $action                 =   $editBtn.''.$delBtn;
                $token                  =   csrf_field();
                $nestedData['id']       =   $i;
                $nestedData['name']    =    $row->name;
                $nestedData['action']   =   $action;
                $data[]                 =   $nestedData;
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),  
            "recordsTotal"    => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data"            => $data   
        );
        echo json_encode($json_data,true); 
    }

    public function UserPaymentFrequencyCreate(Request $request){
        $this->validate($request, [
            'name' => 'required|string',
        ]);
        $data   = ['name'=>$request->name];
        $result = UserPaymentFrequency::create($data);
        if($result){
            $response = ['success'=>true,'message'=>'Payment frequency added successfully'];
        }else{
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
        }
        return $response;
    }
    public function UserPaymentFrequencyEdit(Request $request,$id){
        $payment_frequency = UserPaymentFrequency::find($id);
        if($payment_frequency){
             $response = ['success'=>true,'message'=>'Payment frequency find successfully','value'=>$payment_frequency];
        }else{
             $response = ['success'=>false,'message'=>'Oops something went wrong please try again','value'=>''];
        }
        return $response;
     }
     
     public function UserPaymentFrequencyUpdate(Request $request,$id){
        $this->validate($request, [
            'name' => 'required|string',
        ]);
        $data                  = ['name'=>$request->name];
        $payment_frequency     = UserPaymentFrequency::find($id);
        if($payment_frequency){
            $result   = $payment_frequency->update($data);
            $response = ['success'=>true,'message'=>'Payment frequency update successfully'];
        }else{
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
        }
        return $response;
    }
    public function UserPaymentFrequencyDelete(Request $request,$id){
        $payment_frequency = UserPaymentFrequency::find($id);
        if($payment_frequency && $request->action == 'delete'){
            $payment_frequency->delete();
             $response = ['success'=>true,'message'=>'Payment frequency deleted successfully'];
        }else{
             $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
        }
        return $response;
    }
    
}
