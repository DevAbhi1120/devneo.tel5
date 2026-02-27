<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\{DiaryProducts,DiaryProductCategories};
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DocketExport;

class DiaryProductController extends Controller
{
    public function index(){
        $diaryProducts = DiaryProducts::orderBy('id','DESC')->paginate(20);
        return view('admin.diaryProduct.index',compact('diaryProducts'));
    }
    
    public function DownloadDocketList($id =null){
        return Excel::download(new DocketExport($id), 'diary_product.xlsx');
    }

    public function create(){
        $diaryProductCategories      = DiaryProductCategories::get()->map->only('name', 'id');
        return view('admin.diaryProduct.create',compact('diaryProductCategories'));
    }

    public function edit($id){
        $diaryProduct = DiaryProducts::find($id);
        if($diaryProduct){
            $diaryProductCategories      = DiaryProductCategories::get()->map->only('name', 'id');
            return view('admin.diaryProduct.edit',compact('diaryProduct','diaryProductCategories'));
        }else{
            abort(404, "docket not found");
        }
    }

    public function store(Request $request){
        $this->validate($request, [
            'name'        => 'required',
            'category_id' => 'required|exists:diary_product_categories,id'
        ]);

        $data = [
            'name'         =>$request->name,
            'category_id'  => $request->category_id,
            'created_by'   => Auth::user()->id
        ];
        $diaryProduct = DiaryProducts::create($data);
        if($diaryProduct){
            return redirect()->route('admin.diaryProduct.index')
                        ->with('success','Diary product Added successfully');
        }
    }

    public function Update(Request $request, $id)
    {
        $this->validate($request, [
            'name'        => 'required',
            'category_id' => 'required|exists:diary_product_categories,id',
        ]);
        $diaryProduct = DiaryProducts::find($id);
        if (!$diaryProduct) {
            abort(404, "Diary product not found");
        }
    
        $data = [
            'name'        => $request->name,
            'category_id' => $request->category_id,
            'created_by'  => Auth::user()->id
        ];
        if ($diaryProduct->update($data)) {
            return redirect()->route('admin.diaryProduct.index')
                ->with('success', 'Diary product updated successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to update diary product');
        }
    }

    public function changeStatus(Request $request){
        $product = DiaryProducts::find($request->id);
        if($product){
            $product->status = $request->status;
            $product->save();
            return response()->json(['success' => true, 'message' => 'Status updated successfully']);
        }
        return response()->json(['success' => false, 'message' => 'Diary product not found']);
    }

    public function show(Request $request,$id){
        $diaryProduct = DiaryProducts::find($id);
        if($diaryProduct){
            $diaryProductCategories      = DiaryProductCategories::get()->map->only('name', 'id');
            return view('admin.diaryProduct.show',compact('diaryProduct','diaryProductCategories'));
        } else {
            abort(404, "Diary product not found");
        }
    }
}

