<?php



namespace App\Http\Controllers\ConstructionManager;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Session;

use App\Models\{User,Documents,DocumentCategory,DocumentAttachment,Photos,PhotosAttachment};

use Spatie\Permission\Models\Role;

use Illuminate\Support\Arr;

use Illuminate\Support\Str;

use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Carbon;

use URL;

use DB;

class DocumentController extends Controller
{
    public function getdocument(Request $request,$project_id)
    {
        $document_count = Documents::count();
        return view('construction_manager.project.document.index',compact('document_count','project_id'));
    }

    public function DocumentDatatableList(Request $request, $project_id)
    {
        $columns = [
            0 => 'document_title',
            1 => 'document_type',
            2 => 'date_submitted',
            3 => 'submitted_by',
            4 => 'job_number',
            5 => 'notes',
            6 => 'action',
        ];

        $limit = $request->input('length', 10);
        $start = $request->input('start', 0);
        $orderColumn = $columns[$request->input('order.0.column', 0)] ?? 'id';
        $orderDir = $request->input('order.0.dir', 'asc');

        $query = Documents::where('project_id', $project_id)
            ->leftJoin('document_categories', 'document_categories.id', '=', 'documents.category_id')
            ->select('documents.*', 'document_categories.title as category_title');

        // Filter by document title
        if ($request->has('columns.0.search.value') && !empty($request->input('columns.0.search.value'))) {
            $search = $request->input('columns.0.search.value');
            $query->where('document_title', 'LIKE', "%{$search}%");
        }

        // Filter by document type
        if ($request->has('columns.1.search.value') && !empty($request->input('columns.1.search.value'))) {
            $search = $request->input('columns.1.search.value');
            $query->where('document_type', $search);
        }

        // Filter by date submitted (single date)
        if ($request->has('columns.2.search.value') && !empty($request->input('columns.2.search.value'))) {
            try {
                $search = $request->input('columns.2.search.value');
                $date = \Carbon\Carbon::createFromFormat('d-m-Y', $search);
                $startDate = $date->startOfDay()->toDateString();
                $endDate = $date->endOfDay()->toDateString();
                $query->whereBetween('date_submitted', [$startDate, $endDate]);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Invalid date format'], 400);
            }
        }

        // Filter by job number
        if ($request->has('columns.5.search.value') && !empty($request->input('columns.5.search.value'))) {
            $search = $request->input('columns.5.search.value');
            $query->where('job_number', 'LIKE', "%{$search}%");
        }

        // Filter by date range
        $dateRange = $request->input('date_range');
        if ($dateRange) {
            $dates = explode(' to ', $dateRange);
            if (count($dates) == 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay()->toDateString();
                $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay()->toDateString();
                $query->whereBetween('date_submitted', [$startDate, $endDate]);
            } else {
                try {
                    $date = \Carbon\Carbon::createFromFormat('d-m-Y', $dateRange);
                    $startDate = $date->startOfDay()->toDateString();
                    $endDate = $date->endOfDay()->toDateString();
                    $query->whereBetween('date_submitted', [$startDate, $endDate]);
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Invalid date format'], 400);
                }
            }
        }

        $totalData = $query->count();
        $documents = $query->orderBy($orderColumn, $orderDir)
            ->offset($start)
            ->limit($limit)
            ->get();

        $data = $documents->map(function ($row) use ($project_id) {
            $edit_url = route('construction.manager.document.project.edit', [$row->id, $project_id]);
            
            return [
                'document_title' => $row->document_title,
                'document_type' => getDocumentType($row->document_type),
                'category_title' => $row->category_title,
                'date_submitted' => \Carbon\Carbon::parse($row->date_submitted)->format('d-m-Y'),
                'submitted_by' => getUserName($row->submitted_by),
                'job_no' => getJobCode($row->job_number),
                'notes' => $row->notes,
                'action' => "<a href='{$edit_url}' data-toggle='tooltip' data-placement='top' title='Edit Document'><i class='fa-solid fa-pencil'></i></a>",
            ];
        });

        $totalFiltered = $totalData; // No filtering for pagination

        $json_data = [
            "draw" => intval($request->input('draw')),
            "recordsTotal" => $totalData,
            "recordsFiltered" => $totalFiltered,
            "data" => $data,
        ];

        return response()->json($json_data);
    }

    public function addDocument($project_id){
        $documentCategories = DocumentCategory::where('status',1)->get();
        return view('construction_manager.project.document.create',compact('project_id','documentCategories'));

    }

