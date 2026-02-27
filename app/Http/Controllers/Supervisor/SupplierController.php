<?php



namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Session;

use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Str;

use App\Models\{User,Supplier,SupplierCategories, Notifications};

use Maatwebsite\Excel\Facades\Excel;

use App\Exports\SupplierExport;

use Carbon\Carbon;





class SupplierController extends Controller

{

   

    public function index(){

        $count = Supplier::where('created_by',Auth::user()->id)->count();

        return view('supervisor.supplier.index',compact('count'));

    }



    public function SupplierDataTable(Request $request){

        $columns        =       array( 

                                    0 =>'supplier_category', 

                                    1 =>'supplier_name', 

                                    2 =>'supplier_email', 

                                    3 =>'supplier_phone', 

                                    4 =>'supplier_address', 

                                    5 =>'supplier_notes', 

                                    6 =>'action' 

                                );





        $limit            = $request->input('length');

        $start            = $request->input('start');

        $order            = $columns[$request->input('order.0.column')];

        $dir              = $request->input('order.0.dir');



        $count            = Supplier::with('category')->where('created_by',Auth::user()->id);

        $suppliers        = Supplier::with('category')->where('created_by',Auth::user()->id);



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

        $suppliers              = $suppliers->offset($start)

        ->orderBy($order,$dir)

        ->limit($limit)->get(); 

      

        $data = array();

        if(!empty($suppliers)){

            $i = 0;

            foreach ($suppliers as $row){

                $i++;

                $route_url                                    =   route('supervisor.supplier.edit',[$row->id]);

                $edit_url                                     =  "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Supplier'> <i class='fa-solid fa-pencil'></i></a>";

                $nestedData['supplier_category']              =   $row->category->name ?? '';

                $nestedData['supplier_name']                  =   $row->supplier_name;

                $nestedData['supplier_email']                 =   $row->supplier_email;

                $nestedData['supplier_phone']                 =   $row->supplier_phone;

                $nestedData['supplier_address']                   =   $row->supplier_address;

                $nestedData['supplier_notes']                =   $row->supplier_notes;

                $nestedData['action']                         =   $edit_url;

                $data[]                                       =   $nestedData;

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



    public function create(){

        $categories   = SupplierCategories::get()->map->only('name', 'id');

        return view('supervisor.supplier.create',compact('categories'));

    }



    public function store(Request $request){




        $this->validate($request, [

            'supplier_category'         => 'required',

            'supplier_name'             => 'required',

            'supplier_email'            => "required|email|unique:supplier,supplier_email,{$id}",

            'supplier_phone'            => 'required|min:9|max:9',

            'supplier_address'          => 'required',

            'supplier_abn'              => "required|min:11|max:11|unique:supplier,supplier_abn,{$id}",

            'supplier_bank_name'        => 'required',

            'supplier_bsb_no'           => "required|min:6|max:6|unique:supplier,supplier_bsb_no,{$id}",

            'supplier_account_number'   => "required|unique:supplier,supplier_account_number,{$id}",

            'supplier_branch'           => 'required',

            'supplier_account_name'     => 'required',

            'supplier_bank_email'       => "nullable|email|unique:supplier,supplier_bank_email,{$id}",

            'payment_terms'             => 'required',

        ]);



        $data = [

                    'supplier_category'         =>  $request->supplier_category,

                    'supplier_name'             =>  $request->supplier_name,

                    'supplier_email'            =>  $request->supplier_email,

                    'supplier_representative'   =>  $request->supplier_representative,

                    'supplier_notes'            =>  $request->supplier_notes,

                    'created_by'                =>  Auth::user()->id,

                ];

       $supplier   = Supplier::create($data);

       if($supplier){

        foreach (User::get() as $key => $user) {

            $role = $user->roles->pluck('name')[0] ?? '';

            if($role == 'Account') {

                 $data = [

                    'supplier_category'         =>  $request->supplier_category,

                    'supplier_name'             =>  $request->supplier_name,

                    'supplier_email'            =>  $request->supplier_email,

                    'supplier_phone'            =>  $request->supplier_phone,

                    'supplier_address'          =>  $request->supplier_address,

                    'supplier_abn'              =>  $request->supplier_abn,

                    'supplier_bank_name'        =>  $request->supplier_bank_name,

                    'supplier_bsb_no'           =>  $request->supplier_bsb_no,

                    'supplier_account_number'   =>  $request->supplier_account_number,

                    'supplier_branch'           =>  $request->supplier_branch,

                    'supplier_account_name'     =>  $request->supplier_account_name,

                    'supplier_bank_email'       =>  $request->supplier_bank_email ?? '',

                    'payment_terms'             =>  $request->payment_terms,

                    'created_by'                =>  Auth::user()->id,

                ];

                Notifications::create($data);
            }            
        }

            $response  = ['success'=>true,'message'=>'Supplier Added Successfully','url'=>route('supervisor.supplier.list')];

        }else{

            $response  = ['success'=>false,'message'=>'Oops Something went wrong'];

        }

        return $response;

    }

    

    public function edit($id){

        $supplier = Supplier::where(['created_by'=>Auth::user()->id])->find($id);

        if($supplier){

            $categories   = SupplierCategories::get()->map->only('name', 'id');

            return view('supervisor.supplier.edit',compact('supplier','categories'));

        }

        else{

            abort(401, "Supplier not found");

        }

    }

    public function update(Request $request,$id){

        $this->validate($request, [

            'supplier_category'         => 'required',

            'supplier_name'             => 'required',

            'supplier_email'            => "required|email|unique:supplier,supplier_email,{$id}",

            'supplier_phone'            => 'required|min:9|max:9',

            'supplier_address'          => 'required',

            'supplier_abn'              => "required|min:11|max:11|unique:supplier,supplier_abn,{$id}",

            'supplier_bank_name'        => 'required',

            'supplier_bsb_no'           => "required|min:6|max:6|unique:supplier,supplier_bsb_no,{$id}",

            'supplier_account_number'   => "required|unique:supplier,supplier_account_number,{$id}",

            'supplier_branch'           => 'required',

            'supplier_account_name'     => 'required',

            'supplier_bank_email'       => "nullable|email|unique:supplier,supplier_bank_email,{$id}",

            'payment_terms'             => 'required',

        ]);

        $supplier = Supplier::where(['created_by'=>Auth::user()->id])->find($id);

        if($supplier){

            $data = [

                'supplier_category'         =>  $request->supplier_category,

                'supplier_name'             =>  $request->supplier_name,

                'supplier_email'            =>  $request->supplier_email,

                'supplier_phone'            =>  $request->supplier_phone,

                'supplier_address'          =>  $request->supplier_address,

                'supplier_abn'              =>  $request->supplier_abn,

                'supplier_bank_name'        =>  $request->supplier_bank_name,

                'supplier_bsb_no'           =>  $request->supplier_bsb_no,

                'supplier_account_number'   =>  $request->supplier_account_number,

                'supplier_branch'           =>  $request->supplier_branch,

                'supplier_account_name'     =>  $request->supplier_account_name,

                'supplier_bank_email'       =>  $request->supplier_bank_email ?? '',

                'payment_terms'             =>  $request->payment_terms,

                'created_by'                =>  Auth::user()->id,

            ];

            $supplier   = $supplier->update($data);

            if($supplier){

                $response  = ['success'=>true,'message'=>'Supplier Updated Successfully','url'=>route('supervisor.supplier.list')];

            }else{

                $response  = ['success'=>false,'message'=>'Oops Something went wrong'];

            }

        }else{

            $response  = ['success'=>false,'message'=>'Supplier not found'];

        }

        

        return $response;

    }



    public function DownloadSupplier(){

        $supplier = Supplier::where(['created_by'=>Auth::user()->id])->get();

        if (!$supplier) {

            abort(401, "Supplier not found");

        }

        $fileName   = time().'_supplier' . '.xlsx';

        return Excel::download(new SupplierExport($supplier), $fileName);

    }

}

