<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\{Assets,AssetDocuments,PlantTypes,PlantCapacities,SupplierCategories,Units};
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AssetExport;
use Carbon\Carbon;
use App\Http\Traits\{AssetConfigurationTrait};

class AssetController extends Controller
{
    use AssetConfigurationTrait;
    public function index(){
        $count =  Assets::count();
        return view('admin.asset.index',compact('count'));
    }

    public function create(){
        $asset_types      = PlantTypes::get();
        $suppliers        = SupplierCategories::get();
        $units            = Units::where('type',2)->get();
        return view('admin.asset.create',compact('asset_types','suppliers','units'));
    }

    public function AssetDataTable(Request $request){
        $columns = array(
            0 =>'asset_type',
            1 =>'asset_capacity',
            2 =>'id',
            3 =>'year_of_manufacture',
            4 =>'make_of_asset',
            5 =>'model_of_asset',
            6 =>'asset_name',
            // 3 =>'asset_number',
            // 4 =>'supplier',
            7 =>'registration_number',
            8 => 'registration_expiry_date',
            9 =>'unit',
            10 =>'rate',
            11 =>'action'
        );
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = $columns[$request->input('order.0.column')];
        $dir              = $request->input('order.0.dir');
        $count            = Assets::with('type','capacity','supplier_cat','units');
        $assets           = Assets::with('type','capacity','supplier_cat','units');
        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $assets->where(function ($q) use ($search) {
                $q->where('asset_code', 'LIKE', "%{$search}%")
                ->orWhere('year_of_manufacture', 'LIKE', "%{$search}%")
                ->orWhere('make_of_asset', 'LIKE', "%{$search}%")
                ->orWhere('model_of_asset', 'LIKE', "%{$search}%")
                ->orWhere('asset_name', 'LIKE', "%{$search}%")
                ->orWhere('registration_number', 'LIKE', "%{$search}%")
                ->orWhere('registration_expiry_date', 'LIKE', "%{$search}%")
                ->orWhere('rate', 'LIKE', "%{$search}%")
                ->orWhereHas('type', function ($type) use ($search) {
                    $type->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('capacity', function ($cap) use ($search) {
                    $cap->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('units', function ($unit) use ($search) {
                    $unit->where('name', 'LIKE', "%{$search}%");
                });
            });
        }
        $totalData              = $count->count();
        $totalFiltered          = $count->count();
        $assets                 = $assets->offset($start)
        ->orderBy($order,$dir)
        ->limit($limit)->get();
        $data = array();
        if(!empty($assets)){
            $i = 0;
            foreach ($assets as $row){
                $i++;
                $route_url                                      =   route('admin.asset.edit',[$row->id]);
                $edit_url                                       =  "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Asset'> <i class='fa-solid fa-pencil'></i></a>";
                $nestedData['asset_type']                       =   $row->type->name ?? '';
                $nestedData['asset_capacity']                   =   $row->capacity->name ?? '';
                $nestedData['asset_code']                       =   $row->asset_code;
                $nestedData['year_of_manufacture']              =   $row->year_of_manufacture;                
                $nestedData['make_of_asset']                    =   $row->make_of_asset;
                $nestedData['model_of_asset']                   =   $row->model_of_asset;
                $nestedData['asset_name']                       =   $row->asset_name;
                // $nestedData['asset_number']                  =   $row->asset_number;
                // $nestedData['supplier']                      =   $row->supplier_cat->name ?? '';
                $nestedData['registration_number']              =   $row->registration_number;
                $nestedData['registration_expiry_date']         = $row->registration_expiry_date ? Carbon::parse($row->registration_expiry_date)->format('d-m-Y') : '';
                $nestedData['unit']                             =   $row->units->name ?? '';
                $nestedData['rate']                             =   '$'.$row->rate;
                $nestedData['action']                           =   $edit_url;
                $data[]                                         =   $nestedData;
            }
        }
        $json_data  = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );
        return json_encode($json_data,true);
    }

    public function store(Request $request){
        $this->validate($request, [
            'asset_type'                => 'required|exists:plant_types,id',
            'asset_capacity'            => 'required|exists:plant_capacities,id',
            // 'asset_number'              => 'required|unique:assets,asset_number',
            'asset_name'                => 'required',
            // 'supplier'                  => 'required|exists:supplier_categories,id',
            'asset_code'                => 'required|unique:assets,asset_code',
            'registration_number'       => 'required|unique:assets,registration_number',
            'registration_expiry_date'  => 'required|date',
            'make_of_asset'             => 'required',
            'model_of_asset'            => 'required',
            // 'unit'                      => 'required|exists:units,id',
            // 'rate'                      => 'required',
            'supporting_document[]'     => 'mimes:jpeg,png,jpg,pdf,doc,docx',
        ]);
        $data = [
            'asset_type'                => $request->asset_type,
            'asset_capacity'            => $request->asset_capacity,
            'asset_code'                => $request->asset_code,
            // 'asset_number'              => $request->asset_number,
            'year_of_manufacture'       => $request->year_of_manufacture,
            'make_of_asset'             => $request->make_of_asset,
            'model_of_asset'            => $request->model_of_asset,
            'asset_name'                => $request->asset_name,
            // 'supplier'                  => $request->supplier,
            'registration_number'       => $request->registration_number,
            'registration_expiry_date'  => ($request->registration_expiry_date ? \Carbon\Carbon::parse($request->registration_expiry_date)->format('Y-m-d') : ''),
            'unit'                      => $request->unit,
            'rate'                      => $request->rate,
            'asset_description'         => $request->asset_description ?? '',
            'created_by'                => Auth::user()->id,
        ];
        $asset = Assets::create($data);
        if($request->hasFile('supporting_document') && count($request->supporting_document) > 0) {
            foreach ($request->supporting_document as $key => $file) {
                $fileName                    = time().'_'.$file->getClientOriginalName();
                $path                        = $file->store('public/asset/documents');
                $attachment                  = basename($path);
                $name                        = $file->getClientOriginalName();
                $extension                   = $file->extension();
                if(in_array($extension,['jpg','jpeg','png'])){
                    $type   = 1;
                }else{
                    $type   = 2;
                }
                $data = [
                    'aid'           =>  $asset->id,
                    'name'          =>  $name,
                    'file_path'     =>  $attachment,
                    'file_extension'=>  $extension,
                    'type'          =>  $type,
                ];
                AssetDocuments::create($data);
            }
        }
        if($asset){
            $response  = ['success'=>true,'message'=>'Asset Added Successfully','url'=>route('admin.asset.list')];
        }else{
            $response  = ['success'=>false,'message'=>'Oops Something went wrong'];
        }
        return $response;
    }

    public function edit($id){
        $asset = Assets::with('documents','type')->find($id);
        if($asset){
            $asset_types      = PlantTypes::get();
            $suppliers        = SupplierCategories::get();
            $units            = Units::where('type',2)->get();
            $asset_capacities = PlantCapacities::where('plant_type_id',$asset->asset_type)->get();
            return view('admin.asset.edit',compact('asset','asset_types','suppliers','units','asset_capacities'));
        }
        else{
            abort(401, "Asset not found");
        }
    }

    public function DeleteDocument(Request $request,$id){
        $document  = AssetDocuments::find($id);
        if($document){
            $file = 'asset/documents'.'/'.$document->file_path;
            Storage::disk('public')->delete($file);
            $document->delete();
            $response = ['success'=>true,'message'=>'Document delete successfully.'];
        }else{
            $response = ['success'=>false,'message'=>'Oops Something went wrong.'];
        }
        return $response;
    }

    public function update(Request $request,$id){
        $this->validate($request, [
            'asset_type'                => 'required|exists:plant_types,id',
            'asset_capacity'            => 'required|exists:plant_capacities,id',
            // 'asset_number'              => "required|unique:assets,asset_number,{$id}",
            'asset_name'                => 'required',
            // 'supplier'                  => 'required|exists:supplier_categories,id',
            'asset_code'                => "required|unique:assets,asset_code,{$id}",
            'registration_number'       => "required|unique:assets,registration_number,{$id}",
            'registration_expiry_date'  => 'required|date',
            'make_of_asset'             => 'required',
            'model_of_asset'            => 'required',
            // 'unit'                      => 'required|exists:units,id',
            // 'rate'                      => 'required',
        ]);
        $asset = Assets::find($id);
        if($asset){
            $data = [
                'asset_type'                => $request->asset_type,
                'asset_capacity'            => $request->asset_capacity,
                // 'asset_number'              => $request->asset_number,
                'asset_name'                => $request->asset_name,
                'asset_code'                => $request->asset_code,
                // 'supplier'                  => $request->supplier,
                'registration_number'       => $request->registration_number,
                'registration_expiry_date'  => ($request->registration_expiry_date ? \Carbon\Carbon::parse($request->registration_expiry_date)->format('Y-m-d') : ''),
                'make_of_asset'             => $request->make_of_asset,
                'model_of_asset'            => $request->model_of_asset,
                'unit'                      => $request->unit,
                'rate'                      => $request->rate,
                'year_of_manufacture'       => $request->year_of_manufacture,
                'asset_description'         => $request->asset_description ?? '',
                'updated_by'                => Auth::user()->id,
            ];
            $asset->update($data);
            if($request->hasFile('supporting_document') && count($request->supporting_document) > 0) {
                foreach ($request->supporting_document as $key => $file) {
                    $fileName                    = time().'_'.$file->getClientOriginalName();
                    $path                        = $file->store('public/asset/documents');
                    $attachment                  = basename($path);
                    $name                        = $file->getClientOriginalName();
                    $extension                   = $file->extension();
                    if(in_array($extension,['jpg','jpeg','png'])){
                        $type   = 1;
                    }else{
                        $type   = 2;
                    }
                    $data = [
                        'aid'           =>  $asset->id,
                        'name'          =>  $name,
                        'file_path'     =>  $attachment,
                        'file_extension'=>  $extension,
                        'type'          =>  $type,
                    ];
                    AssetDocuments::create($data);
                }
            }
            if($asset){
                $response  = ['success'=>true,'message'=>'Asset Updated Successfully','url'=>route('admin.asset.list')];
            }else{
                $response  = ['success'=>false,'message'=>'Oops Something went wrong'];
            }
        }else{
            $response  = ['success'=>false,'message'=>'Asset not found'];
        }
        return $response;
    }

    public function DownloadAsset(){
        $asset = Assets::with('type', 'capacity', 'supplier_cat', 'units')
               ->orderBy('id', 'desc')
               ->get();
        if (!$asset) {
            abort(401, "Asset not found");
        }
        $fileName   = 'asset_data' . '.xlsx';
        return Excel::download(new AssetExport($asset), $fileName);
    }

    public function configuration(){
        $asset_type_count = AssetTypes::count();
        if($asset_type_count == 0){
            $asset_type_count = 1;
        }
        return view('admin.configuration.asset.index',compact('asset_type_count'));
    }

    public function AssetTypeList(Request $request){
        return $this->getAssetTypeDatatable($request);
    }

    public function AssetTypeSave(Request $request,$id =null){
        return $this->SaveAssetType($request,$id);
    }

    public function AssetTypeEdit(Request $request,$id =null){
        return $this->EditAssetType($request,$id);
    }

    public function AssetTypeDelete(Request $request,$id){
        return $this->DeleteAssetType($request,$id);
    }

    public function getCapacityList(Request $request){
        $asset_type_id    = $request->asset_type_id;
        $capacities       = PlantCapacities::where('plant_type_id',$asset_type_id)->get();
        if($capacities){
            return response()->json(['success'=>true,'capacities'=>$capacities]);
        }
    }
}