    public function DocumentStore(Request $request,$project_id){

        $this->validate($request, [

            'document_title'         => 'required',

            'document_type'          => 'required',

            'date_submitted'         => 'required',

            'submitted_by'           => 'required',

            'job_number'             => 'required',

        ]);

        $user_id      = Auth::user()->id;

        $document     = Documents::create([

                            'user_id'               => $user_id,

                            'project_id'            => $project_id,

                            'document_title'        => $request->document_title,

                            'document_type'         => $request->document_type,

                            'date_submitted'        => Carbon::parse($request->date_submitted)->format('Y-m-d'),

                            'submitted_by'          => $request->submitted_by,

                            'job_number'            => $request->job_number,

                            'notes'                 => $request->notes ?? '',

                        ]);



        if($request->hasFile('document_upload')) {

            $format = ['png','jpeg','jpg','doc','docx','pdf'];

            foreach($request->document_upload as $key=>$file){



                $extension = $file->getClientOriginalExtension(); // get the file extension

                if(in_array($extension,$format)){

                    if($extension == 'jpg'){

                        $type = 1;

                    }

                    if($extension == 'png'){

                        $type = 2;

                    }

                    if($extension == 'doc' || $extension == 'docx'){

                        $type = 3;

                    }

                    if($extension == 'pdf'){

                        $type = 4;

                    }



                    $fileName                    = time().'_'.$file->getClientOriginalName();

                    $path                        = $file->store('public/document/'.$user_id);

                    $document_file               = basename($path);



                    DocumentAttachment::create([

                        'document_id'   => $document->id,

                        'document_path' => $document_file,

                        'extension'     => $extension,

                        'type'          => $type,

                    ]);

                }

            }

        }

        return redirect()->route('construction.manager.document.project.list',[$project_id])->with('success','Document Added successfully');
    }



    public function editDocument($id,$project_id){

        $document = Documents::with('documents')->find($id);
        $documentCategories = DocumentCategory::where('status',1)->get();
        if($document){

            return view('construction_manager.project.document.edit',compact('document','project_id','documentCategories'));

        }else{

            abort(401, "Document not found");

        }

    }

