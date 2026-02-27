<?php



namespace App\Http\Controllers\Api;



use Illuminate\Http\Request;

use App\Http\Controllers\Api\BaseController as BaseController;

use App\Models\{User,InvoiceProcess,ProjectClaimsInvoices,InvoiceDockets,InvoiceDiaries,InvoicePurchaseOrders,ProjectPlants,ProjectMaterials,SubContractors,InvoiceDataCategories,Projects,Assets,ProjectExpenses,ProjectExpenseDataCategories,ProjectExpenseDocuments,ProjectDirectDebits,ProjectDirectDebitDataCategories,ProjectDirectDebitDocuments};

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Carbon;

use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Str;

use Illuminate\Validation\Rule;

use DB;

use Validator;

use Illuminate\Support\Facades\Log;



class CashflowRegisterController extends BaseController

{

    public $successStatus   = 200;

    public $errorValidation = 404;

    public $errorStatus     = 400;

    /**

     * User get manager list form

     *

     * @return \Illuminate\Http\Response

     */

    public function SaveSpendMoney(Request $request){

        try{

            $validator = Validator::make($request->all(), [

                'transaction_date'  =>  'required|date',

                'supplier'          =>  'required|exists:supplier_categories,id',

                'payment_date'      =>  'required|date',

                'value'             =>  'required',

                'value_ex_gst'      =>  'required',

                'upload_document'   =>  'nullable:mimes:png,jpg,jpeg',

            ]);







            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }

            $user            =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }


            if(isset($request->id) && !empty($request->id)){

                $data            =  [

                                        'transaction_date'  => \Carbon\Carbon::parse($request->transaction_date)->format('Y-m-d'),

                                        'supplier'          => $request->supplier,

                                        'detail'            => $request->detail ?? '',

                                        'payment_date'      => \Carbon\Carbon::parse($request->payment_date)->format('Y-m-d'),

                                        'value'             => $request->value ?? '',

                                        'value_ex_gst'      => $request->value_ex_gst ?? '',

                                        'updated_by'        => $user->id,

                                    ];

                $project_expense  = ProjectExpenses::find($request->id);

                $project_expense->update($data);

                $message        = 'Spend Money updated successfully';



            }else{

                $data            =  [

                                        'transaction_date'  => \Carbon\Carbon::parse($request->transaction_date)->format('Y-m-d'),

                                        'supplier'          => $request->supplier,

                                        'detail'            => $request->detail ?? '',

                                        'payment_date'      => \Carbon\Carbon::parse($request->payment_date)->format('Y-m-d'),

                                        'value'             => $request->value ?? '',

                                        'value_ex_gst'      => $request->value_ex_gst ?? '',

                                        'created_by'        => $user->id,

                                    ];

                $project_expense  = ProjectExpenses::create($data);

                $message        = 'Spend Money added successfully';





            }



            if($request->hasFile('upload_document')) {



                $format     = ['png','jpeg','jpg','doc','docx','pdf'];

                $extension  = $request->upload_document->getClientOriginalExtension(); // get the file extension

                if(in_array($extension,$format)){

                    if($extension == 'jpg'){

                        $type = 1;

                    }

                    if($extension == 'png'){

                        $type = 2;

                    }

                    if($extension == 'doc' || $extension == 'docx'){

                        $type = 3;

                    }

                    if($extension == 'pdf'){

                        $type = 4;

                    }

                }



                $fileName                    = time().'_'.$request->upload_document->getClientOriginalName();

                $path                        = $request->file('upload_document')->store('public/cashflow/spend_money');

                $file_path                   = basename($path);

                $data                        =  [

                                                    'expense_id'        => $project_expense->id,

                                                    'name'              => $fileName,

                                                    'file_path'         => $file_path ?? '',

                                                    'file_extension'    => $extension,

                                                    'type'              => $type

                                                ];



                $count        = ProjectExpenseDocuments::where('expense_id',$project_expense->id)->count();

                if($count > 0){

                    ProjectExpenseDocuments::where('expense_id',$project_expense->id)->delete();

                }

                ProjectExpenseDocuments::create($data);



            }



