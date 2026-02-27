<?php

namespace App\Http\Controllers\ProjectManager;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Supplier,SupplierCategories};

class SupplierReportController extends Controller
{
    public function index(){
        $categories=SupplierCategories::get();
        return view('project_manager.report.supplier.index',compact('categories'));
    }

    public function SupplierReportDataTable(Request $request){
        $columns = array(
            0 =>'supplier_category',
            1 =>'supplier_name',
            2 =>'supplier_email',
            3 =>'supplier_phone',
            4 =>'supplier_abn',
            5 =>'supplier_bsb_no',
            6 =>'created_at',
            7 =>'payment_terms',
        );

        $limit     = $request->input('length');
        $start     = $request->input('start');
        $order     = $columns[$request->input('order.0.column')];
        $dir       = $request->input('order.0.dir');

        // Base query with relationship
        $query = Supplier::with('category');

        // Filter by category if provided
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category_id', $request->category);
        }

        // Global Search
        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');

            $query->where(function ($q) use ($search) {
                $q->where('supplier_name', 'LIKE', "%{$search}%")
                ->orWhere('supplier_email', 'LIKE', "%{$search}%")
                ->orWhere('supplier_phone', 'LIKE', "%{$search}%")
                ->orWhere('supplier_abn', 'LIKE', "%{$search}%")
                ->orWhere('supplier_bsb_no', 'LIKE', "%{$search}%")
                ->orWhere('payment_terms', 'LIKE', "%{$search}%")
                ->orWhereHas('category', function ($cat) use ($search) {
                    $cat->where('name', 'LIKE', "%{$search}%");
                });
            });
        }

        // Total records (before filtering)
        $totalData = Supplier::count();

        // Filtered count
        $totalFiltered = $query->count();

        // Fetch paginated & ordered results
        $suppliers = $query->offset($start)
                        ->limit($limit)
                        ->orderBy($order, $dir)
                        ->get();

        // Format data for DataTable
        $data = [];
        foreach ($suppliers as $row) {
            $nestedData['supplier_category'] = $row->category->name ?? '';
            $nestedData['supplier_name']     = $row->supplier_name;
            $nestedData['supplier_email']    = $row->supplier_email;
            $nestedData['supplier_phone']    = $row->supplier_phone;
            $nestedData['supplier_abn']      = $row->supplier_abn;
            $nestedData['supplier_bsb_no']   = $row->supplier_bsb_no;
            $nestedData['created_at']        = $row->created_at->format('d-m-Y');
            $nestedData['payment_terms']     = $row->payment_terms;
            $data[] = $nestedData;
        }

        // Return final JSON
        return response()->json([
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        ]);
    }

    // public function SupplierReportDataTable(Request $request){
    //     $columns = array(
    //         0 =>'supplier_category',
    //         1 =>'supplier_name',
    //         2 =>'supplier_email',
    //         3 =>'supplier_phone',
    //         4 =>'supplier_abn',
    //         5 =>'supplier_bsb_no',
    //         6 =>'created_at',
    //         7 =>'payment_terms',
    //     );

    //     $limit            = $request->input('length');
    //     $start            = $request->input('start');
    //     $order            = $columns[$request->input('order.0.column')];
    //     $dir              = $request->input('order.0.dir');
    //     $count            = Supplier::with('category');
    //     $suppliers        = Supplier::with('category');
    //     if ($request->has('category') && !empty($request->category)) {
    //         $suppliers->where('category_id', $request->category);
    //     }
    //     $totalData              = $count->count();
    //     $totalFiltered          = $count->count();
    //     $suppliers              = $suppliers->offset($start)
    //     ->orderBy($order,$dir)
    //     ->limit($limit)->get();
    //     $data = array();
    //     if(!empty($suppliers)){
    //         $i = 0;
    //         foreach ($suppliers as $row){
    //             $i++;
    //             $route_url                                    =   route('project.manager.supplier.edit',[$row->id]);
    //             $edit_url                                     =  "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Supplier'> <i class='fa-solid fa-pencil'></i></a>";
    //             $nestedData['supplier_category']              =   $row->category->name ?? '';
    //             $nestedData['supplier_name']                  =   $row->supplier_name;
    //             $nestedData['supplier_email']                 =   $row->supplier_email;
    //             $nestedData['supplier_phone']                 =   $row->supplier_phone;
    //             $nestedData['supplier_abn']                   =   $row->supplier_abn;
    //             $nestedData['supplier_bsb_no']                =   $row->supplier_bsb_no;
    //             $nestedData['created_at']                     =   $row->created_at->format('d-m-Y');
    //             $nestedData['payment_terms']                  =   $row->payment_terms;
    //             $data[]                                       =   $nestedData;
    //         }
    //     }
    //     $json_data  = array(
    //         "draw"            => intval($request->input('draw')),
    //         "recordsTotal"    => intval($totalData),
    //         "recordsFiltered" => intval($totalFiltered),
    //         "data"            => $data
    //     );
    //     return json_encode($json_data,true);
    // }
}
