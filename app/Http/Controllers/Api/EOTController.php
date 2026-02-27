<?php



namespace App\Http\Controllers\Api;



use Illuminate\Http\Request;

use App\Http\Controllers\Api\BaseController as BaseController;

use App\Models\{User,Clients,Projects,ExtensionTime,Variation,VariationValues};

use App\Http\Traits\{ClientTrait, UserTrait,ProjectTrait};

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Carbon;

use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Str;

use Maatwebsite\Excel\Facades\Excel;

use App\Imports\PricingSchedule;

use Illuminate\Validation\Rule;

use App\Exports\EotExport;

use DB;

use Validator;



class EOTController extends BaseController

{



    public $successStatus   = 200;

    public $errorValidation = 404;

    public $errorStatus     = 400;

    /**

     * User get manager list form

     *

     * @return \Illuminate\Http\Response

     */

    

    public function AddEot(Request $request){

        try{

            $validator = Validator::make($request->all(), [

                'project_id'                          => 'required|exists:projects,id',

                'eot_id'                              => 'nullable|exists:extension_of_time,id',

                'principal'                           => 'required',

                'case_of_delay'                       => 'required',

                'number_of_day'                       => 'required',

                'original_date_practical_completion'  => 'required|date',

                'revised_date_practical_completion'   => 'required|date',

            ]);



            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }



                $user           =  Auth::user();
                if(!$user){
                    return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
                }
                $project        =  Projects::where(['id'=>$request->project_id,'user_id'=>$user->id])->first();

                if($project){

                    $data       =   [

                                        'project_id'                         =>  $project->id,

                                        'principal'                          =>  $request->principal,

                                        'neo_eot_no'                         =>  getNeoVarNumber($project->project_number),

                                        'case_of_delay'                      =>  $request->case_of_delay,

                                        'number_of_day'                      =>  $request->number_of_day,

                                        'original_date_practical_completion' =>  \Carbon\Carbon::parse($request->original_date_practical_completion)->format('Y-m-d'),

                                        'revised_date_practical_completion'  =>  \Carbon\Carbon::parse($request->revised_date_practical_completion)->format('Y-m-d'),

                                        'is_variation'                       =>  $request->is_variation,

                                        'variation_no'                       =>  $request->variation_no ?? '',

                                        'created_by'                         =>  $user->id,

                                    ];



                    if(isset($request->eot_id) && !empty($request->eot_id)){

                        $eot        =  ExtensionTime::where('id',$request->eot_id)->first();

                        if($eot){

                            $eot->update($data);

                            $message = 'EOT Updated Successfully';

                        }else{

                            $eot     =  ExtensionTime::create($data);

                            $message = 'EOT Added Successfully';

                        }

                    }else{

                        $eot         =  ExtensionTime::create($data);

                        $message     = 'EOT Added Successfully';

                    }

                    

                    if($eot){

                        if($request->hasFile('upload_signature')) {

                            $fileName                    = time().'_'.$request->upload_signature->getClientOriginalName();

                            $path                        = $request->file('upload_signature')->store('public/eot/'.$id);

                            $user_signature              = basename($path);

                        }

                        $status     =  1;

                        $data       =   [

                                            'name'                          =>  $request->name,

                                            'title'                         =>  $request->title,

                                            'user_signature'                =>  $user_signature ?? '',

                                            'client_representative'         =>  $request->eot_client_representative,

                                            'signed'                        =>  $request->signed,

                                            'status'                        =>  $status,

                                            'step'                          =>  2

                                        ];

                        $eot->update($data);

                    }



                    return response()->json([

                        'status'       => true,

                        'statusCode'   => $this->successStatus,

                        'message'      => __($message),

                        'data'         => $eot

                    ], $this->successStatus);



                }

            else {

                return $this->notAcceptable(__('Invalid project id'));

            }

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



    public function getEotFields(Request $request){

        try{

            $validator = Validator::make($request->all(), [

                'project_id'  => 'required|exists:projects,id',

            ]);



            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }

            $responseData =  null;

            $user         =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $project      =  Projects::with('client','pricing_schedules','assign_codes','materials')->where(['user_id'=>$user->id,'id'=>$request->project_id])->first();

            if($project){

                if($project->project_region == 1){

                    $project_region = 'Metro & Hills';

                } else if($project->project_region == 2){

                    $project_region = 'North';

                }else if($project->project_region == 3){

                    $project_region = 'South';

                }else if($project->project_region == 4){

                    $project_region = 'Regional';

                }

                $responseData = [

                                    'project_number'            =>  $project->project_number,

                                    'project_region'            =>  $project_region,

                                    'client_representative'     =>  $project->client_representative,

                                    'neo_eot_no'                =>  getNeoVarNumber($project->project_number),

                                    'contract_no'               =>  $project->contract_number,

                                    'variations'                =>  Variation::where(['project_id'=>$project->id])->orderBy('id', 'desc')->get(),

                                ];



                return response()->json([

                    'status'       => true,

                    'statusCode'   => $this->successStatus,

                    'message'      => __("EOT Detail"),

                    'data'         => $responseData

                ], $this->successStatus);

            }else {

                return $this->notAcceptable(__('Invalid project id'));

            }



        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



    public function EotList(Request $request){

        try{

            $validator = Validator::make($request->all(), [

                'project_id'  => 'required|exists:projects,id',

            ]);



            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }

            $responseData =  null;

            $user         =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $project      =  Projects::with('client','pricing_schedules','assign_codes','materials')->where(['user_id'=>$user->id,'id'=>$request->project_id])->first();



            if($project){



                $eot = ExtensionTime::where('project_id',$project->id)

                ->where('created_by',$user->id)

                ->where('project_id',$project->id)

                ->orderBy('id', 'desc')

                ->get();

                return response()->json([

                    'status'       => true,

                    'statusCode'   => $this->successStatus,

                    'message'      => __("EOT list"),

                    'data'         => $eot

                ], $this->successStatus);

            }else {

                return $this->notAcceptable(__('Invalid project id'));

            }

            

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }

    



    public function DownloadEOT(Request $request){



        try{

            $validator = Validator::make($request->all(), [

                'project_id'  => 'required|exists:projects,id',

            ]);



            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }

            $user         =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $project      =  Projects::find($request->project_id);

            if (!$project) {

                return $this->notAcceptable(__('Invalid project id'));

            }



            $count     =  ExtensionTime::where(['project_id'=>$project->id,'created_by'=>$user->id])->count();

            if($count > 0){

                $eot       =  ExtensionTime::where(['project_id'=>$project->id,'created_by'=>$user->id])->get();

                $fileName  =  $project->project_number.'_eot' . '.xlsx';

                Excel::store(new EotExport($eot), 'public/eot/excel/'.$fileName);

                $fileName           = 'eot/excel/' . $fileName;

                $url                = Storage::url($fileName);

                $downloadUrl        =  url($url);;

                $responseData       = ['eot_export_url'=>$downloadUrl];

                return response()->json([

                    'status'       => true,

                    'statusCode'   => $this->successStatus,

                    'message'      => __("EOT download"),

                    'data'         => $responseData

                ], $this->successStatus);



            }else{

                return $this->notAcceptable(__('No Record Found!'));

            }

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }

    



}