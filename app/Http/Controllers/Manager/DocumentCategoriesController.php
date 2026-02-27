<?php



namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use App\Models\{DocumentCategory,DocumentAttachment,Photos,PhotosAttachment};

use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Carbon;

class DocumentCategoriesController extends Controller

{
    public function getDocumentCategory(Request $request)
    {
        $document_count = DocumentCategory::count();
        return view('manager.project.documentCategories.index',compact('document_count'));

    }

    public function documentCategoryDatatableList(Request $request){
        
        $columns            =       array(

                                        0 =>'title',

                                        1 =>'status',

                                        2 =>'action',

                                    );

        $limit            = $request->input('length');

        $start            = $request->input('start');

        //$order            = $columns[$request->input('order.0.column')];

        $order            = 'id';

        $dir              = $request->input('order.0.dir');



        $count            = DocumentCategory::query();

        $documents        = DocumentCategory::query();


        if(!empty($request->input('columns.0.search.value'))){

            $search          =   $request->input('columns.0.search.value');

            if(!empty($search)){

                $count->where('title', 'LIKE', '%' . $search . '%');

                $documents->where('title', 'LIKE', '%' . $search . '%');



            }

        }

        if(!empty($request->input('columns.2.search.value'))){

            $search          =   $request->input('columns.2.search.value');

            if(!empty($search)){

                $date_submitted =  \Carbon\Carbon::parse($search)->format('Y-m-d');



                $documents->whereDate('date_submitted', $date_submitted);

                $count->whereDate('date_submitted', $date_submitted);

            }

        }

        $totalData              = $count->count();

        $totalFiltered          = $count->count();

        $documents              = $documents ->offset($start)

        ->limit($limit)->get();

        $data = array();

        if(!empty($documents)){

            $i = 0;

            foreach ($documents as $row){
                if ($row['status'] == 1) {
                    $statusHtml = '<span class="badge badge-success">Active</span>';
                } else {
                    $statusHtml = '<span class="badge badge-danger">Inactive</span>';
                }

                $i++;
                $edit_url                                =   route('manager.documentCategories.project.edit',[$row->id]);
                $nestedData['title']                     =   $row['title'];
                $nestedData['status']                    =   $statusHtml;
                $nestedData['action']                    =   "<a href='{$edit_url}' data-toggle='tooltip' data-placement='top' title='Edit Document Category'> <i class='fa-solid fa-pencil'></i></a>";
                $data[]                                  =   $nestedData;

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



    public function addDocumentCategory(){

        return view('manager.project.documentCategories.create');

    }



    public function documentCategoryStore(Request $request){

        $this->validate($request, [

            'title'         => 'required',

        ]);

        $user_id      = Auth::user()->id;

        $document     = DocumentCategory::create([

                'title'        => $request->title,

                'status'                 => $request->status ?? '',

            ]);

        return redirect()->route('manager.documentCategories.project.list')->with('success','Document Category Added successfully');



    }



    public function editDocumentCategory($id){

        $document = DocumentCategory::find($id);

        if($document){

            return view('manager.project.documentCategories.edit',compact('document'));

        }else{

            abort(401, "Document not found");

        }

    }

    public function DeleteDocumentCategoryFile($id,$project_id){

        $document   = DocumentAttachment::find($id);

        $doc        = DocumentCategory::find($document->document_id);

        if($document && $doc){

            $file = 'document/'.$doc->user_id.'/'.$document->document_path;

            Storage::disk('public')->delete($file);

            $document->delete();

            $response = ['success'=>true,'message'=>'Document deleted successfully'];

        }else{

            $response = ['success'=>false,'message'=>'Oops Something went wrong'];

        }

        return $response;

    }



    public function DocumentCategorytUpdate(Request $request,$id){

        $document = DocumentCategory::find($id);

        if($document){

            $this->validate($request, [

                'title'         => 'required',
            ]);



                $user_id      = Auth::user()->id;

                $document->update([

                    'title'        => $request->title,

                    'status'       => $request->status ?? '',

                ]);

                return redirect()->route('manager.documentCategories.project.list')->with('success','Document update successfully');



        }else{

            abort(401, "Document not found");

        }

    }

}

