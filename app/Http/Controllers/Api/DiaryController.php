<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController as BaseController;
use App\Models\{User,Projects,Supplier,Assets,ProjectMaterials,DiaryLabourCodes,DiaryLabours,DiaryPlants,DiaryPlantsCodes,DiaryMaterials,DiaryForms,DiaryMaterialCodes,DiaryStatus,ProjectLabours,DiarySubcontractors,DiarySubcontractorCodes,DiaryProducts,DiaryProductCategories};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use DB;
use Validator;
use Illuminate\Support\Facades\Log;

class DiaryController extends BaseController
{
    public $successStatus   = 200;
    public $errorValidation = 404;
    public $errorStatus     = 400;
    /**
     * User get manager list form
     *
     * @return \Illuminate\Http\Response
     */
    public function getEmployeeList(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'type'  => 'required|in:1,2',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user           =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $type           =  (int) $request->type;
            $employees      =  ProjectLabours::where('labour_type',$type)->groupBy('user_id')->orderBy('name','ASC')->get();
            $employee_list  =  [];
            if($employees){
                foreach($employees as $employee){

                    if($type ==1){
                        $id = (string) $employee->user_id;
                        $employee_list[] = ['name'=>$employee->name,'id'=>$id,'type'=>$type];
                    }else if($type ==2){
                        $id = (string) $employee->id;
                        $employee_list[] = ['name'=>$employee->name,'id'=>$id,'type'=>$type];
                    }
                }
            }
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "",
                'data'         => $employee_list
            ], $this->successStatus);

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getAllowanceList(){
        try{
            $allowance_list    =   allowanceData();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "",
                'data'         => $allowance_list
            ], $this->successStatus);

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function getIdentifier(){
        try{
            $timestamp      = now()->format('YmdHis');
            $randomDigits   = Str::random(7);
            $uuid           = $timestamp . $randomDigits;
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "",
                'data'         => $uuid
            ], $this->successStatus);

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

     public function DiaryLabourSave(Request $request){
        
        try{
            $validator = Validator::make($request->all(), [
                'type'          => 'required|in:1,2',
                'employee_id'   => 'required',
                'diaryData'     => 'required',
                'diary_date'    => 'required|date',
                'diary_id'      => 'required',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user           =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $date           = $request->diary_date;
            $type           = (int) $request->type;
            if(isset($request->diaryData) && !empty($request->diaryData)){
                $diaryData  = json_decode($request->diaryData,true);
                if(is_array($diaryData) && count($diaryData) > 0){
                    $supplier_id = '';
                    foreach ($diaryData as $key => $row) {

                        if(isset($row['supplier']['id']) && !empty($row['supplier']['id'])){
                            $supplier_id        =  $row['supplier']['id'];
                        }
                        $data = [
                                    'employee_id'    => $request->employee_id,
                                    'start_time'     => $row['start'],
                                    'break_time'     => $row['break'],
                                    'finish'         => $row['finish'],
                                    'hour'           => $row['hour'],
                                    'travel'        => $row['isTravel'],
                                    'supplier_id'    => $supplier_id ?? '',
                                    'diary_date'     => Carbon::parse($date)->format('Y-m-d'),
                                    'labour_type'    => $type,
                                    'created_by'     => $user->id,
                                    'submitted_by'   => $user->id,
                                    'notes'          => $request->notes ?? '',
                                    'diary_id'       => $request->diary_id ?? '',
                                    'status'         => 1
                                ];
                        $diary          = DiaryLabours::create($data);
                        if(isset($row['hourList'])){
                            $hourList=$row['hourList'];
                            foreach ($hourList as $key => $value) {
                                $code_id    =   $value['selectedCode']['project_id'];
                                $hour       =   $value['perHour'];
                                $data1      =   [
                                                    'code_id'   =>  $code_id,
                                                    'hour'      =>  $hour,
                                                    'did'       =>  $diary->id
                                                ];
                                DiaryLabourCodes::create($data1);
                            }
                            
                        }
                    }
                }
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => "Labour Diary Added successfully",
                    'data'         => $diary
                ], $this->successStatus);

            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }


    public function DiaryLabourList(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'type'          => 'required|in:1,2',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user               =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $labour_diary_list  =  DiaryLabours::where('created_by',$user->id)->orderBy('id','DESC')->get();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "",
                'data'         => $labour_diary_list
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getPlantTypeList(){
        try{
           $plant_type_list =  DiaryPlantType();
           return response()->json([
            'status'       => true,
            'statusCode'   => $this->successStatus,
            'message'      => "",
            'data'         => $plant_type_list
        ], $this->successStatus);

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function DiaryPlantSave(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'diaryData'     => 'required',
                'diary_date'    => 'required|date',
                'diary_id'      => 'required',

            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user           = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $date           = $request->diary_date;
            if(isset($request->diaryData) && !empty($request->diaryData)){
                $diaryData  = json_decode($request->diaryData,true);
                if(is_array($diaryData) && count($diaryData) > 0){
                    foreach ($diaryData as $key => $row) {
                        $base64Data = $row['file'];
                        $decodedData = base64_decode($base64Data);
                        $fileName = uniqid() . '.pdf';
                        $directory = public_path('diary/plant');

                        if (!file_exists($directory)) {
                            mkdir($directory, 0755, true);
                        }

                        $filePath = $directory . '/' . $fileName; // Define the $filePath here
                        file_put_contents($filePath, $decodedData);                      
        

                        if(isset($row['supplier']['id']) && !empty($row['supplier']['id'])){
                            $supplier_id        =  $row['supplier']['id'];
                        }
                        $data = [
                                    'supplier_id'    => $supplier_id ?? '',
                                    'asset_id'       => $row['asset']['id'] ?? '',
                                    'type'           => $row['type']['id'] ?? '',
                                    'rate'           => $row['rate'],
                                    'diary_date'     => Carbon::parse($date)->format('Y-m-d'),
                                    'created_by'     => $user->id,
                                    'submitted_by'   => $user->id,
                                    'notes'          => $request->notes ?? '',
                                    'diary_id'       => $request->diary_id ?? '',
                                    'prestart'       => $fileName,
                                    'status'         => 1
                                ];
                            $diary          = DiaryPlants::create($data);
                            if(isset($row['code'])){
                                $code_id    =   $row['code']['project_id'];
                                $qty        =   $row['qty'];
                                $data1      =   [
                                                    'code_id'   =>  $code_id,
                                                    'qty'       =>  $qty,
                                                    'pid'       =>  $diary->id
                                                ];
                                DiaryPlantsCodes::create($data1);
                            }

                    }

                }

                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => "Plant Diary Added successfully",
                    'data'         => $diary
                ], $this->successStatus);

            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getDiaryPlantList(){
        try{
            $user              =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $plant_diary_list  =  DiaryPlants::where('created_by',$user->id)->orderBy('id','DESC')->get();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "",
                'data'         => $plant_diary_list
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function geMaterialProductList(){
        try{
            $products            = ProjectMaterials::get()->map->only('item', 'id');
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "",
                'data'         => $products
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function DiaryMaterialSave(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'diaryData'     => 'required',
                'diary_date'    => 'required|date',
                'diary_id'      => 'required',

            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user           = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $date           = $request->diary_date;
            if(isset($request->diaryData) && !empty($request->diaryData)){
                $diaryData  = json_decode($request->diaryData,true);

                if(is_array($diaryData) && count($diaryData) > 0){
                    
                    foreach ($diaryData as $key => $row) {
                        if(isset($row['supplier']['id']) && !empty($row['supplier']['id'])){
                            $supplier_id        =  $row['supplier']['id'];
                        }

                        $productName=$row['product'];
                        $category_id=$row['category']['id'];
                        $getProductCount=DiaryProducts::where('name',$productName)->where('category_id',$category_id)->first();  
                        if($getProductCount){
                            $product_id=$getProductCount->id;
                        }else{
                            $insPro['name']=$productName;
                            $insPro['category_id']=$category_id;
                            $insProduct=DiaryProducts::create($insPro);
                            $product_id=$insProduct->id;
                        }

                            $data           = [
                                'supplier_id'   => $supplier_id ?? '',
                                'product_id'    => $product_id,
                                'category_id'   => $category_id,
                                'unit'          => $row['unit']['id'],
                                'docket'        => $row['dockets'] ?? '',
                                'diary_date'    => Carbon::parse($date)->format('Y-m-d'),
                                'submitted_by'  => $user->id,
                                'created_by'    => Auth::user()->id,
                                'notes'         => $request->notes ?? '',
                                'diary_id'      => $request->diary_id ?? '',
                                'status'        => 1,
                                'confirm_qty'   => $row['confirm_qty'] ?? '0',
                                'confirm_quality'   => $row['confirm_quality'] ?? '0',

                            ];
                          
                            $diary              = DiaryMaterials::create($data);
                            if(isset($row['code'])){
                                $code_id    =   $row['code']['project_id'];
                                $qty        =   $row['qty'];
                                $data1      =   [
                                                    'code_id'   =>  $code_id,
                                                    'qty'       =>  $qty,
                                                    'mid'       =>  $diary->id
                                                ];
                                DiaryMaterialCodes::create($data1);
                            }

                    }

                }

                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => "Material Diary Added successfully",
                   
                ], $this->successStatus);

            }
        }catch (\Exception $e) {
           
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function DiaryList(){
        try {
            $user                  = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $role                  = $user->roles->first();
            $role_id 			   = $role->id;
            $count                 = DiaryStatus::where('created_by', $user->id)->count();

            if($count == 0){
                $labour_neo = DiaryLabours::where('created_by', $user->id)
                ->where('labour_type', 1)
                ->orderBy('diary_date', 'DESC')
                ->get()
                ->groupBy('diary_date');

                $labour_hire = DiaryLabours::where('created_by', $user->id)
                ->where('labour_type', 2)
                ->orderBy('diary_date', 'DESC')
                ->get()
                ->groupBy('diary_date');

                $plants = DiaryPlants::where('created_by', $user->id)
                ->orderBy('diary_date', 'DESC')
                ->get()
                ->groupBy('diary_date');

                $materials = DiaryMaterials::with(['productData' => function ($query) {
                    $query->select('id', 'name');
                }])->where('created_by', $user->id)
                ->orderBy('diary_date', 'DESC')
                ->get()
                ->groupBy('diary_date');

                $subcontractors = DiarySubcontractors::where('created_by', $user->id)
                ->orderBy('diary_date', 'DESC')
                ->get()
                ->groupBy('diary_date');

                $forms = DiaryForms::where('created_by', $user->id)
                ->orderBy('diary_date', 'DESC')
                ->get()
                ->groupBy('diary_date');


            }else{
                if($role_id == 4 || $role_id == 8 ||  $role_id == 7){
                   $labour_neo = DiaryLabours::where('labour_type', 1)
                    ->orderBy('diary_date', 'DESC')
                    ->get()
                    ->groupBy('diary_date');

                    $labour_hire = DiaryLabours::where('labour_type', 2)
                    ->orderBy('diary_date', 'DESC')
                    ->get()
                    ->groupBy('diary_date');

                    $plants = DiaryPlants::orderBy('diary_date', 'DESC')
                    ->get()
                    ->groupBy('diary_date');

                    $materials = DiaryMaterials::with(['productData' => function ($query) {
                        $query->select('id', 'name'); 
                    }])->orderBy('diary_date', 'DESC')
                    ->get()
                    ->groupBy('diary_date');

                    $subcontractors = DiarySubcontractors::orderBy('diary_date', 'DESC')
                    ->get()
                    ->groupBy('diary_date');

                    $forms = DiaryForms::orderBy('diary_date', 'DESC')
                    ->get()
                    ->groupBy('diary_date');



                }else{
                    $labour_neo = DiaryLabours::where('created_by', $user->id)
                    ->where('labour_type', 1)
                    ->orderBy('diary_date', 'DESC')
                    ->get()
                    ->groupBy('diary_date');

                    $labour_hire = DiaryLabours::where('created_by', $user->id)
                    ->where('labour_type', 2)
                    ->orderBy('diary_date', 'DESC')
                    ->get()
                    ->groupBy('diary_date');

                    $plants = DiaryPlants::where('created_by', $user->id)
                    ->orderBy('diary_date', 'DESC')
                    ->get()
                    ->groupBy('diary_date');

                    $materials = DiaryMaterials::with(['productData' => function ($query) {
                        $query->select('id', 'name'); 
                    }])->where('created_by', $user->id)
                    ->orderBy('diary_date', 'DESC')
                    ->get()
                    ->groupBy('diary_date');

                    $subcontractors = DiarySubcontractors::orderBy('diary_date', 'DESC')
                    ->get()
                    ->groupBy('diary_date');

                    $forms = DiaryForms::orderBy('diary_date', 'DESC')
                    ->get()
                    ->groupBy('diary_date');
                }
            }

            // echo "<pre>";
            // print_r($subcontractors);die;
            $groupedData = [];

            foreach ($labour_neo as $date => $labourEntries) {


                $labour_diary                       =  DiaryLabours::where('diary_date',$date)->where('labour_type',1)->first();
                $diary_status                       =  DiaryStatus::where('diary_id',$labour_diary->diary_id)->first();

                if(!empty($diary_status->comment)){
                    $comment = $diary_status->comment;
                }else{
                    $comment = '';
                }
                if($diary_status && $diary_status->status == 2){
                    $groupedData[$date]['diary_status']     =  "2";
                    $groupedData[$date]['submit_status']    =  "10";
                    $groupedData[$date]['status']           =  'Approved';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($diary_status->created_by);
                    $groupedData[$date]['approved_by']      =  getUserName($diary_status->action_by);

                }
                else if($diary_status && $diary_status->status == 3){
                    $groupedData[$date]['diary_status']     =  "3";
                    $groupedData[$date]['submit_status']    =  "10";
                    $groupedData[$date]['status']           =  'Rejected';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($diary_status->created_by);
                    $groupedData[$date]['approved_by']      =  getUserName($diary_status->action_by);

                }
                else if($diary_status && $diary_status->status == 1){
                    $groupedData[$date]['diary_status']     =  "1";
                    $groupedData[$date]['submit_status']    =  "10";
                    $groupedData[$date]['status']           =  'To Be Approved';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($diary_status->created_by);
                    $groupedData[$date]['approved_by']      =  '';

                }
                else{
                    $groupedData[$date]['diary_status']     =  "1";
                    $groupedData[$date]['submit_status']    =  "0";
                    $groupedData[$date]['status']           =  'To Be Approved';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($labour_diary->created_by);
                    $groupedData[$date]['approved_by']      =  '';

                }
                $groupedData[$date]['diary_date']       =  $date;
                $groupedData[$date]['diary_id']         =  $labour_diary->diary_id;
                $groupedData[$date]['labour_neo']       =  $labourEntries;

                $labour_neo_count                  = DiaryLabours::where('diary_date',$date)->where('labour_type',1)->count();
                $labour_hire_count                  = DiaryLabours::where('diary_date',$date)->where('labour_type',2)->count();
                $plant_count                            = DiaryPlants::where('diary_date',$date)->count();
                $material_count                         = DiaryMaterials::where('diary_date',$date)->count();
                $subcontractor_count                     = DiarySubcontractors::where('diary_date',$date)->count();
                $forms_count                         = DiaryForms::where('diary_date',$date)->count();
                if($labour_neo_count == 0){
                    $groupedData[$date]['labour_neo'] = [];
                }
                if($labour_hire_count == 0){
                    $groupedData[$date]['labour_hire'] = [];
                }               
                if($plant_count == 0){
                    $groupedData[$date]['plant'] = [];
                }
                if($material_count == 0){
                    $groupedData[$date]['material'] = [];
                }
                if($subcontractor_count == 0){
                    $groupedData[$date]['subcontractor'] = [];
                }
                if($forms_count == 0){
                    $groupedData[$date]['form'] = [];
                }

            }


            foreach ($labour_hire as $date => $labourEntries) {
                $labour_diary              =  DiaryLabours::where('diary_date',$date)->where('labour_type',2)->first();
                $diary_status              =  DiaryStatus::where('diary_id',$labour_diary->diary_id)->first();

                if(empty($diary_status->comment)){
                    $comment = '';
                }else{
                    $comment = $diary_status->comment;
                }

                if($diary_status && $diary_status->status == 2){
                    $groupedData[$date]['diary_status']     =  "2";
                    $groupedData[$date]['submit_status']    =  "10";
                    $groupedData[$date]['status']           =  'Approved';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($diary_status->created_by);
                    $groupedData[$date]['approved_by']      =  getUserName($diary_status->action_by);


                }
                else if($diary_status && $diary_status->status == 3){
                    $groupedData[$date]['diary_status']     =  "3";
                    $groupedData[$date]['submit_status']    =  "10";
                    $groupedData[$date]['status']           =  'Rejected';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($diary_status->created_by);
                    $groupedData[$date]['approved_by']      =  getUserName($diary_status->action_by);

                }
                else if($diary_status && $diary_status->status == 1){
                    $groupedData[$date]['diary_status']     =  "1";
                    $groupedData[$date]['submit_status']    =  "10";
                    $groupedData[$date]['status']           =  'To Be Approved';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($diary_status->created_by);
                    $groupedData[$date]['approved_by']      =  '';

                }
                else{
                    $groupedData[$date]['diary_status']     =  "1";
                    $groupedData[$date]['submit_status']    =  "0";
                    $groupedData[$date]['status']           = 'To Be Approved';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($labour_diary->created_by);
                    $groupedData[$date]['approved_by']      =  '';
                }
                $groupedData[$date]['diary_date']   =  $date;
                $groupedData[$date]['diary_id']     =  $labour_diary->diary_id;


                $groupedData[$date]['labour_hire'] = $labourEntries;
                $labour_neo_count = DiaryLabours::where('diary_date',$date)->where('labour_type',1)->count();
                $labour_hire_count = DiaryLabours::where('diary_date',$date)->where('labour_type',2)->count();
                $plant_count      = DiaryPlants::where('diary_date',$date)->count();
                $material_count   = DiaryMaterials::where('diary_date',$date)->count();
                $subcontractor_count                         = DiarySubcontractors::where('diary_date',$date)->count();
                $forms_count                         = DiaryForms::where('diary_date',$date)->count();
                if($labour_neo_count == 0){
                    $groupedData[$date]['labour_neo'] = [];
                }
                if($labour_hire_count == 0){
                    $groupedData[$date]['labour_hire'] = [];
                } 
                if($plant_count == 0){
                    $groupedData[$date]['plant'] = [];
                }
                if($material_count == 0){
                    $groupedData[$date]['material'] = [];
                }
                if($subcontractor_count == 0){
                    $groupedData[$date]['subcontractor'] = [];
                }
                if($forms_count == 0){
                    $groupedData[$date]['form'] = [];
                }
            }


            foreach ($plants as $date => $plantEntries) {
                $plant_diary                          =  DiaryPlants::where('diary_date',$date)->first();
                $diary_status                         =  DiaryStatus::where('diary_id',$plant_diary->diary_id)->first();
                if(empty($diary_status->comment)){
                    $comment = '';
                }else{
                    $comment = $diary_status->comment;
                }
                if($diary_status && $diary_status->status == 2){
                    $groupedData[$date]['diary_status']     =  "2";
                    $groupedData[$date]['submit_status']    =  "10";
                    $groupedData[$date]['status']           =  'Approved';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($diary_status->created_by);
                    $groupedData[$date]['approved_by']      =  getUserName($diary_status->action_by);
                }
                else if($diary_status && $diary_status->status == 3){
                    $groupedData[$date]['diary_status']     =  "3";
                    $groupedData[$date]['submit_status']    =  "10";
                    $groupedData[$date]['status']           =  'Rejected';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($diary_status->created_by);
                    $groupedData[$date]['approved_by']      =  getUserName($diary_status->action_by);
                }
                else if($diary_status && $diary_status->status == 1){
                    $groupedData[$date]['diary_status']     =  "1";
                    $groupedData[$date]['submit_status']    =  "10";
                    $groupedData[$date]['status']           =  'To Be Approved';
                    $groupedData[$date]['comment']          =  '';
                    $groupedData[$date]['submitted_by']     =  getUserName($diary_status->created_by);
                    $groupedData[$date]['approved_by']      =  '';
                }
                else{
                    $groupedData[$date]['diary_status']     =  "1";
                    $groupedData[$date]['submit_status']    =  "0";
                    $groupedData[$date]['comment']          =  '';
                    $groupedData[$date]['status']           = 'To Be Approved';
                    $groupedData[$date]['submitted_by']     =  getUserName($plant_diary->created_by);
                    $groupedData[$date]['approved_by']      =  '';
                }
                $groupedData[$date]['plant']          =  $plantEntries;
                $groupedData[$date]['diary_id']       =  $plant_diary->diary_id;

                $labour_neo_count                     = DiaryLabours::where('diary_date',$date)->where('labour_type',1)->count();
                $labour_neo_hire_count                = DiaryLabours::where('diary_date',$date)->where('labour_type',2)->count();
                $material_count                       = DiaryMaterials::where('diary_date',$date)->count();
                $subconractor_count                   = DiarySubcontractors::where('diary_date',$date)->count();
                $forms_count                         = DiaryForms::where('diary_date',$date)->count();
                if($labour_neo_count == 0){
                    $groupedData[$date]['labour_neo']   = [];
                }
                if($labour_neo_hire_count == 0){
                    $groupedData[$date]['labour_hire']  = [];
                }
                if($material_count == 0){
                    $groupedData[$date]['material']     = [];
                }
                if($subconractor_count == 0){
                    $groupedData[$date]['subcontractor'] = [];
                }
                if($forms_count == 0){
                    $groupedData[$date]['form'] = [];
                }

            }



            foreach ($materials as $date => $materialEntries) {
                $material_diary = DiaryMaterials::where('diary_date', $date)->first();
                $diary_status = $material_diary ? DiaryStatus::where('diary_id', $material_diary->diary_id)->first() : null;

                if ($diary_status === null || empty($diary_status->comment)) {
                    $comment = '';
                } else {
                    $comment = $diary_status->comment;
                }

                if ($diary_status && $diary_status->status == 2) {
                    $groupedData[$date]['diary_status'] = "2";
                    $groupedData[$date]['submit_status'] = "10";
                    $groupedData[$date]['status'] = 'Approved';
                    $groupedData[$date]['comment'] = $comment;
                    $groupedData[$date]['submitted_by'] = getUserName($diary_status->created_by);
                } elseif ($diary_status && $diary_status->status == 3) {
                    $groupedData[$date]['diary_status'] = "3";
                    $groupedData[$date]['submit_status'] = "10";
                    $groupedData[$date]['comment'] = $comment;
                    $groupedData[$date]['submitted_by'] = getUserName($diary_status->created_by);
                    $groupedData[$date]['status'] = 'Rejected';
                } elseif ($diary_status && $diary_status->status == 1) {
                    $groupedData[$date]['diary_status'] = "1";
                    $groupedData[$date]['submit_status'] = "10";
                    $groupedData[$date]['comment'] = '';
                    $groupedData[$date]['submitted_by'] = getUserName($diary_status->created_by);
                    $groupedData[$date]['status'] = 'To Be Approved';
                } else {
                    $groupedData[$date]['diary_status'] = "1";
                    $groupedData[$date]['submit_status'] = "0";
                    $groupedData[$date]['status'] = 'To Be Approved';
                    $groupedData[$date]['comment'] = '';
                    $groupedData[$date]['submitted_by'] = getUserName($material_diary->created_by);
                }
                $groupedData[$date]['diary_id'] = $material_diary->diary_id;
                $groupedData[$date]['material'] = $materialEntries;

                $plant_count = DiaryPlants::where('diary_date', $date)->count();
                $labour_neo_count = DiaryLabours::where('diary_date', $date)->where('labour_type', 1)->count();
                $labour_neo_hire_count = DiaryLabours::where('diary_date', $date)->where('labour_type', 2)->count();
                $subconractor_count                         = DiarySubcontractors::where('diary_date',$date)->count();
                $forms_count                         = DiaryForms::where('diary_date',$date)->count();
                if ($plant_count == 0) {
                    $groupedData[$date]['plant'] = [];
                }
                if ($labour_neo_count == 0) {
                    $groupedData[$date]['labour_neo'] = [];
                }
                if ($labour_neo_hire_count == 0) {
                    $groupedData[$date]['labour_hire'] = [];
                }
                if($subconractor_count == 0){
                    $groupedData[$date]['subcontractor'] = [];
                }
                if($forms_count == 0){
                    $groupedData[$date]['form'] = [];
                }
            }


            foreach ($subcontractors as $date => $subcontractorEntries) {
                $subcontractor_diary                =  DiarySubcontractors::where('diary_date',$date)->first();
                $diary_status                       =  DiaryStatus::where('diary_id',$subcontractor_diary->diary_id)->first();

                if(!empty($diary_status->comment)){
                    $comment = $diary_status->comment;
                }else{
                    $comment = '';
                }
                if($diary_status && $diary_status->status == 2){
                    $groupedData[$date]['diary_status']     =  "2";
                    $groupedData[$date]['submit_status']    =  "10";
                    $groupedData[$date]['status']           =  'Approved';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($diary_status->created_by);
                    $groupedData[$date]['approved_by']      =  getUserName($diary_status->action_by);

                }
                else if($diary_status && $diary_status->status == 3){
                    $groupedData[$date]['diary_status']     =  "3";
                    $groupedData[$date]['submit_status']    =  "10";
                    $groupedData[$date]['status']           =  'Rejected';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($diary_status->created_by);
                    $groupedData[$date]['approved_by']      =  getUserName($diary_status->action_by);

                }
                else if($diary_status && $diary_status->status == 1){
                    $groupedData[$date]['diary_status']     =  "1";
                    $groupedData[$date]['submit_status']    =  "10";
                    $groupedData[$date]['status']           =  'To Be Approved';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($diary_status->created_by);
                    $groupedData[$date]['approved_by']      =  '';

                }
                else{
                    $groupedData[$date]['diary_status']     =  "1";
                    $groupedData[$date]['submit_status']    =  "0";
                    $groupedData[$date]['status']           =  'To Be Approved';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($subcontractor_diary->created_by);
                    $groupedData[$date]['approved_by']      =  '';

                }
                $groupedData[$date]['diary_date']       =  $date;
                $groupedData[$date]['diary_id']         =  $subcontractor_diary->diary_id;
                $groupedData[$date]['subcontractor']       =  $subcontractorEntries;

                $labour_neo_hire_count                  = DiaryLabours::where('diary_date',$date)->where('labour_type',2)->count();
                $labour_neo_count                  = DiaryLabours::where('diary_date',$date)->where('labour_type',1)->count();
                $plant_count                            = DiaryPlants::where('diary_date',$date)->count();
                $material_count                         = DiaryMaterials::where('diary_date',$date)->count();
                $subconractor_count                         = DiarySubcontractors::where('diary_date',$date)->count();
                $forms_count                         = DiaryForms::where('diary_date',$date)->count();

                if($labour_neo_hire_count == 0){
                    $groupedData[$date]['labour_hire'] = [];
                }
                if($labour_neo_count == 0){
                    $groupedData[$date]['labour_neo'] = [];
                }
                if($plant_count == 0){
                    $groupedData[$date]['plant'] = [];
                }
                if($material_count == 0){
                    $groupedData[$date]['material'] = [];
                }
                if($subconractor_count == 0){
                    $groupedData[$date]['subcontractor'] = [];
                }
                if($forms_count == 0){
                    $groupedData[$date]['form'] = [];
                }

            }

            foreach ($forms as $date => $formEntries) {
                $forms_diary                =  DiaryForms::where('diary_date',$date)->first();
                $diary_status                       =  DiaryStatus::where('diary_id',$forms_diary->diary_id)->first();

                if(!empty($diary_status->comment)){
                    $comment = $diary_status->comment;
                }else{
                    $comment = '';
                }
                if($diary_status && $diary_status->status == 2){
                    $groupedData[$date]['diary_status']     =  "2";
                    $groupedData[$date]['submit_status']    =  "10";
                    $groupedData[$date]['status']           =  'Approved';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($diary_status->created_by);
                    $groupedData[$date]['approved_by']      =  getUserName($diary_status->action_by);

                }
                else if($diary_status && $diary_status->status == 3){
                    $groupedData[$date]['diary_status']     =  "3";
                    $groupedData[$date]['submit_status']    =  "10";
                    $groupedData[$date]['status']           =  'Rejected';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($diary_status->created_by);
                    $groupedData[$date]['approved_by']      =  getUserName($diary_status->action_by);

                }
                else if($diary_status && $diary_status->status == 1){
                    $groupedData[$date]['diary_status']     =  "1";
                    $groupedData[$date]['submit_status']    =  "10";
                    $groupedData[$date]['status']           =  'To Be Approved';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($diary_status->created_by);
                    $groupedData[$date]['approved_by']      =  '';

                }
                else{
                    $groupedData[$date]['diary_status']     =  "1";
                    $groupedData[$date]['submit_status']    =  "0";
                    $groupedData[$date]['status']           =  'To Be Approved';
                    $groupedData[$date]['comment']          =  $comment;
                    $groupedData[$date]['submitted_by']     =  getUserName($forms_diary->created_by);
                    $groupedData[$date]['approved_by']      =  '';

                }
                $groupedData[$date]['diary_date']       =  $date;
                $groupedData[$date]['diary_id']         =  $forms_diary->diary_id;
                $groupedData[$date]['form']       =  $formEntries;

                $labour_neo_hire_count                  = DiaryLabours::where('diary_date',$date)->where('labour_type',2)->count();
                $plant_count                            = DiaryPlants::where('diary_date',$date)->count();
                $material_count                         = DiaryMaterials::where('diary_date',$date)->count();
                $subconractor_count                         = DiarySubcontractors::where('diary_date',$date)->count();
                $forms_count                         = DiaryForms::where('diary_date',$date)->count();

                if($labour_neo_hire_count == 0){
                    $groupedData[$date]['labour_hire'] = [];
                }
                if($labour_neo_count == 0){
                    $groupedData[$date]['labour_neo'] = [];
                }
                if($plant_count == 0){
                    $groupedData[$date]['plant'] = [];
                }
                if($material_count == 0){
                    $groupedData[$date]['material'] = [];
                }
                if($subconractor_count == 0){
                    $groupedData[$date]['subcontractor'] = [];
                }
                 if($forms_count == 0){
                    $groupedData[$date]['form'] = [];
                }

            }

            // Filter out dates with no entries in both "plant" and "labour/material" categories

            return response()->json([
                'status' => true,
                'statusCode' => $this->successStatus,
                'message' => "",
                'data' => array_values($groupedData)
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json([
                'statusCode' => $this->errorStatus,
                'message' => $e->getMessage(),
                'status' => false
            ], $this->errorStatus);
        }
    }

    public function DiaryAssignedList(){
        try{
            $account_list   = getFieldUser([4,7,8]);
            $accountArr     = [];
            if($account_list){
                foreach($account_list as $row){
                    $accountArr[] = [
                        'id'=> $row->id,
                        'name'=> $row->name,
                    ];
                }
            }
            return response()->json([
                'status' => true,
                'statusCode' => $this->successStatus,
                'message' => "",
                'data' => $accountArr

            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function DiaryFinalSave(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'diary_date'  => 'required|date',
                'diary_id'    => 'required',
                'signature'   => 'required:mimes:png,jpg,jpeg',

            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user           = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $role           = $user->roles->first();
            $role_id        = $role->id;

            $date           = $request->diary_date;
            if($request->hasFile('signature')) {
                $fileName                    = time().'_'.$request->signature->getClientOriginalName();
                $path                        = $request->file('signature')->store('public/diary/status');
                $signature                   = basename($path);
            }


            if($role_id == 4 || $role_id == 8 ||  $role_id == 7){
                $data                            =   [
                    'diary_date'          => Carbon::parse($date)->format('Y-m-d'),
                    'diary_id'            => $request->diary_id,
                    'submitted_by'        => Auth::user()->id,
                    'signature'           => $signature ?? '',
                    'created_by'          => Auth::user()->id,
                    'action_by'           => Auth::user()->id,
                    'action_signature'    => $signature ?? '',
                    'status'              => 2,
                 ];
            }else{
                $data                            =   [
                    'diary_date'    => Carbon::parse($date)->format('Y-m-d'),
                    'diary_id'      => $request->diary_id,
                    'submitted_by'  => $request->assigned_to,
                    'signature'     => $signature ?? '',
                    'created_by'    => Auth::user()->id,
                 ];
            }

           $diary       =    DiaryStatus::create($data);

            return response()->json([
                'status' => true,
                'statusCode' => $this->successStatus,
                'message' => "Diary submitted successfully",
                'data' => $diary

            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function DiaryProcessSave(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'diary_date'    => 'required|date',
                'diary_id'      => 'required',
                'status'        => 'required|in:2,3',
                'signature'     => 'required:mimes:png,jpg,jpeg',

            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user           = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $role           = $user->roles->first();
            $role_id        = $role->id;

            $date           = $request->diary_date;
            $status         = $request->status;
            $diary_id       = $request->diary_id;

            if($status == 2){
                $message = 'Diary Approved Successfully';
            }else if($status == 3){
                $message = 'Diary Rejected Successfully';
            }
            $diary      = DiaryStatus::where(['diary_date'=>$date,'diary_id'=>$diary_id])->first();
            if($diary){

                if($request->hasFile('signature')) {
                    $fileName                    = time().'_'.$request->signature->getClientOriginalName();
                    $path                        = $request->file('signature')->store('public/diary/status');
                    $signature                   = basename($path);
                }
                if($role_id == 4 || $role_id == 8 ||  $role_id == 7){
                    $data                            =   [
                        'action_by'           => Auth::user()->id,
                        'action_signature'    => $signature ?? '',
                        'status'              => $status,
                    ];
                }

                $diary      =  DiaryStatus::where(['diary_date'=>$date,'diary_id'=>$diary_id,'status'=>1])->first();
                if($diary){
                    $diary->update($data);
                }else{
                    $diary = DiaryStatus::where(['diary_date' => $date, 'diary_id' => $diary_id])->latest()->first();
                    if($diary->status == 2){
                        $status = 'Approved';
                    }else if($diary->status == 3){
                        $status = 'Rejected';
                    }
                    return $this->notAcceptable(__('Diary is already '.$status));
                }
            }



            return response()->json([
                'status' => true,
                'statusCode' => $this->successStatus,
                'message' => $message,
                'data' => []

            ], $this->successStatus);



        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }



     #@==== Update Diary Form ====@#
    public function submitDiaryForm(Request $request){
        try{
            $validator = Validator::make($request->all(), [


            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if($request->hasFile('prestart_meeting')) {
                $fileName                    = time().'_'.$request->prestart_meeting->getClientOriginalName();
                $path                        = $request->file('prestart_meeting')->store('public/diary/form');
                $prestart_meeting                 = basename($path);
            }

            if($request->hasFile('staff_indications')) {
                $fileName                    = time().'_'.$request->staff_indications->getClientOriginalName();
                $path                        = $request->file('staff_indications')->store('public/diary/form');
                $staff_indications                 = basename($path);
            }

            if($request->hasFile('toolbox_meeting')) {
                $fileName                    = time().'_'.$request->toolbox_meeting->getClientOriginalName();
                $path                        = $request->file('toolbox_meeting')->store('public/diary/form');
                $toolbox_meeting                 = basename($path);
            }

            if($request->hasFile('site_audit')) {
                $fileName                    = time().'_'.$request->site_audit->getClientOriginalName();
                $path                        = $request->file('site_audit')->store('public/diary/form');
                $site_audit                 = basename($path);
            }

            if($request->hasFile('plant_movement_record')) {
                $fileName                    = time().'_'.$request->plant_movement_record->getClientOriginalName();
                $path                        = $request->file('plant_movement_record')->store('public/diary/form');
                $plant_movement_record                 = basename($path);
            }

            if($request->hasFile('weekly_site_inspection')) {
                $fileName                    = time().'_'.$request->weekly_site_inspection->getClientOriginalName();
                $path                        = $request->file('weekly_site_inspection')->store('public/diary/form');
                $weekly_site_inspection                 = basename($path);
            }

            if($request->hasFile('incident_reports')) {
                $fileName                    = time().'_'.$request->incident_reports->getClientOriginalName();
                $path                        = $request->file('incident_reports')->store('public/diary/form');
                $incident_reports                 = basename($path);
            }

            $data  = [
                'diary_date'=>$request->diary_date,
                'diary_id'=>$request->diary_id,
                'submitted_by'=>$user->id,
                'created_by'=>$user->id,
                'number_of_personals'     =>  $request->number_of_personnel,
                'prestart_meeting'        =>  $prestart_meeting ?? '',
                'staff_inductions'       =>  $staff_indications ?? '',
                'toolbox_meeting'        =>  $toolbox_meeting ?? '',
                'site_audit'         =>  $site_audit ?? '',
                'plant_movement_report'           =>  $plant_movement_record ?? '',
                'weekly_site_inspection'         =>  $weekly_site_inspection ?? '',
                'incident_reports'            =>  $incident_reports ?? '',
                'visitor_name'=>$request->visitor_name,
                'visitor_organisation'=>$request->organisation,
                'visitor_time_in'=>$request->visitor_time_in,
                'visitor_time_out'=>$request->visitor_time_out,
                'variations'=>$request->variations,
                'summary_of_day'=>$request->summary,
                'other_comment'=>$request->other_comment,
                'weather_conditions'=>$request->weather_conditions,
            ];

            DiaryForms::create($data);
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "Form submitted successfully",
            ], $this->successStatus);

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    #@==== Get Product list ====@#
    public function productList(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'category_id'    => 'required',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }

            $allProducts=DiaryProducts::select('id','name')->where('category_id',$request->category_id)->get();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "Form submitted successfully",
                'data'          =>$allProducts,
            ], $this->successStatus);
            }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    #@==== Get Product list ====@#
    public function productCategoryList(){
        try{
            $getCategory=DiaryProductCategories::select('id','name')->get();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "Form submitted successfully",
                'data'          =>$getCategory,
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    #@==== create diary subcontractors ====@#
    public function submitDiarySubcontractor(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'diaryData'     => 'required',
                'diary_date'    => 'required|date',
                'diary_id'      => 'required',

            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }

            $diary_date           = $request->diary_date;
             // print_r($date);die;
            if(isset($request->diaryData) && !empty($request->diaryData)){
                $diaryData  = json_decode($request->diaryData,true); 
                if(is_array($diaryData) && count($diaryData) > 0){                    
                    foreach ($diaryData as $key => $row) {
                        $subcontractorId=$row['subcontractor']['id'];
                        $asset_id=$row['assetId'];
                      

                            $data           = [
                                    'subcontractor_id'   => $subcontractorId ?? '',                               
                                    'assets_id'   => $asset_id ?? '',
                                    'work_type'  => $row['work_type']['id'],
                                    'unit'       => $row['unit']['id'] ?? '',
                                    'docket'    =>  $row['docket'],                        
                                    'submitted_by'=>$user->id,
                                    'created_by'    => $user->id,
                                    'notes'         => $request->notes ?? '',
                                    'diary_date'     =>Carbon::parse($diary_date)->format('Y-m-d'),
                                    'diary_id'      => $request->diary_id ?? '',
                                    'status'        => 1,   
                            ];
                        
                    $diary              = DiarySubcontractors::create($data);
                            if(isset($row['code'])){
                                $code_id    =   $row['code']['project_id'];
                                $qty        =   $row['qty'];
                                $data1      =   [
                                                    'code_id'   =>  $code_id,
                                                    'qty'       =>  $qty,
                                                    'sid'       =>  $diary->id
                                                ];
                                DiarySubcontractorCodes::create($data1);
                            }

                     }

            }

                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => "Subcontractor Diary Added successfully",
                   
                ], $this->successStatus);

            }
        }catch (\Exception $e) {           
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }

    }

}
