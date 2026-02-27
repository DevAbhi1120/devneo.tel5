<?php

namespace App\Http\Controllers\Field;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\{User, UserCertificates, UserCertificateTitles, UserCertificatesAttachments, UserContracts, Documents, DocumentAttachment, Photos, PhotosAttachment, UserPasswords};
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FieldFormExport;

class UserController extends Controller
{
    public function index(Request $request){
        return view('field.profile.dashboard');
    }

    public function getdocument(Request $request, $id = null){
        $document_count = Documents::count();
        return view('field.document.index', compact('document_count', 'id'));
    }

    public function exportFieldFormExcel($id =null){
        return Excel::download(new FieldFormExport($id), 'field_form.xlsx');
    }

    public function DocumentDatatableList(Request $request){
        $columns = [
            0 => 'document_title',
            1 => 'document_type',
            2 => 'date_submitted',
            3 => 'job_number',
            4 => 'notes',
            5 => 'action',
        ];
        $limit = $request->input('length');
        $start = $request->input('start');
        $orderColumnIndex = $request->input('order.0.column', 0);
        $orderDir = $request->input('order.0.dir', 'DESC');
        $baseQuery = Documents::where('user_id', Auth::id());
        $totalData = (clone $baseQuery)->count();
        $query = clone $baseQuery;
        foreach ($columns as $index => $col) {
            $searchValue = $request->input("columns.$index.search.value");
            if (!empty($searchValue)) {
                if ($col === 'date_submitted') {
                    $date = \Carbon\Carbon::parse($searchValue)->format('Y-m-d');
                    $query->whereDate($col, $date);
                } elseif ($col === 'job_number') {
                    $query->where($col, $searchValue);
                } else {
                    $query->where($col, 'LIKE', "%$searchValue%");
                }
            }
        }
        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->orWhere('document_title', 'LIKE', "%$search%")
                ->orWhere('notes', 'LIKE', "%$search%")
                ->orWhere('job_number', 'LIKE', "%$search%");
                $q->orWhereHas('user', function ($subQ) use ($search) {
                    $subQ->where('name', 'LIKE', "%$search%");
                });
                $mapping = [
                    'Safe Work Method Statement (SWMS)' => 1,
                    'Job Safety Analysis (JSA)' => 2,
                    'Personal Protective Equipment (PPE) Register' => 3,
                    'Site Safety Inspection Checklist' => 4,
                    'Hazard Report Form' => 5,
                    'Incident Report Form' => 6,
                    'Risk Assessment Form' => 7,
                    'Emergency Response Plan' => 8,
                    'Work Health and Safety (WHS) Management Plan' => 9,
                    'Site Induction Checklist' => 10,
                    'Toolbox Meeting Record' => 11,
                    'Plant and Equipment Register' => 12,
                    'Chemical Register' => 13,
                    'First Aid Register' => 14,
                ];
                $matchedKeys = [];
                foreach ($mapping as $text => $key) {
                    if (stripos($text, $search) !== false) {
                        $matchedKeys[] = $key;
                    }
                }
                if (!empty($matchedKeys)) {
                    $q->orWhereIn('document_type', $matchedKeys);
                }
                $jobMapping = [
                    1 => 'PSV001',
                    2 => 'PSV002',
                    3 => 'PSV003',
                    4 => 'PSV004',
                ];
                $matchedJobKeys = [];
                foreach ($jobMapping as $key => $code) {
                    if (stripos($code, $search) !== false) {
                        $matchedJobKeys[] = $key;
                    }
                }
                if (!empty($matchedJobKeys)) {
                    $q->orWhereIn('job_number', $matchedJobKeys);
                }
            });
        }
        $totalFiltered = $query->count();
        $documents = $query->offset($start)
            ->limit($limit)
            ->orderBy($columns[$orderColumnIndex] ?? 'id', $orderDir)
            ->get();
        $data = [];
        foreach ($documents as $row) {
            $edit_url = route('document.user.edit', [$row->id]);
            $data[] = [
                'document_title' => $row->document_title,
                'document_type'  => getDocumentType($row->document_type),
                'date_submitted' => \Carbon\Carbon::parse($row->date_submitted)->format('d-m-Y'),
                'job_no'         => getJobCode($row['job_number']),
                'notes'          => Str::limit($row->notes, 50),
                'action'         => "<a href='{$edit_url}' title='Edit Document'><i class='fa-solid fa-pencil'></i></a>"
            ];
        }
        return response()->json([
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data'            => $data
        ]);
    }

    // public function DocumentDatatableList(Request $request)
    // {
    //     $columns            =       array(
    //         0 => 'document_title',
    //         1 => 'document_type',
    //         2 => 'date_submitted',
    //         3 => 'job_no',
    //         4 => 'notes',
    //         5 => 'action',
    //     );
    //     $limit            = $request->input('length');
    //     $start            = $request->input('start');
    //     //$order            = $columns[$request->input('order.0.column')];
    //     $order            = 'id';
    //     $dir              = $request->input('order.0.dir');

    //     $count            = Documents::where('user_id', Auth::user()->id);
    //     $documents        = Documents::where('user_id', Auth::user()->id);

    //     if (!empty($request->input('columns.0.search.value'))) {
    //         $search          =   $request->input('columns.0.search.value');
    //         if (!empty($search)) {
    //             $count->where('document_title', 'LIKE', '%' . $search . '%');
    //             $documents->where('document_title', 'LIKE', '%' . $search . '%');
    //         }
    //     }

    //     if (!empty($request->input('columns.1.search.value'))) {
    //         $search          =   $request->input('columns.1.search.value');
    //         if (!empty($search)) {
    //             $documents->where('document_type', $search);
    //             $count->where('document_type', $search);
    //         }
    //     }

    //     if (!empty($request->input('columns.2.search.value'))) {
    //         $search          =   $request->input('columns.2.search.value');
    //         if (!empty($search)) {
    //             $date_submitted =  \Carbon\Carbon::parse($search)->format('Y-m-d');

    //             $documents->whereDate('date_submitted', $date_submitted);
    //             $count->whereDate('date_submitted', $date_submitted);
    //         }
    //     }

    //     if (!empty($request->input('columns.3.search.value'))) {
    //         $search          =   $request->input('columns.3.search.value');
    //         if (!empty($search)) {
    //             $documents->where('job_number', $search);
    //             $count->where('job_number', $search);
    //         }
    //     }
    //     if ($search = $request->input('search.value')) {
    //         $documents->where(function ($query) use ($search, $columns) {
    //             foreach ($columns as $col) {
    //                 if ($col !== 'action' && $col !== 'submitted_by') {
    //                     $query->orWhere($col, 'LIKE', "%{$search}%");
    //                 }
    //             }
    //             $query->orWhereHas('user', function ($q) use ($search) {
    //                 $q->where('name', 'LIKE', "%{$search}%");
    //             });
    //             $query->orWhereHas('receptType', function ($q) use ($search) {
    //                 $q->where('name', 'LIKE', "%{$search}%");
    //             });
    //             $query->orWhereHas('receptTypeCard', function ($q) use ($search) {
    //                 $q->where('card_name', 'LIKE', "%{$search}%");
    //             });
    //         });
    //     }
    //     $totalData              = $count->count();
    //     $totalFiltered          = $count->count();
    //     $documents              = $documents->offset($start)
    //         ->orderBy('documents.id','DESC')
    //         ->limit($limit)->get();

    //     $data = array();
    //     if (!empty($documents)) {
    //         $i = 0;
    //         foreach ($documents as $row) {
    //             $i++;
    //             // $show_url       = route('receipt.user.show',[$row->id]);
    //             $edit_url           = route('document.user.edit', [$row->id]);


    //             $nestedData['document_title']            =   $row['document_title'];
    //             $nestedData['document_type']             =   getDocumentType($row['document_type']);
    //             $nestedData['date_submitted']            =   \Carbon\Carbon::parse($row->date_submitted)->format('d-m-Y');
    //             $nestedData['job_no']                    =   getJobCode($row['job_number']);
    //             $nestedData['notes']                     =   Str::limit($row['notes'],50);
    //             $nestedData['action']                    =  "<a href='{$edit_url}' data-toggle='tooltip' data-placement='top' title='Edit Document'> <i class='fa-solid fa-pencil'></i></a>";
    //             $data[]                                  =   $nestedData;
    //         }
    //     }

    //     $json_data  = array(
    //         "draw"            => intval($request->input('draw')),
    //         "recordsTotal"    => intval($totalData),
    //         "recordsFiltered" => intval($totalFiltered),
    //         "data"            => $data
    //     );
    //     return json_encode($json_data, true);
    // }

    public function addDocument(){
        return view('field.document.create');
    }

    public function DocumentStore(Request $request){
        $this->validate($request, [
            'document_title'         => 'required',
            'document_type'          => 'required',
            'date_submitted'         => 'required',
            'job_number'             => 'required',
        ]);
        $user_id      = Auth::user()->id;
        $document     = Documents::create([
            'user_id'               => $user_id,
            'document_title'        => $request->document_title,
            'document_type'         => $request->document_type,
            'date_submitted'        => Carbon::parse($request->date_submitted)->format('Y-m-d'),
            'job_number'            => $request->job_number,
            'notes'                 => $request->notes ?? '',
        ]);
        if ($request->hasFile('document_upload')) {
            $format = ['png', 'jpeg', 'jpg', 'doc', 'docx', 'pdf'];
            foreach ($request->document_upload as $key => $file) {
                $extension = $file->getClientOriginalExtension(); 
                if (in_array($extension, $format)) {
                    if ($extension == 'jpg') {
                        $type = 1;
                    }
                    if ($extension == 'png') {
                        $type = 2;
                    }
                    if ($extension == 'doc' || $extension == 'docx') {
                        $type = 3;
                    }
                    if ($extension == 'pdf') {
                        $type = 4;
                    }
                    $fileName                    = time() . '_' . $file->getClientOriginalName();
                    $path                        = $file->store('public/document/' . $user_id);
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
        return redirect()->route('document.user.list')->with('success', 'Document Added successfully');
    }

    public function editDocument($id){
        $document = Documents::with('documents')->find($id);
        if ($document) {
            return view('field.document.edit', compact('document'));
        } else {
            abort(401, "Document not found");
        }
    }

    public function DeleteDocumentFile($id){
        $document   = DocumentAttachment::find($id);
        $doc        = Documents::find($document->document_id);
        if ($document && $doc) {
            $file = 'document/' . $doc->user_id . '/' . $document->document_path;
            Storage::disk('public')->delete($file);
            $document->delete();
            $response = ['success' => true, 'message' => 'Document deleted successfully'];
        } else {
            $response = ['success' => false, 'message' => 'Oops Something went wrong'];
        }
        return $response;
    }

    public function DocumentUpdate(Request $request, $id){
        $document = Documents::with('documents')->find($id);
        if ($document) {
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
                'document_title'        => $request->document_title,
                'document_type'         => $request->document_type,
                'date_submitted'        => Carbon::parse($request->date_submitted)->format('Y-m-d'),
                'submitted_by'          => $request->submitted_by,
                'job_number'            => $request->job_number,
                'notes'                 => $request->notes ?? '',
            ]);
            if ($request->hasFile('document_upload')) {
                $format = ['png', 'jpeg', 'jpg', 'doc', 'docx', 'pdf'];
                foreach ($request->document_upload as $key => $file) {
                    $extension = $file->getClientOriginalExtension(); // get the file extension
                    if (in_array($extension, $format)) {
                        if ($extension == 'jpg') {
                            $type = 1;
                        }
                        if ($extension == 'png') {
                            $type = 2;
                        }
                        if ($extension == 'doc' || $extension == 'docx') {
                            $type = 3;
                        }
                        if ($extension == 'pdf') {
                            $type = 4;
                        }
                        $fileName                    = time() . '_' . $file->getClientOriginalName();
                        $path                        = $file->store('public/document/' . $user_id);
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
            return redirect()->route('document.user.list')->with('success', 'Document update successfully');
        } else {
            abort(401, "Document not found");
        }
    }

    public function getPhoto(Request $request){
        $photo_count = Photos::count();
        return view('field.photo.index', compact('photo_count'));
    }

    public function PhotoDatatableList(Request $request){
        $columns            =       array(
            0 => 'name',
            1 => 'photo',
            3 => 'action',
        );
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');
        $count            = Photos::where('user_id', Auth::user()->id);
        $photos           = Photos::where('user_id', Auth::user()->id);
        if (!empty($request->input('columns.0.search.value'))) {
            $search          =   $request->input('columns.0.search.value');
            if (!empty($search)) {
                $count->where('name', 'LIKE', '%' . $search . '%');
                $photos->where('name', 'LIKE', '%' . $search . '%');
            }
        }
        $totalData              = $count->count();
        $totalFiltered          = $count->count();
        $photos                 = $photos->offset($start)
            ->limit($limit)->get();
        $data = array();
        if (!empty($photos)) {
            $i = 0;
            foreach ($photos as $row) {
                $i++;
                $edit_url                                =   route('photo.user.edit', [$row->id]);
                $photo_count                             =   PhotosAttachment::where('photo_id', $row->id)->count();
                $title                                   = 'Photo';
                if ($photo_count > 1) {
                    $title                               = 'Photos';
                }
                $nestedData['name']                      =   $row['name'];
                $nestedData['photo']                     =   "<a href='javascript:void(0)' class='btn btn-primary'> {$title} ({$photo_count})</a>";
                $nestedData['action']                    =  "<a href='{$edit_url}' data-toggle='tooltip' data-placement='top' title='Edit Document'> <i class='fa-solid fa-pencil'></i></a>";
                $data[]                                  =   $nestedData;
            }
        }
        $json_data  = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );
        return json_encode($json_data, true);
    }

    public function addPhoto(){
        return view('field.photo.create');
    }

    public function PhotoStore(Request $request){
        $this->validate($request, [
            'name'         => 'required',
        ]);
        $user_id      = Auth::user()->id;
        $photo        = Photos::create([
            'user_id' => $user_id,
            'name' => $request->name
        ]);
        if ($request->hasFile('file')) {
            $format = ['png', 'jpeg', 'jpg'];
            foreach ($request->file as $key => $file) {
                $extension = $file->getClientOriginalExtension(); 
                if (in_array($extension, $format)) {
                    if ($extension == 'jpg') {
                        $type = 1;
                    }
                    if ($extension == 'png') {
                        $type = 2;
                    }
                    $fileName                    = time() . '_' . $file->getClientOriginalName();
                    $path                        = $file->store('public/photo/' . $user_id);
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
        $response = ['success' => true, 'message' => 'Photo added successfully', 'url' => route('photo.user.list')];
        return $response;
    }
    public function editPhoto($id){
        $photo = Photos::with('attachment')->find($id);
        if ($photo) {
            return view('field.photo.edit', compact('photo'));
        } else {
            abort(401, "Document not found");
        }
    }

    public function DeletePhotoFile($id){
        $attachment   = PhotosAttachment::find($id);
        $doc          = Photos::find($attachment->photo_id);
        if ($attachment && $doc) {
            $file = 'photo/' . $doc->user_id . '/' . $attachment->photo_path;
            Storage::disk('public')->delete($file);
            $attachment->delete();
            $response = ['success' => true, 'message' => 'Photo deleted successfully'];
        } else {
            $response = ['success' => false, 'message' => 'Oops Something went wrong'];
        }
        return $response;
    }

    public function PhotoUpdate(Request $request, $id){
        $this->validate($request, [
            'name'         => 'required',
        ]);
        $user_id      = Auth::user()->id;
        $photo        = Photos::find($id);
        $photo->update([
            'user_id' => $user_id,
            'name' => $request->name
        ]);
        if ($request->hasFile('file')) {
            $format = ['png', 'jpeg', 'jpg'];
            foreach ($request->file as $key => $file) {
                $extension = $file->getClientOriginalExtension(); // get the file extension
                if (in_array($extension, $format)) {
                    if ($extension == 'jpg') {
                        $type = 1;
                    }
                    if ($extension == 'png') {
                        $type = 2;
                    }
                    $fileName                    = time() . '_' . $file->getClientOriginalName();
                    $path                        = $file->store('public/photo/' . $user_id);
                    $photo_file                  = basename($path);
                    PhotosAttachment::create([
                        'photo_id'   => $photo->id,
                        'photo_path'  => $photo_file,
                        'extension'   => $extension,
                        'type'        => $type,
                    ]);
                }
            }
            $response = ['success' => true, 'message' => 'Photo update successfully', 'url' => route('photo.user.list')];
            return $response;
        } else {
            return redirect()->route('photo.user.list')->with('success', 'Photo updated successfully');
        }
    }

    public function EditMyDetail($id){
        $user = User::find($id);
        if ($user->id == Auth::user()->id) {
            $userCertificateTitles       = UserCertificateTitles::all();
            return view('field.profile.my_detail', compact('user', 'userCertificateTitles'));
        } else {
            abort(401, "Invalid User");
        }
    }

    public function UpdateMyDetail(Request $request, $id){
        $user = User::find($id);
        if ($user->id == Auth::user()->id) {
            $this->validate($request, [
                'first_name' => 'required|string',
                'last_name' => 'required|string',
                'user_title' => 'required|string',
                'start_date' => 'required|date',
            ]);
            $data = [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'user_title' => $request->user_title,
                'start_date' => $request->start_date,
            ];
            $user->update($data);
            return redirect()->route('profile.edit.my.detail', [$user->id])->with('success', 'My Detail Update Successfully');
        } else {
            abort(401, "Invalid User");
        }
    }

    public function EditMyContract($id){
        $user = User::with('certificates', 'contract')->find($id);
        if ($user->id == Auth::user()->id) {
            $userCertificateTitles       = UserCertificateTitles::all();
            return view('field.profile.my_contract', compact('user', 'userCertificateTitles'));
        } else {
            abort(401, "Invalid User");
        }
    }

    public function UpdateMyContract(Request $request, $id){
        $user = User::find($id);
        if ($user->id == Auth::user()->id) {
            $this->validate($request, [
                'employment' => 'required|string',
                'salary_rate' => 'required|string',
                'payment_made' => 'required|string',
                'timesheet_required' => 'required|string',
                'staff' => 'required|min:1',
            ]);
            $data = [
                'employment_name' => $request->employment,
                'user_id' => $user->id,
                'salary_rate' => $request->salary_rate,
                'payment_made' => $request->payment_made,
                'timesheet' => $request->timesheet_required,
                'staff' => $request->staff,
            ];
            $usercontract = UserContracts::where('user_id', $user->id)->first();
            if ($usercontract) {
                $usercontract->update($data);
            }
            return redirect()->route('profile.edit.my.contract', [$user->id])->with('success', 'My Contract Update Successfully');
        } else {
            abort(401, "Invalid User");
        }
    }

    public function EditMyCertificates($id){
        $user = User::with('certificates')->find($id);
        if ($user->id == Auth::user()->id) {
            $usercertificatetitles       = UserCertificateTitles::all();
            return view('field.profile.my_certificates', compact('user', 'usercertificatetitles'));
        } else {
            abort(401, "Invalid User");
        }
    }

    public function InsertCertificate(Request $request, $id){
        $this->validate($request, [
            'title' => 'required',
            'attachment' => 'required|mimes:png,jpg,jpeg,doc,doc,docx,pdf'
        ]); 
        $status = 0;
        if(isset($request->status)) {
            $status = $request->status;
        }
        $user  = User::find($id);
        if ($user) {
            $data               = new UserCertificates;
            $data->user_id      = $user->id;
            $data->title        = $request->title;
            $data->expiry_date  = $request->expiry_date;
            $data->notes        = $request->notes;
            $data->status        = $status;
            if ($data->save()) {
                $cid  = $data->id;
                if ($request->hasFile('attachment')) {
                    $name       = $request->file('attachment')->getClientOriginalName();
                    $extension  = $request->file('attachment')->extension();
                    if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
                        $type   = 1;
                    } else {
                        $type   = 2;
                    }
                    $fileName                    = time() . '_' . $request->attachment->getClientOriginalName();
                    $path                        = $request->file('attachment')->store('public/user_certificate_' . $user->id);
                    $name                        = basename($path);
                    $fileModel                   = new UserCertificatesAttachments;
                    $fileModel->cid              = $cid;
                    $fileModel->name             = $fileName;
                    $fileModel->file_path        = $name;
                    $fileModel->file_extension   = $extension;
                    $fileModel->type             = $type;
                    $fileModel->save();
                }
                return redirect()->route('profile.edit.my.certificates', [$user->id])->with('success', 'Certificates added successfully');
            }
        }
    }

    public function EditCertificate(Request $request){
        $user_id                    = $request->user_id;
        $cid                        = $request->cid;
        $user                       = User::find($user_id);
        $certificate                = UserCertificates::find($cid);
        $usercertificatetitles      = UserCertificateTitles::all();
        $html                       = '';
        if ($certificate) {
            $html .= '<div class="modal-body">
            <div class="certificate_server_error" id="certificate_server_error"></div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="certificate_title" class="form-label">Title<span class="danger">*</span> </label>';
            if ($usercertificatetitles) {
                $html .= '<select name="certificate_title"  id="certificate_title" class="form-select required"><option value="">Select Title</option>';

                foreach ($usercertificatetitles as $item) {
                    if ($certificate->title == $item->title) {
                        $selected = 'selected';
                    } else {
                        $selected = '';
                    }
                    $html .= '<option value="' . $item->id . '" ' . $selected . '>' . $item->title . '</option>';
                }
                $html .= '</select>';
            }
            //<input type="text" class="form-control required" name ="certificate_title" id="certificate_title" placeholder="Title" value="'.$certificate->title.'" />
            $html .= '</div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="certificate_expiry_date" class="form-label">Expiry</label>
                    <input class="form-control" type="date" name="certificate_expiry_date" min="' . date('Y-m-d') . '" value="'.$certificate->expiry_date.'" id="certificate_expiry_date" placeholder="dd-mm-yyyy" />
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="form-group">
                  <input type="file" class="form-control dropify"  name ="certificate_attachment" id="certificate_attachment"  />
                </div>
                <label id="certificate_attachment-error" class="error" for="certificate_attachment"></label>
                <div id="certificate_attachment_file_error"></div>
              </div>
              <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                    <label for="title" class="form-label">Notes</label>
                    <input class="form-control required" type="text" name="notes" id="notes" placeholder="Notes" value="' . $certificate->notes . '">
                    </div>
                </div>
            </div>
            </div>
            <div class="modal-footer modal-footer-uniform text-align">
                <button type="submit" class="btn btn-primary edit_certificates">Update</button>
            </div>';
            $respones = ['success' => true, 'html' => $html, 'action' => route('profile.user.update.certificate', ['id' => $certificate->id])];
        } else {
            $respones = ['success' => false, 'html' => $html, 'action' => ''];
        }
        return $respones;
    }

    public function UpdateCertificate(Request $request, $id){
        if ($request->hasFile('certificate_attachment')) {
            $this->validate($request, [
                'certificate_title' => 'required',
                'certificate_attachment' => 'required|mimes:png,jpg,jpeg,doc,doc,docx,pdf'
            ]);
        } else {
            $this->validate($request, [
                'certificate_title' => 'required',
            ]);
        }
        $data  = UserCertificates::find($id);
        $user  = User::find($data->user_id);
        $html  = '';
        if ($user) {
            $data->user_id      = $user->id;
            $data->title        = $request->certificate_title;
            $data->expiry_date  = $request->certificate_expiry_date;
            $data->notes        = $request->notes;
            $data->save();
            if ($request->hasFile('certificate_attachment')) {
                $name       = $request->file('certificate_attachment')->getClientOriginalName();
                $extension  = $request->file('certificate_attachment')->extension();
                if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
                    $type   = 1;
                } else {
                    $type   = 2;
                }
                $fileName                    = time() . '_' . $request->certificate_attachment->getClientOriginalName();
                $path                        = $request->file('certificate_attachment')->store('public/user_certificate_' . $user->id);
                $name                        = basename($path);
                $fileModel                   = new UserCertificatesAttachments;
                $fileModel->cid              = $id;
                $fileModel->name             = $fileName;
                $fileModel->file_path        = $name;
                $fileModel->file_extension   = $extension;
                $fileModel->type             = $type;
                $fileModel->save();
            }
            $certificate     = $this->getCertificates($user->id);
            $html            = $certificate['html'];
            $respones        = ['success' => true, 'message' => 'Certificates updated successfully.', 'html' => $html];
        } else {
            $respones = ['success' => false, 'message' => 'Oops something went wrong please try again.', 'html' => $html];
            return response()->json($respones, 200);
        }
        return response()->json($respones, 200);
    }

    public function getCertificates($id){
        $certificates = UserCertificates::where('user_id', $id)->get();
        $html         = '';
        if ($certificates) {
            $loop = 1;
            foreach ($certificates as $certificate) {
                $status = $certificate->status == '0' ? 'Inactive' : 'Active';
                $html .= '<tr class="certificate_' . $certificate->id . '">
                            <td>' . $loop . '</td>
                            <td>' . Str::title($certificate->title) . '</td>
                            <td>' . \Carbon\Carbon::parse($certificate->expiry_date)->format('d-m-Y') . '</td>
                            <td>' . $status . '</td>
                            <td><a href="javascript:void(0)" class="edit_certificate" data-userID="' . $id . '" data-cid="' . $certificate->id . '" data-action="' . route('profile.user.edit.certificate', ['id' => $certificate->id]) . '" title="Edit Certificate"><i class="fa-solid fa-pencil"></i></a><a href="javascript:void(0)" class="view_attachment" data-userID="' . $id . '" data-cid="' . $certificate->id . '" data-action="' . route('profile.user.view.attachment') . '" title="View Attachment"><i class="fa-solid fa-eye"></i></a><a href="javascript:void(0)" class="add_attachment" data-userID="' . $id . '" data-cid="' . $certificate->id . '" title="Add Attachment"><i class="fa-solid fa-plus"></i></a><a href="javascript:void(0)" class="delete_certificate" data-certificateStatus="' . $certificate->status . '" data-userID="' . $id . '" data-cid="' . $certificate->id . '" data-action="' . route('profile.user.certificate.delete', ['id' => $certificate->id]) . '" title="Change Status">';
                            if($certificate->status == '1') {
                                $html .='<i class="fas fa-toggle-on"></i>';
                            } else {
                                $html .='<i class="fas fa-toggle-off"></i>';
                            }
                            $html .='</a>
                            </td>
                        </tr>';
                $loop++;
            }
            $respones = ['html' => $html];
        } else {
            $respones = ['html' => $html];
        }
        return $respones;
    }

    public function ViewAttachment(Request $request){
        $user_id             = $request->user_id;
        $cid                 = $request->cid;
        $user                = User::find($user_id);
        $certificate         = UserCertificates::find($cid);
        $html                = '';
        if ($certificate) {
            if ($certificate->attachments) {
                $loop = 1;
                foreach ($certificate->attachments as $attachment) {
                    $fileName   = 'user_certificate_' . $user_id . '/' . $attachment->file_path;
                    $url        = Storage::url($fileName);
                    $html .= '<tr>
                        <td>' . $loop . '</td>
                        <td><a href="' . $url . '" target="_blank">' . $attachment->name . '</a></td>
                        <td><a href="' . $url . '" download><i class="fa-solid fa-download"></i></a></td>
                    </tr>';
                    $loop++;
                }
            }
            $respones = ['success' => true, 'attachment' => $html];
        } else {
            $respones = ['success' => false, 'attachment' => $html];
        }
        return $respones;
    }

    public function UploadAttachment(Request $request){
        $this->validate($request, [
            'attachment.*' => 'required|mimes:png,jpg,jpeg,doc,doc,docx,pdf'
        ]);
        $cid         = $request->cid;
        $certificate = UserCertificates::find($cid);
        if ($certificate) {
            $files = $request->file('attachment');
            if ($request->hasFile('attachment')) {
                foreach ($files as $file) {
                    $name       = $file->getClientOriginalName();
                    $extension  = $file->extension();
                    if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
                        $type   = 1;
                    } else {
                        $type   = 2;
                    }
                    $fileName                    = time() . '_' . $file->getClientOriginalName();
                    $path                        = $file->store('public/user_certificate_' . $certificate->user_id);
                    $name                        = basename($path);
                    $fileModel                   = new UserCertificatesAttachments;
                    $fileModel->cid              = $certificate->id;
                    $fileModel->name             = $fileName;
                    $fileModel->file_path        = $name;
                    $fileModel->file_extension   = $extension;
                    $fileModel->type             = $type;
                    $fileModel->save();
                }
            }
            $respones = ['success' => true, 'message' => 'Attachment added successfully.'];
        } else {
            $respones = ['success' => false, 'message' => 'Oops something went wrong please try again.'];
        }
        return response()->json($respones, 200);
    }

    public function DestroyCertificate(Request $request, $id){
        $cid         = $request->id;
        $user_id     = $request->user_id;
            $attachments = DocumentAttachment::where('id', $id)->get();
            foreach ($attachments as $attachment) {
                Storage::delete('public/user_certificate_' . $user_id . '/' . $attachment->file_path);
                $attachment->delete();
            }
            $respones = ['success' => true, 'message' => 'Certificate delete successfully.'];
        return response()->json($respones, 200);
    }
    
    public function ChangePasswordUser(){
        $user = Auth::user();
        return view('field.user.change_password', compact('user'));
    }

    public function UpdatePassword(Request $request){
        $user = Auth::user();
        $this->validate($request, [
            'old_password' => [
                'required',
                function ($attribute, $value, $fail) use ($user) {
                    if (!Hash::check($value, $user->password)) {
                        $fail('The old password is incorrect.');
                    }
                },
            ],
            'password_new' => 'required|min:8|different:old_password',
            'password_confirm' => 'required|same:password_new',
        ], [
            'old_password.current_password' => 'The old password is incorrect.',
            'password_new.min' => 'The new password must be at least 8 characters.',
            'password_new.different' => 'The new password must be different from the old password.',
            'password_confirm.same' => 'The confirmation password does not match the new password.',
        ]);
        $user->update(['password' => Hash::make($request->input('password_new'))]);
        UserPasswords::where('user_id', $user->id)->update(['password' => $request->input('password_new')]);
        Auth::logout();
        return redirect()->route('user.index')->with('success', 'Your password has been updated successfully.');
    }
}
