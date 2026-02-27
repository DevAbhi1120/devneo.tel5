<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController as BaseController;
use App\Models\{Clients};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use DateTime;
use Validator;
use Hash;


class ClientController extends BaseController
{
    public $successStatus   = 200;
    public $errorValidation = 404;
    public $errorStatus     = 400;
    /**
     * User get manager list form
     *
     * @return \Illuminate\Http\Response
     */



    public function AddNewClient(Request $request){
        
        try{
            $validator = Validator::make($request->all(), [
                'client_name'            => 'required',
                'client_abn'             => 'required|numeric|digits:11|unique:clients,client_abn',
                'client_phone'           => 'required|numeric|digits:9|unique:clients,client_phone',
                'client_representative'  => 'required|string',
                'client_rep_email'       => 'required|email|unique:clients,client_rep_email',
                'client_account_email'   => 'required|email|unique:clients,client_account_email',
                'client_terms'           => 'required',
                'client_address'         => 'required',
                'client_logo'            => 'required:mimes:png,jpg,jpeg',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user                       =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if($request->hasFile('client_logo')) {
                $fileName                    = time().'_'.$request->client_logo->getClientOriginalName();
                $path                        = $request->file('client_logo')->store('public/client_logo');
                $client_logo                 = basename($path);
            }
            $data                            = [
                                                    'client_name'           =>  Str::title($request->client_name),
                                                    'client_abn'            =>  $request->client_abn,
                                                    'client_phone'          =>  $request->client_phone,
                                                    'client_representative' =>  Str::title($request->client_representative),
                                                    'client_rep_email'      =>  $request->client_rep_email,
                                                    'client_account_email'  =>  $request->client_account_email,
                                                    'client_terms'          =>  $request->client_terms,
                                                    'client_address'        =>  $request->client_address,
                                                    'client_logo'           =>  $client_logo ?? '',
                                                    'internal_note'         =>  $request->internal_note ?? '',
                                                    'created_by'            =>  $user->id,
                                                    'updated_by'            =>  $user->id,
                                                ];
            $client                 = Clients::create($data);
            $fileName               = 'client_logo/'. $client->client_logo;
            $url                    = Storage::url($fileName);
            $url                    = url($url);
            $client->client_logo    = $url;

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Client added successfully"),
                'data'         => $client
            ], $this->successStatus);

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }




}
