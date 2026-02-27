<?php

namespace App\Http\Controllers\Manager;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\{User,Projects,Receipts,Supplier,SupplierCategories};
use Illuminate\Support\Carbon;



class SupplierReportController extends Controller
{

    public function index(){
        $categories=SupplierCategories::get();
        return view('manager.report.supplier.index',compact('categories'));
    }


    public function SupplierReportDataTable(Request $request){
        $columns        =       array(
                                    0 =>'supplier_category',
                                    1 =>'supplier_name',
                                    2 =>'supplier_email',
                                    3 =>'supplier_phone',
                                    4 =>'supplier_abn',
                                    5 =>'supplier_bsb_no',
                                    6 =>'created_at',
                                    7 =>'payment_terms',
                                );


        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = $columns[$request->input('order.0.column')];
        $dir              = $request->input('order.0.dir');

        $count            = Supplier::with('category');
        $suppliers        = Supplier::with('category');

        // Filtering by category
        if ($request->has('category') && !empty($request->category)) {
            $suppliers->where('category_id', $request->category);
        }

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
                $route_url                                    =   route('manager.supplier.edit',[$row->id]);
                $edit_url                                     =  "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Supplier'> <i class='fa-solid fa-pencil'></i></a>";
                $nestedData['supplier_category']              =   $row->category->name ?? '';
                $nestedData['supplier_name']                  =   $row->supplier_name;
                $nestedData['supplier_email']                 =   $row->supplier_email;
                $nestedData['supplier_phone']                 =   $row->supplier_phone;
                $nestedData['supplier_abn']                   =   $row->supplier_abn;
                $nestedData['supplier_bsb_no']                =   $row->supplier_bsb_no;
                $nestedData['created_at']                     =   $row->created_at->format('d-m-Y');
                $nestedData['payment_terms']                     =  $row->payment_terms;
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

}
