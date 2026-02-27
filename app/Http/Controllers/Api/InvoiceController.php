<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController as BaseController;
use App\Models\{User,InvoiceProcess,ProjectClaimsInvoices,InvoiceDockets,InvoiceDiaries,InvoicePurchaseOrders,ProjectPlants,ProjectMaterials,SubContractors,InvoiceDataCategories,Projects,Assets,Notifications};
use Illuminate\Support\Facades\Auth;
use App\Http\Traits\{SettingTrait};

use DB;
use Validator;

class InvoiceController extends BaseController
{
    use SettingTrait;

    public $successStatus   = 200;
    public $errorValidation = 404;
    public $errorStatus     = 400;
    /**
     * User get manager list form
     *
     * @return \Illuminate\Http\Response
     */

     public function AddInvoice(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'recieved_via'                         => 'required|email',
                'id'                                   => 'nullable|exists:invoice_process,id',
                'supplier_name'                        => 'required|exists:supplier_categories,id',
                'invoice_number'                       => 'required',
                'invoice_value'                        => 'required',
                'value_ex_gst'                         => 'required',
                'term'                                 => 'required',
                'assigned_to'                          => 'required|exists:users,id',
                'upload_invoice'                       => 'nullable:mimes:png,jpg,jpeg',
                'status'                               => 'required|in:1,2',
            ]);

            if ($validator->fails()) {
               // return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
                return response()->json([
                    'status' => false,
                    'statusCode' => 400, // 400 Bad Request
                    'message' => $validator->getMessageBag()->first(),
                ], 400);
            }
            $user          = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $user_id       = $user->id;
            $date_entered  = date('Y-m-d');

            if($request->hasFile('upload_invoice')) {
                $fileName                    = time().'_'.$request->upload_invoice->getClientOriginalName();
                $path                        = $request->file('upload_invoice')->store('public/invoice/'.$user_id.'/entering_process');
                $invoice_path                = basename($path);
            }

            if($request->term ==  8){
                $other_term = $request->other_term;
            }else{
                $other_term = '';
            }

            if(isset($request->id) && !empty($request->id)){
                $data       =       [
                                'date_entered'                =>  $date_entered,
                                'entered_by'                  =>  $user->id,
                                'received_via'                =>  $request->recieved_via,
                                'invoice_date'                =>  \Carbon\Carbon::parse($request->invoice_date)->format('Y-m-d'),
                                'supplier_name'               =>  $request->supplier_name,
                                'invoice_number'              =>  $request->invoice_number,
                                'invoice_value'               =>  $request->invoice_value,
                                'invoice_ex_gst'              =>  $request->value_ex_gst,
                                'term'                        =>  $request->term,
                                'other_term'                  =>  $request->other_term ?? '',
                                'assigned_to'                 =>  $request->assigned_to,
                                'comment'                     =>  '',
                                'step'                        =>  1,
                                'status'                      =>  $request->status,
                                'created_by'                  =>  $user->id,
                            ];
                $invoice        =  InvoiceProcess::where('id',$request->id)->first();
                if($invoice){
                    $invoice->update($data);
                    $message    = 'Invoice Updated Successfully';
                }else{
                    return $this->notAcceptable(__('Invalid invoice id'));
                }
            }else{

                $data       =   [
                                    'invoice_path'                =>  $invoice_path,
                                    'date_entered'                =>  $date_entered,
                                    'entered_by'                  =>  $user->id,
                                    'received_via'                =>  $request->recieved_via,
                                    'invoice_date'                =>  \Carbon\Carbon::parse($request->invoice_date)->format('Y-m-d'),
                                    'supplier_name'               =>  $request->supplier_name,
                                    'invoice_number'              =>  $request->invoice_number,
                                    'invoice_value'               =>  $request->invoice_value,
                                    'invoice_ex_gst'              =>  $request->value_ex_gst,
                                    'term'                        =>  $request->term,
                                    'other_term'                  =>  $request->other_term ?? '',
                                    'assigned_to'                 =>  $request->assigned_to,
                                    'comment'                     =>  '',
                                    'step'                        =>  1,
                                    'status'                      =>  $request->status,
                                    'created_by'                  =>  $user->id,
                                ];
                $invoice         =  InvoiceProcess::create($data);

                $user=User::find($request->assigned_to);
                if(isset($user->device_token)){
                    $deviceId=$user->device_token;
                    $title = 'Demo Notification';
                    $msg = 'Invoice submitted For approval';
                    $device_type=$user->device_type;
                    $clickAction='invoice';
                    sendNotification($deviceId,$device_type,$title,$msg,$clickAction);

                    $noti['type']='invoice';
                    $noti['title']="Invoice submitted";
                    $noti['description'] = 'Invoice submitted For approval';
                    $noti['send_by']=$user->id;
                    $noti['send_to']=$request->assigned_to;
                    Notifications::create($noti);

                }


                $message         = 'Invoice Added Successfully';
            }

            if(isset($request->add_docket) && !empty($request->add_docket)){

                $dockets                     = $request->add_docket;
                $dockets                     = explode(",",$dockets);
                $docket_count                = InvoiceDockets::where('invoice_id',$invoice->id)->count();
                if($docket_count > 0){
                    InvoiceDockets::where('invoice_id',$invoice->id)->delete();
                    if(is_array($dockets)){
                        foreach($dockets as $docket){
                            InvoiceDockets::create(['invoice_id'=>$invoice->id,'docket_id'=>$docket,'is_invoice'=>1]);
                        }
                    }

                }else{
                    if(is_array($dockets)){
                        foreach($dockets as $docket){
                            InvoiceDockets::create(['invoice_id'=>$invoice->id,'docket_id'=>$docket,'is_invoice'=>1]);
                        }
                    }
                }
            }

            if(isset($request->add_diary) && !empty($request->add_diary)){

                $diaries                     = $request->add_diary;
                $diaries                     = explode(",",$diaries);
                $diary_count                 = InvoiceDiaries::where('invoice_id',$invoice->id)->count();
                if($diary_count > 0){
                    InvoiceDiaries::where('invoice_id',$invoice->id)->delete();
                    if(is_array($diaries)){
                        foreach($diaries as $diary){
                            InvoiceDiaries::create(['invoice_id'=>$invoice->id,'diary_id'=>$diary]);
                        }
                    }

                }else{
                    if(is_array($diaries)){
                        foreach($diaries as $diary){
                            InvoiceDiaries::create(['invoice_id'=>$invoice->id,'diary_id'=>$diary]);
                        }
                    }
                }
            }

            if(isset($request->add_purchase_order) && !empty($request->add_purchase_order)){

                $purchase_orders                     = $request->add_purchase_order;
                $purchase_orders                     = explode(",",$purchase_orders);
                $purchase_order_count                = InvoicePurchaseOrders::where('invoice_id',$invoice->id)->count();
                if($purchase_order_count > 0){
                    InvoicePurchaseOrders::where('invoice_id',$invoice->id)->delete();
                    if(is_array($purchase_orders)){
                        foreach($purchase_orders as $order){
                            InvoicePurchaseOrders::create(['invoice_id'=>$invoice->id,'purchase_order_id'=>$order]);
                        }
                    }

                }else{
                    if(is_array($purchase_orders)){
                        foreach($purchase_orders as $order){
                            InvoicePurchaseOrders::create(['invoice_id'=>$invoice->id,'purchase_order_id'=>$order]);
                        }
                    }
                }
            }

            if(isset($request->categoryData) && !empty($request->categoryData)){
                $categoryData       = $request->categoryData;
                $categoryData       = json_decode($categoryData,true);

                if(is_array($categoryData) && count($categoryData)){
                    $count = InvoiceDataCategories::where('invoice_id',$invoice->id)->count();
                    if($count > 0){
                        InvoiceDataCategories::where('invoice_id',$invoice->id)->delete();
                    }
                    foreach ($categoryData as $key => $row) {
                        $data = ['invoice_id'=>$invoice->id,'category_id'=>$row['itemData']['id'],'price'=>$row['value'],'type'=>$row['itemData']['type']];
                        InvoiceDataCategories::create($data);
                    }
                }
            }
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __($message),
                'data'         => $invoice
            ], $this->successStatus);


        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function InvoiceList(){
        try{
            $user          =  Auth::user();

            $invoice       =  InvoiceProcess::where('created_by',$user->id)->orderBy('id', 'desc')->get();

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "",
                'data'         => $invoice
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function InvoiceTaxSummaryList(Request $request){
        try{
            $project_id=$request['project_id'];
            $user              =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $tax_invoice       =  ProjectClaimsInvoices::where('project_id',$project_id)->orderBy('id', 'desc')->get();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "",
                'data'         => $tax_invoice
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getAccountUsers(Request $request){
        try {
            $account_users   = User::whereHas('roles', function($q){
                $q->whereIn('id', [3,10]);
            })->get()->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                ];
            });

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "",
                'data'         => $account_users,

            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }


    public function getInvoiceCategories(){
        try{
            $user             =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $categories       = getCategoryData();

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "",
                'data'         => $categories
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function getInvoiceItems(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'type' => 'required|in:1,2,3',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user          = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $user_id       = $user->id;
            $type          = $request->type;
            $items         = getCategoryItem($type);

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "",
                'data'         => $items
            ], $this->successStatus);
        }catch (\Exception $e) {
             return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getInvoiceStatusList(){
        try{
            $user               = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $statusArr          = [
                                    ['id' => 1, 'name' => 'Approved'],
                                    ['id' => 2, 'name' => 'Disputed'],
                                    ['id' => 3, 'name' => 'Credit Pending'],
                                    ['id' => 4, 'name' => 'Void']
                                  ];
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "",
                'data'         => $statusArr
            ], $this->successStatus);
        }
        catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getInvoiceCodedToList(){
        try {
            $user = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $data = getCodeToList();
            return response()->json([
                'status' => true,
                'statusCode' => $this->successStatus,
                'message' => "",
                'data' => $data,
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getInvoiceJobCodeList(){
        try {
            $user       = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $codes      = getJobNumberActiveProject();
            $uniqueData = collect($codes)->unique('job_id')->values()->all();
            return response()->json([
                'status' => true,
                'statusCode' => $this->successStatus,
                'message' => "",
                'data' => $uniqueData,
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function AddInvoiceApproval(Request $request){
        try {

            $validator  = Validator::make($request->all(), [
                'invoice_id'  => 'required|exists:invoice_process,id',
                'status'      => 'required|in:1,2,3,4',

            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user       = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $invoice_id = $request->invoice_id;
            $invoice    = InvoiceProcess::find($invoice_id);
            if($invoice){
                if($request->status == '1'){
                    $message = 'The invoice approved successfully';
                    $status = 3;
                }else if($request->status == '2'){
                    $message = 'The invoice disputed successfully';
                    $status = 4;
                }
                else if($request->status == '3'){
                    $message = 'The Invoice credit pending Successfully';
                    $status = 5;
                }
                else if($request->status == '4'){
                    $message = 'The Invoice void Successfully';
                    $status = 6;
                }
                if(isset($request->categoryData) && !empty($request->categoryData)){
                    $categoryData       = $request->categoryData;
                    $categoryData       = json_decode($categoryData,true);

                    if(is_array($categoryData) && count($categoryData)){
                        $count = InvoiceDataCategories::where('invoice_id',$invoice->id)->count();
                        if($count > 0){
                            InvoiceDataCategories::where('invoice_id',$invoice->id)->delete();
                        }
                        $invoice_amount = 0;
                        foreach ($categoryData as $key => $row) {
                            $invoice_amount += $row['value'];
                            $data           = [
                                                'invoice_id'   => $invoice->id,
                                                'category_id'  => $row['itemData']['id'],
                                                'price'        => $row['value'],
                                                'type'         => $row['itemData']['type'],
                                                'code_id'      => $row['codeData']['id'],
                                                'code_name'    => $row['codeData']['code'],
                                                'code_type'    => $row['codeData']['type'],
                                                'project_id'   => $row['jobCodeData']['project_id'],
                                                'job_id'       => $row['jobCodeData']['job_id'],
                                                'job_code'     => $row['jobCodeData']['job_code'],
                                            ];
                            InvoiceDataCategories::create($data);
                        }

                        $invoice->update(['status'=>$status,'invoice_status'=>$request->status,'total_invoice_amount'=>$invoice_amount,'updated_by'=>$user->id]);
                    }
                }
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __($message),
                    'data'         => $invoice
                ], $this->successStatus);
            }

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }


}