    public function DeleteDocumentFile($id,$project_id){

        $document   = DocumentAttachment::find($id);

        $doc        = Documents::find($document->document_id);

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



    public function DocumentUpdate(Request $request,$id,$project_id){

        $document = Documents::with('documents')->find($id);

        if($document){

            $this->validate($request, [

                'document_title'         => 'required',

                'document_type'          => 'required',

                'date_submitted'         => 'required',

                'submitted_by'           => 'required',

                'job_number'             => 'required',

            ]);



                $user_id      = Auth::user()->id;

                $document->update([

                        'user_id'               => $user_id,

                        'project_id'            => $project_id,

                        'document_title'        => $request->document_title,

                        'document_type'         => $request->document_type,

                        'date_submitted'        => Carbon::parse($request->date_submitted)->format('Y-m-d'),

                        'submitted_by'          => $request->submitted_by,

                        'job_number'            => $request->job_number,

                        'notes'                 => $request->notes ?? '',

                    ]);



                if($request->hasFile('document_upload')) {

                    $format = ['png','jpeg','jpg','doc','docx','pdf'];

                    foreach($request->document_upload as $key=>$file){



                        $extension = $file->getClientOriginalExtension(); // get the file extension

                        if(in_array($extension,$format)){

                            if($extension == 'jpg'){

                                $type = 1;

                            }

                            if($extension == 'png'){

                                $type = 2;

                            }

                            if($extension == 'doc' || $extension == 'docx'){

                                $type = 3;

                            }

                            if($extension == 'pdf'){

                                $type = 4;

                            }



                            $fileName                    = time().'_'.$file->getClientOriginalName();

                            $path                        = $file->store('public/document/'.$user_id);

                            $document_file               = basename($path);



                            DocumentAttachment::create([

                                'document_id'   => $document->id,

                                'document_path' => $document_file,

                                'extension'     => $extension,

                                'type'          => $type,

                            ]);

                        }

                    }

                }


                return redirect()->route('construction.manager.document.project.list',[$project_id])->with('success','Document update successfully');

        }else{

            abort(401, "Document not found");

        }

    }



    public function getPhoto(Request $request,$project_id)

    {

        $photo_count = Photos::count();

        return view('construction_manager.project.photo.index',compact('photo_count','project_id'));

    }



    public function PhotoDatatableList(Request $request,$project_id){
        $columns            =       array(

                                        0 =>'name',

                                        1 =>'photo',

                                        2 =>'action',

                                    );

        $limit            = $request->input('length');

        $start            = $request->input('start');

        $order            = 'id';

        $dir              = $request->input('order.0.dir');



        $count            = Photos::where('project_id',$project_id);

        $photos           = Photos::where('project_id',$project_id);



        if(!empty($request->input('columns.0.search.value'))){

            $search          =   $request->input('columns.0.search.value');

            if(!empty($search)){

                $count->where('name', 'LIKE', '%' . $search . '%');

                $photos->where('name', 'LIKE', '%' . $search . '%');

            }

        }



        $totalData              = $count->count();

        $totalFiltered          = $count->count();

        $photos                 = $photos ->offset($start)

        ->limit($limit)->get();



        $data = array();

        if(!empty($photos)){

            $i = 0;

            foreach ($photos as $row){

                $i++;

                $edit_url                                =   route('construction.manager.photo.project.edit',[$row->id,$project_id]);

                $photo_count                             =   PhotosAttachment::where('photo_id',$row->id)->count();

                $title                                   =   'Photo';

                if($photo_count > 1){

                    $title                               =   'Photos';

                }

                $nestedData['name']                      =   $row['name'];

                $nestedData['photo']                     =   "<a href='javascript:void(0)' class='btn btn-primary'> {$title} ({$photo_count})</a>";

                $nestedData['action']                    =   "<a href='{$edit_url}' data-toggle='tooltip' data-placement='top' title='Edit Document'> <i class='fa-solid fa-pencil'></i></a>";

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



    public function addPhoto($project_id){

        return view('construction_manager.project.photo.create',compact('project_id'));

    }



    public function PhotoStore(Request $request,$project_id){

        $this->validate($request, [

            'name'         => 'required',

        ]);
        
        $user_id      = Auth::user()->id;

        $photo        = Photos::create([

            'user_id'       =>  $user_id,

            'project_id'    =>  $project_id,

            'name'          =>  $request->name

        ]);

        if($request->hasFile('file')) {

            $format = ['png','jpeg','jpg'];

            foreach($request->file as $key=>$file){

                $extension = $file->getClientOriginalExtension(); // get the file extension

                if(in_array($extension,$format)){

                    if($extension == 'jpg'){

                        $type = 1;

                    }

                    if($extension == 'png'){

                        $type = 2;

                    }



                    $fileName                    = time().'_'.$file->getClientOriginalName();

                    $path                        = $file->store('public/photo/'.$user_id);

                    $photo_file                  = basename($path);

                    PhotosAttachment::create([

                        'photo_id'   => $photo->id,

                        'photo_path'  => $photo_file,

                        'extension'   => $extension,

                        'type'        => $type,

                    ]);

                }

            }

        }



        $response = ['success'=>true,'message'=>'Photo added successfully','url'=>route('construction.manager.photo.project.list',[$project_id])];

        return $response;

    }



    public function editPhoto($id,$project_id){

        $photo = Photos::with('attachment')->find($id);

        if($photo){

            return view('construction_manager.project.photo.edit',compact('photo','project_id'));

        }else{

            abort(401, "photo not found");

        }

    }



    public function DeletePhotoFile($id,$project_id){

        $attachment   = PhotosAttachment::find($id);

        $doc          = Photos::find($attachment->photo_id);

        if($attachment && $doc){

            $file = 'photo/'.$doc->user_id.'/'.$attachment->photo_path;

            Storage::disk('public')->delete($file);

            $attachment->delete();

            $response = ['success'=>true,'message'=>'Photo deleted successfully'];

        }else{

            $response = ['success'=>false,'message'=>'Oops Something went wrong'];

        }

        return $response;

    }



    public function PhotoUpdate(Request $request,$id,$project_id){

        $this->validate($request, [

            'name'         => 'required',

        ]);



        $user_id      = Auth::user()->id;

        $photo        = Photos::find($id);

        $photo->update([

                            'user_id'       =>  $user_id,

                            'project_id'    =>  $project_id,

                            'name'          =>  $request->name

                        ]);

        if($request->hasFile('file')) {

            $format = ['png','jpeg','jpg'];

            foreach($request->file as $key=>$file){

                $extension = $file->getClientOriginalExtension(); // get the file extension

                if(in_array($extension,$format)){

                    if($extension == 'jpg'){

                        $type = 1;

                    }

                    if($extension == 'png'){

                        $type = 2;

                    }



                    $fileName                    = time().'_'.$file->getClientOriginalName();

                    $path                        = $file->store('public/photo/'.$user_id);

                    $photo_file                  = basename($path);

                    PhotosAttachment::create([

                        'photo_id'   => $photo->id,

                        'photo_path'  => $photo_file,

                        'extension'   => $extension,

                        'type'        => $type,

                    ]);

                }

            }



            $response = ['success'=>true,'message'=>'Photo update successfully','url'=>route('construction.manager.photo.project.list',[$project_id])];

            return $response;

        }else{

            return redirect()->route('construction.manager.photo.project.list',[$project_id])->with('success','Photo updated successfully');

        }

    }







}

