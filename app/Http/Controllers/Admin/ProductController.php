<?php



namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\{DiaryProductCategories,DiaryProducts};

class ProductController extends Controller
{
    public function index(){  
    	$productCategories =DiaryProductCategories::get();    
        $allProducts=DiaryProducts::with('category')->get();
        return view('admin.configuration.products.index',compact('productCategories','allProducts'));
    }

    public function categorySave(Request $request){
    	$data           =     ['name'=>Str::title($request->name)];
    	if(DiaryProductCategories::create($data))
        {
    		$message  = 'Category added successfully';
    	}
    	return redirect()->route('admin.product.configuration');   	
   
    }
   
    public function getCategoryData(Request $request){
            $category_id=$request->category_id;
            $categoryData=DiaryProductCategories::find($category_id);
            return response()->json(['data' => $categoryData]);
    }

    public function categoryUpdate(Request $request){
        $category_id=$request->category_id;
        $categoryData=DiaryProductCategories::find($category_id);
        if(!$categoryData){
            $response = ['success' => false, 'message' => 'Category not found'];
            return redirect()->route('admin.product.configuration')->with($response);
        }
        $categoryData->name=$request->category_name;
        $categoryData->save();
        $response = ['success' => true, 'message' => 'Category updated successfully'];
        return redirect()->route('admin.product.configuration')->with($response);
    }

    public function productCategoryDelete(Request $request){
        $category_id=$request->category_id;
        $category = DiaryProductCategories::find($category_id);
        if (!$category) {
            return response()->json(['message' => 'Category not found.'], 404);
        }
        $category->delete();
        return response()->json(['message' => 'Category deleted successfully.']);
    }

    public function productStore(Request $request){
        $data           =     ['name'=>Str::title($request->product_name),'category_id'=>$request->product_category];
        if(DiaryProducts::create($data)){
            $message  = 'Product added successfully';
        }
        return redirect()->route('admin.product.configuration')->with('success','Category added successfully');
    }

    public function productDelete(Request $request){
        $product_id=$request->product_id;
        $product = DiaryProducts::find($product_id);
        if (!$product) {
            return response()->json(['message' => 'Product not found.'], 404);
        }
        $product->delete();
        return response()->json(['message' => 'Product deleted successfully.']);
    }

    public function getProductData(Request $request){
        $product_id=$request->product_id;
        $productData=DiaryProducts::find($product_id);
        return response()->json(['data' => $productData]);
    }

    public function productUpdate(Request $request){
        $product_id=$request->edit_product_id;
        $productData=DiaryProducts::find($product_id);
        if(!$productData){
            $response = ['success' => false, 'message' => 'Category not found'];
            return redirect()->route('admin.product.configuration')->with($response);
        }
        $productData->name=$request->product_name;
        $productData->category_id=$request->product_category;
        $productData->save();
        $response = ['success' => true, 'message' => 'Product updated successfully'];
        return redirect()->route('admin.product.configuration')->with($response);
    }
}