            if(isset($request->categoryData) && !empty($request->categoryData)){

                $categoryData       = $request->categoryData;

                $categoryData       = json_decode($categoryData,true);



                if(is_array($categoryData) && count($categoryData)){

                    $count = ProjectExpenseDataCategories::where('expense_id',$project_expense->id)->count();

                    if($count > 0){

                        ProjectExpenseDataCategories::where('expense_id',$project_expense->id)->delete();

                    }

                    $total_amount = 0;

                    foreach ($categoryData as $key => $row) {



                        $total_amount +=$row['value'];

                        $data         = [

                                            'expense_id'   => $project_expense->id,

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

                        ProjectExpenseDataCategories::create($data);

                    }



                    $project_expense->update(['total_amount'=>$total_amount]);

                }

            }





            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => __($message),

                'data'         => $project_expense

            ], $this->successStatus);

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



    public function getSpendMoneyList(){

        try{

            $user               =   Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $project_expenses   =   ProjectExpenses::where('created_by', $user->id)

            ->orderBy('id', 'DESC')

            ->get();

            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => "",

                'data'         => $project_expenses

            ], $this->successStatus);



        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }





    // Direct Debit



    public function SaveDirectDebit(Request $request){

        try{

            $validator = Validator::make($request->all(), [

                'supplier'          =>  'required|exists:supplier_categories,id',

                'payment_date'      =>  'required|date',

                'end_date'          =>  'required|date',

                'value'             =>  'required',

                'value_ex_gst'      =>  'required',

                'recurring_type'    =>  'required|in:1,2,3,4,5',

                'upload_document'   =>  'nullable:mimes:png,jpg,jpeg',

            ]);



            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }

            $user            =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }




            if(isset($request->id) && !empty($request->id)){

                $data            =  [

                                        'supplier'          => $request->supplier,

                                        'detail'            => $request->detail ?? '',

                                        'payment_date'      => \Carbon\Carbon::parse($request->payment_date)->format('Y-m-d'),

                                        'end_date'          => \Carbon\Carbon::parse($request->end_date)->format('Y-m-d'),

                                        'value'             => $request->value ?? '',

                                        'value_ex_gst'      => $request->value_ex_gst ?? '',

                                        'recurring_type'    => $request->recurring_type ?? '',

                                        'updated_by'        => $user->id,

                                    ];

                $direct_debit  = ProjectDirectDebits::find($request->id);

                $direct_debit->update($data);

                $message        = 'Direct Debit updated successfully';

            }else{

                $data            =  [

                                        'supplier'          => $request->supplier,

                                        'detail'            => $request->detail ?? '',

                                        'payment_date'      => \Carbon\Carbon::parse($request->payment_date)->format('Y-m-d'),

                                        'end_date'          => \Carbon\Carbon::parse($request->end_date)->format('Y-m-d'),

                                        'recurring_type'    => $request->recurring_type ?? '',

                                        'value'             => $request->value ?? '',

                                        'value_ex_gst'      => $request->value_ex_gst ?? '',

                                        'created_by'        => $user->id,

                                    ];



                $direct_debit   = ProjectDirectDebits::create($data);

                $message        = 'Direct Debit added successfully';



            }



            if($request->hasFile('upload_document')) {



                $format     = ['png','jpeg','jpg','doc','docx','pdf'];

                $extension  = $request->upload_document->getClientOriginalExtension(); // get the file extension

                if(in_array($extension,$format)){

                    if($extension == 'jpg'){

                        $type = 1;

                    }

                    if($extension == 'png'){

                        $type = 2;

                    }

                    if($extension == 'doc' || $extension == 'docx'){

                        $type = 3;

                    }

                    if($extension == 'pdf'){

                        $type = 4;

                    }

                }



                $fileName                    = time().'_'.$request->upload_document->getClientOriginalName();

                $path                        = $request->file('upload_document')->store('public/cashflow/direct_debit');

                $file_path                   = basename($path);

                $data                        =  [

                                                    'debit_id'          => $direct_debit->id,

                                                    'name'              => $fileName,

                                                    'file_path'         => $file_path ?? '',

                                                    'file_extension'    => $extension,

                                                    'type'              => $type

                                                ];



              $count        = ProjectDirectDebitDocuments::where('debit_id',$direct_debit->id)->count();

              if($count > 0){

                ProjectDirectDebitDocuments::where('debit_id',$direct_debit->id)->delete();

              }



              ProjectDirectDebitDocuments::create($data);



            }



            if(isset($request->categoryData) && !empty($request->categoryData)){

                $categoryData       = $request->categoryData;

                $categoryData       = json_decode($categoryData,true);



                if(is_array($categoryData) && count($categoryData)){

                    $count = ProjectDirectDebitDataCategories::where('debit_id',$direct_debit->id)->count();

                    if($count > 0){

                        ProjectDirectDebitDataCategories::where('debit_id',$direct_debit->id)->delete();

                    }

                    $total_amount = 0;

                    foreach ($categoryData as $key => $row) {

                        $total_amount +=$row['value'];

                        $data           = [

                                            'debit_id'    => $direct_debit->id,

                                            'category_id' => $row['itemData']['id'],

                                            'price'       => $row['value'],

                                            'type'        => $row['itemData']['type'],

                                            'code_id'     => $row['codeData']['id'],

                                            'code_name'   => $row['codeData']['code'],

                                            'code_type'   => $row['codeData']['id'],

                                            'project_id'  => $row['jobCodeData']['project_id'],

                                            'job_id'      => $row['jobCodeData']['job_id'],

                                            'job_code'    => $row['jobCodeData']['job_code'],

                                        ];

                        ProjectDirectDebitDataCategories::create($data);

                    }

                    $direct_debit->update(['total_amount'=>$total_amount]);

                }

            }





            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => __($message),

                'data'         => $direct_debit

            ], $this->successStatus);

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



    public function getDirectDebitList(){

        try{

            $user               =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $direct_debits      =  ProjectDirectDebits::where('created_by', $user->id)

            ->orderBy('id', 'DESC')

            ->get();

            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => "",

                'data'         => $direct_debits

            ], $this->successStatus);



        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }

    public function getRecurringList(){

        try{

            $user               =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $recurring_type     =  [

                                        ['id' => 1, 'name' => 'Weekly'],

                                        ['id' => 2, 'name' => 'Fortnightly'],

                                        ['id' => 3, 'name' => 'Monthly'],

                                        ['id' => 4, 'name' => 'Quarterly'],

                                        ['id' => 5, 'name' => 'Annually'],

                                    ];



            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => "",

                'data'         => $recurring_type

            ], $this->successStatus);



        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }

}

