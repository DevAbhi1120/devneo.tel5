<?php



namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Session;

use Illuminate\Support\Facades\Storage;

use App\Models\{User,Assets,AssetDocuments,PlantTypes,PlantCapacities,SupplierCategories,Units};

use Maatwebsite\Excel\Facades\Excel;

use App\Exports\AssetExport;

use Carbon\Carbon;





class AssetController extends Controller
{
    public function index(){

        $count =  Assets::where('created_by',Auth::user()->id)->count();

        return view('manager.asset.index',compact('count'));

    }

    public function create(){

        $asset_types      = PlantTypes::get();

        $suppliers        = SupplierCategories::get();

        $units            = Units::where('type',2)->get();

        return view('manager.asset.create',compact('asset_types','suppliers','units'));

    }

    public function getCapacityList(Request $request){

        $asset_type_id    = $request->asset_type_id;

        $capacities       = PlantCapacities::where('plant_type_id',$asset_type_id)->get();

        if($capacities){

            return response()->json(['success'=>true,'capacities'=>$capacities]);

        }

    }

    public function AssetDataTable(Request $request){

        $columns        =       array(

                                    0 =>'asset_type',

                                    1 =>'asset_capacity',

                                    2 =>'asset_code',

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



        /*if(!empty($request->input('columns.1.search.value'))){

            $search          =   $request->input('columns.1.search.value');

            if(!empty($search)){

                $receipt_date =  \Carbon\Carbon::parse($search)->format('Y-m-d');

                $receipts->whereDate('receipt_date', $receipt_date);

                $count->whereDate('receipt_date', $receipt_date);

            }

        }



        if(!empty($request->input('columns.2.search.value'))){

            $search          =   $request->input('columns.2.search.value');

            if(!empty($search)){

                $receipts->where('recept_type', $search);

                $count->where('recept_type', $search);

            }

        }



        if(!empty($request->input('columns.3.search.value'))){

            $search          =   $request->input('columns.3.search.value');

            if(!empty($search)){

                $receipts->whereHas('user', function ($query) use ($search) {

                    $query->where('name', 'like', "%$search%");

                });

                $count->whereHas('user', function ($query) use ($search) {

                    $query->where('name', 'like', "%$search%");

                });

            }

        }



        if(!empty($request->input('columns.4.search.value'))){

            $search          =   $request->input('columns.4.search.value');

            if(!empty($search)){

                $receipts->where('status', $search);

                $count->where('status', $search);

            }

        }

        */

        //dd($totalData->count());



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

                $route_url                                      =   route('manager.asset.edit',[$row->id]);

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

                $nestedData['registration_expiry_date']         = $row->registration_expiry_date;

                $nestedData['unit']                             =   $row->units->name ?? '';

                $nestedData['rate']                             =   $row->rate;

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

    // public function AssetDataTable(Request $request){

    //     $columns        =       array( 

    //         0 =>'asset_type', 

    //         1 =>'asset_capacity', 

    //         2 =>'asset_name', 

    //         3 =>'asset_number', 

    //         4 =>'asset_code', 

    //         5 =>'supplier', 

    //         6 =>'registration_number', 

    //         7 =>'make_of_asset', 

    //         8 =>'model_of_asset', 

    //         9 =>'unit', 

    //         10 =>'rate', 

    //         11 =>'action' 

    //     );

    //     $limit            = $request->input('length');

    //     $start            = $request->input('start');

    //     $order            = $columns[$request->input('order.0.column')];

    //     $dir              = $request->input('order.0.dir');



    //     $count            = Assets::with('type','capacity','supplier_cat','units')->where('created_by',Auth::user()->id);

    //     $assets           = Assets::with('type','capacity','supplier_cat','units')->where('created_by',Auth::user()->id);



    //     /*if(!empty($request->input('columns.1.search.value'))){  

    //         $search          =   $request->input('columns.1.search.value');

    //         if(!empty($search)){

    //             $receipt_date =  \Carbon\Carbon::parse($search)->format('Y-m-d');

    //             $receipts->whereDate('receipt_date', $receipt_date);

    //             $count->whereDate('receipt_date', $receipt_date);

    //         }

    //     }



    //     if(!empty($request->input('columns.2.search.value'))){  

    //         $search          =   $request->input('columns.2.search.value');

    //         if(!empty($search)){

    //             $receipts->where('recept_type', $search);

    //             $count->where('recept_type', $search);

    //         }

    //     }



    //     if(!empty($request->input('columns.3.search.value'))){  

    //         $search          =   $request->input('columns.3.search.value');

    //         if(!empty($search)){

    //             $receipts->whereHas('user', function ($query) use ($search) {

    //                 $query->where('name', 'like', "%$search%");

    //             });

    //             $count->whereHas('user', function ($query) use ($search) {

    //                 $query->where('name', 'like', "%$search%");

    //             });

    //         }

    //     }



    //     if(!empty($request->input('columns.4.search.value'))){  

    //         $search          =   $request->input('columns.4.search.value');

    //         if(!empty($search)){

    //             $receipts->where('status', $search);

    //             $count->where('status', $search);

    //         }

    //     }

    //     */

    //     //dd($totalData->count());

       

    //     $totalData              = $count->count();

    //     $totalFiltered          = $count->count();

    //     $assets                 = $assets->offset($start)

    //     ->orderBy($order,$dir)

    //     ->limit($limit)->get(); 

      

    //     $data = array();

    //     if(!empty($assets)){

    //         $i = 0;

    //         foreach ($assets as $row){

    //             $i++; 

    //             $route_url                                      =   route('manager.asset.edit',[$row->id]);

    //             $edit_url                                       =  "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Asset'> <i class='fa-solid fa-pencil'></i></a>";

    //             $nestedData['asset_type']                       =   $row->type->name ?? '';

    //             $nestedData['asset_capacity']                   =   $row->capacity->name ?? '';

    //             $nestedData['asset_name']                       =   $row->asset_name;

    //             $nestedData['asset_number']                     =   $row->asset_number;

    //             $nestedData['asset_code']                       =   $row->asset_code;

    //             $nestedData['supplier']                         =   $row->supplier_cat->name ?? '';

    //             $nestedData['registration_number']              =   $row->registration_number;

    //             $nestedData['make_of_asset']                    =   $row->make_of_asset;

    //             $nestedData['model_of_asset']                   =   $row->model_of_asset;

    //             $nestedData['unit']                             =   $row->units->name ?? '';

    //             $nestedData['rate']                             =   $row->rate;

    //             $nestedData['action']                           =   $edit_url;

    //             $data[]                                         =   $nestedData;

    //         }

    //     }



    //     $json_data  = array(

    //             "draw"            => intval($request->input('draw')),  

    //             "recordsTotal"    => intval($totalData),  

    //             "recordsFiltered" => intval($totalFiltered), 

    //             "data"            => $data   

    //     );

    //     return json_encode($json_data,true); 

    // }



    public function store(Request $request){



        $this->validate($request, [

            'asset_type'                => 'required|exists:plant_types,id',

            'asset_capacity'            => 'required|exists:plant_capacities,id',

            // 'asset_number'              => 'required|unique:assets,asset_number',

            'asset_name'                => 'required',

            // 'supplier'                  => 'required|exists:supplier_categories,id',

            'asset_code'                => 'required|unique:assets,asset_code',

            'registration_number'       => 'required|unique:assets,registration_number',

            'registration_expiry_date'  => 'nullable|date',

            'make_of_asset'             => 'required',

            'model_of_asset'            => 'required',

            'unit'                      => 'required|exists:units,id',

            'rate'                      => 'required',

            'supporting_document[]'     => 'mimes:jpeg,png,jpg,pdf,doc,docx',

        ]);



         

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

                $response  = ['success'=>true,'message'=>'Asset Added Successfully','url'=>route('manager.asset.list')];

            }else{

                $response  = ['success'=>false,'message'=>'Oops Something went wrong'];

            }

        return $response;

    }



    public function edit($id){

        // $asset = Assets::with('documents','type')->where(['created_by'=>Auth::user()->id])->find($id);
        $asset = Assets::with('documents','type')->find($id);

        if($asset){

            $asset_types      = PlantTypes::get();

            $suppliers        = SupplierCategories::get();

            $units            = Units::where('type',2)->get();

            $asset_capacities = PlantCapacities::where('plant_type_id',$asset->asset_type)->get();

            return view('manager.asset.edit',compact('asset','asset_types','suppliers','units','asset_capacities'));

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

            'registration_expiry_date'  => 'nullable|date',

            'make_of_asset'             => 'required',

            'model_of_asset'            => 'required',

            'unit'                      => 'required|exists:units,id',

            'rate'                      => 'required',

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
                $d = $asset->update($data);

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

                    $response  = ['success'=>true,'message'=>'Asset Updated Successfully','url'=>route('manager.asset.list')];

                }else{

                    $response  = ['success'=>false,'message'=>'Oops Something went wrong'];

                }

            }else{

                $response  = ['success'=>false,'message'=>'Asset not found'];

            }

            

        return $response;

    }

    public function DownloadAsset(){

        $asset = Assets::with('type','capacity','supplier_cat','units')->where(['created_by'=>Auth::user()->id])->get();

        if (!$asset) {

            abort(401, "Asset not found");

        }

        $fileName   = time().'_asset' . '.xlsx';

        return Excel::download(new AssetExport($asset), $fileName);

    }

    

}

