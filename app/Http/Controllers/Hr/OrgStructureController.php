<?php
namespace App\Http\Controllers\Hr;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\{User,OfficeAssetTypes,OfficeAssets,OfficeAssetHistory,Orgchart};
use Illuminate\Support\Facades\Storage;
use DataTables;
class OrgStructureController extends Controller
{

	#@==== Show Office register Assets listing ====@#
	public function index(){
		$orgchartData = Orgchart::with('children')->whereNull('parent_id')->get();	       
		return view('hr.orgStructure.index',compact('orgchartData'));
	}

	public function store(Request $request)
    {
        $this->validate($request, [
            'parent_id' => 'nullable|exists:orgchart,id',
            'name' => 'required|string|max:255',
        ]);

        Orgchart::create($request->all());

        return response()->json(['status' => 'success']);
    }


    public function destroy($id)
    {
        Orgchart::findOrFail($id)->delete();

        return response()->json(['status' => 'success']);
    }

    public function orgTest(){
        $nodes = Orgchart::all();       
        $transformedData = $this->transformData($nodes);
        $transformedDataJson = json_encode($transformedData[0]);       
               
        return view('hr.orgStructure.test',compact('transformedDataJson'));
    }


    private function transformData($nodes)
    {
        $transformedData = [];

        // Index nodes by ID for easy lookup
        $nodesById = collect($nodes)->keyBy('id');

        foreach ($nodes as $node) {
            // Only process nodes that don't have a parent ID
            if (!$node->parent_id) {
                $transformedNode = [
                    'id'=>$node->id,
                    'name' => $node->name,
                    'title' => $node->title,
                    'division' => 'PFPD',
                    'band' => 'SFEF',
                ];

                // Check if the node has children
                $children = $nodesById->where('parent_id', $node->id)->values();

                if ($children->isNotEmpty()) {
                    // Transform children
                    $transformedNode['children'] = $this->transformChildren($children, $nodesById);
                }

                $transformedData[] = $transformedNode;
            }
        }

        return $transformedData;
    }

    private function transformChildren($children, $nodesById)
    {
        $transformedChildren = [];

        foreach ($children as $child) {
            $transformedChild = [
                'id'=>$child->id,
                'name' => $child->name,
                'title' => $child->title,
                'division' => 'PFPD',
                'band' => 'dsad',
            ];

            // Recursively check if the child has children
            $grandchildren = $nodesById->where('parent_id', $child->id)->values();

            if ($grandchildren->isNotEmpty()) {
                // Transform grandchildren
                $transformedChild['children'] = $this->transformChildren($grandchildren, $nodesById);
            }

            $transformedChildren[] = $transformedChild;
        }

        return $transformedChildren;
    }


    public function addNewNode(Request $request){
        $request->validate([
            'name' => 'required|string',                       
        ]);
        $parent_id=$request->input('parent_id');
        $nodeType=$request->nodeType;
        if($nodeType =='children'){
            $parent_id=$parent_id;
        }else{
            $parent_id=Orgchart::where('id',$parent_id)->first()->parent_id;
        }

        $node = Orgchart::create([
            'name' => $request->input('name'),            
            'parent_id' => $parent_id,
            
        ]);
        return response()->json(['message' => 'Node added successfully', 'node' => $node]);
    }

    #@==== Edit Node ====@#
    public function editNode(Request $request){
        $id=$request->input('editId');
        $org=Orgchart::find($id);
        $org->name=$request->input('name');
        $org->save();
        return response()->json(['message' => 'Node edited successfully']);
       
    }

    #@==== Delete Node ====@#
    public function deleteNode(Request $request){
        $deletedId=$request->input('deletedId');
        Orgchart::destroy($deletedId);
        return response()->json(['message' => 'Record deleted successfully']);
    }
}