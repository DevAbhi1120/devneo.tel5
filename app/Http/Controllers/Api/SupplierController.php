<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController as BaseController;
use App\Models\{User, Supplier, SupplierCategories};
use App\Http\Traits\{SupplierConfigurationTrait};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PricingSchedule;
use Illuminate\Validation\Rule;
use App\Exports\SupplierExport;
use DB;
use Validator;

class SupplierController extends BaseController
{
    use SupplierConfigurationTrait;

    public $successStatus = 200;
    public $errorValidation = 404;
    public $errorStatus = 400;
    /**
     * User get manager list form
     *
     * @return \Illuminate\Http\Response
     */

    public function SaveSupplier(Request $request)
    {
        try {

            if (empty($request->supplier_id)) {

                $validator = Validator::make($request->all(), [
                    'supplier_id' => 'nullable|exists:supplier,id',
                    'supplier_category' => 'required',
                    'supplier_name' => 'required',
                    'supplier_email' => 'required|email|unique:supplier,supplier_email',
                    'supplier_phone' => 'required|min:9|max:9',
                    'supplier_address' => 'required',
                    'supplier_abn' => 'required|min:11|max:11|unique:supplier,supplier_abn',
                    'supplier_bank_name' => 'required',
                    'supplier_bsb_no' => 'required|min:6|max:6|unique:supplier,supplier_bsb_no',
                    'supplier_account_number' => 'required|unique:supplier,supplier_account_number',
                    'supplier_branch' => 'required',
                    'supplier_account_name' => 'required',
                    'supplier_bank_email' => 'nullable|email|unique:supplier,supplier_bank_email',
                    'payment_terms' => 'required',
                ]);
            } else {
                $id = $request->supplier_id;
                $validator = Validator::make($request->all(), [
                    'supplier_category' => 'required',
                    'supplier_name' => 'required',
                    'supplier_email' => "required|email|unique:supplier,supplier_email,{$id}",
                    'supplier_phone' => 'required|min:9|max:9',
                    'supplier_address' => 'required',
                    'supplier_abn' => "required|min:11|max:11|unique:supplier,supplier_abn,{$id}",
                    'supplier_bank_name' => 'required',
                    'supplier_bsb_no' => "required|min:6|max:6|unique:supplier,supplier_bsb_no,{$id}",
                    'supplier_account_number' => "required|unique:supplier,supplier_account_number,{$id}",
                    'supplier_branch' => 'required',
                    'supplier_account_name' => 'required',
                    'supplier_bank_email' => "nullable|email|unique:supplier,supplier_bank_email,{$id}",
                    'payment_terms' => 'required',
                ]);
            }

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user = Auth::user();
            $data = [
                'supplier_category' => $request->supplier_category,
                'supplier_name' => $request->supplier_name,
                'supplier_email' => $request->supplier_email,
                'supplier_phone' => $request->supplier_phone,
                'supplier_address' => $request->supplier_address,
                'supplier_abn' => $request->supplier_abn,
                'supplier_bank_name' => $request->supplier_bank_name,
                'supplier_bsb_no' => $request->supplier_bsb_no,
                'supplier_account_number' => $request->supplier_account_number,
                'supplier_branch' => $request->supplier_branch,
                'supplier_account_name' => $request->supplier_account_name,
                'supplier_bank_email' => $request->supplier_bank_email ?? '',
                'payment_terms' => $request->payment_terms,
                'created_by' => $user->id,
            ];
            if (isset($request->supplier_id) && !empty($request->supplier_id)) {
                $supplier = Supplier::find($request->supplier_id);
                if ($supplier) {
                    $supplier->update($data);
                    $message = 'Supplier Updated Successfully';
                } else {
                    return $this->notAcceptable(__('Invalid supplier id'));
                }

            } else {
                $supplier = Supplier::create($data);
                $message = 'Supplier Added Successfully';
            }

            return response()->json([
                'status' => true,
                'statusCode' => $this->successStatus,
                'message' => __($message),
                'data' => $supplier
            ], $this->successStatus);


        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getSupplierCategoryList(Request $request)
    {
        try {
            $user = Auth::user();
            $category = SupplierCategories::orderBy('id', 'desc')->get();
            if ($category) {
                return response()->json([
                    'status' => true,
                    'statusCode' => $this->successStatus,
                    'message' => __("Supplier category list"),
                    'data' => $category
                ], $this->successStatus);
            } else {
                return $this->notAcceptable(__('No record found'));
            }
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function getSupplierList(Request $request)
    {
        try {
            $user = Auth::user();
            $supplier = Supplier::where('created_by', $user->id)->orderBy('id', 'desc')->get();
            if ($supplier) {
                return response()->json([
                    'status' => true,
                    'statusCode' => $this->successStatus,
                    'message' => __("Supplier list"),
                    'data' => $supplier
                ], $this->successStatus);
            } else {
                return $this->notAcceptable(__('No supplier found'));
            }
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function DownloadSupplier()
    {
        try {
            $user = Auth::user();
            $supplier = Supplier::where(['created_by' => $user->id])->get();
            if (!$supplier) {
                return $this->notAcceptable(__('No supplier found'));
            }
            $fileName = time() . '_supplier' . '.xlsx';
            Excel::store(new SupplierExport($supplier), 'public/supplier/excel/' . $fileName);
            $fileName = 'supplier/excel/' . $fileName;
            $url = Storage::url($fileName);
            $downloadUrl = url($url);
            ;
            $responseData = ['supplier_export_url' => $downloadUrl];
            return response()->json([
                'status' => true,
                'statusCode' => $this->successStatus,
                'message' => __("Supplier download"),
                'data' => $responseData
            ], $this->successStatus);

        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }


}