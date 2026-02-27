<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{Projects,ExtensionTime};
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EotExport;

class EOTController extends Controller
{
    public function getEotList($id){       
        $project=  Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        $count  =  ExtensionTime::where('project_id',$id)->where('created_by',Auth::user()->id)->count();
        $eots   = ExtensionTime::where('project_id',$id)->get();
        if($project){
            return view('admin.project.eot.index',compact('project','count','eots'));
        }
        else{
            abort(401, "Project not found");
        }
    }

    // public function DownloadEot($id =null){
    //     return Excel::download(new EotExport($id), 'eot.xlsx');
    // }

    public function CreateEot($id){
        $project   = Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        $step_mode = 'create';
        if($project){
            $eot = ExtensionTime::where('project_id',$project->id)
            ->where('created_by',Auth::user()->id)
            ->where('step', '!=', 2)
            ->first();   
            return view('admin.project.eot.create',compact('project','step_mode','eot'));
        }
        else{
            abort(401, "Project not found");
        }
    }

    public function EditEot($id,$project_id){
        $project    = Projects::with('client','pricing_schedules','assign_codes','materials')->find($project_id);
        $step_mode  = 'edit';
        if($project){
            // $eot = ExtensionTime::where('project_id',$project->id)
            // ->where('created_by',Auth::user()->id)
            // ->first(); 
            $eot = ExtensionTime::where('project_id',$project->id)
            ->where('created_by',Auth::user()->id)
            ->find($id);
            return view('admin.project.eot.create',compact('project','step_mode','eot'));
        }
        else{
            abort(401, "Project not found");
        }
    }

    public function SaveEot(Request $request,$id){
        if(isset($request->step)){
            switch ($request->step) {
                case 1:
                    $response = $this->Save($request,$id);
                break;
                case 2:
                   $response  = $this->SaveStep2($request,$id);
                break;
            }
        }
        return response()->json($response,200);
    }

    public function Save($request,$id){
        $this->validate($request, [
            'project_name'                        => 'required',
            'project_no'                          => 'required',
            'principal'                           => 'required',
            'client_representative'               => 'required',
            'neo_eot_no'                          => 'required',
            'case_of_delay'                       => 'required',
            'number_of_day'                       => 'required',
            'contract_no'                         => 'required',
            'original_date_practical_completion'  => 'required|date',
            'revised_date_practical_completion'   => 'required|date',
            //'variation_no'                        => 'required',
        ]);
        $project = Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        if($project){

        // die("====");
            $eot        =   ExtensionTime::where('id',$request->eot_id)->first();
            $data       =   [
                'project_id'                         =>  $project->id,
                'principal'                          =>  $request->principal,
                'neo_eot_no'                         =>  $request->neo_eot_no,
                'case_of_delay'                      =>  $request->case_of_delay,
                'number_of_day'                      =>  $request->number_of_day,
                'original_date_practical_completion' =>  \Carbon\Carbon::parse($request->original_date_practical_completion)->format('Y-m-d'),
                'revised_date_practical_completion'  =>  \Carbon\Carbon::parse($request->revised_date_practical_completion)->format('Y-m-d'),
                'is_variation'                       =>  $request->is_variation,
                'variation_no'                       =>  $request->variation_no,
                'created_by'                         =>  Auth::user()->id,
            ];
            if($eot){
                $eot->update($data);
            }else{
                $data['step']   =  1;
                $eot            =  ExtensionTime::create($data);
            }
            $response  = ['success'=>true,'form_step'=>1,'message'=>'Extension of time Added.','project'=>$project,'eot'=>$eot];
        }else{
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>'','eot'=>''];
        }
        return $response;
    }

    public function SaveStep2($request,$id){
        $this->validate($request, [
            'name'                           => 'required',
            'title'                          => 'required',
            'eot_client_representative'      => 'required',
            'signed'                         => 'required',
            'upload_signature'               => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'approve_days'                   => 'required|numeric',
            'date_of_apporoval'              => 'required'
        ]);
        $project = Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        if($project){
            $eot        = ExtensionTime::where('id',$request->eot_id)->first();
            if($request->hasFile('upload_signature')) {
                $fileName = time().'_'.$request->upload_signature->getClientOriginalName();
                $path     = $request->file('upload_signature')->store('public/eot/'.$id);
                $user_signature = basename($path);
            }
            if($request->event == 'draft'){
                $status =  7;
            }else{
                $status =  1;
            }
            $data = [
                'name'                          =>  $request->name,
                'title'                         =>  $request->title,
                'user_signature'                =>  $user_signature ?? '',
                'client_representative'         =>  $request->eot_client_representative,
                'signed'                        =>  $request->signed,
                'approve_days'                  =>  $request->approve_days,
                'date_of_apporoval'             =>  $request->date_of_apporoval,
                'status'                        =>  $status
            ];
            if($eot){
                $data['step']  =  2;
                $eot->update($data);
            }
            $response  = ['success'=>true,'form_step'=>2,'message'=>'Extension of time updated.','project'=>$project,'eot'=>$eot];
        }else{
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>'','eot'=>''];
        }
        return $response;
    }
    

public function downloadPdf(ExtensionTime $eot)
{
    $project = $eot->project;

    if (!$project) {
        abort(404, 'Project not found');
    }

    // OPTIONAL: permission check
    // $this->authorize('view', $eot);

    $pdf = Pdf::loadView('admin.project.eot.pdf', [
        'eot'     => $eot,
        'project' => $project,
    ])->setPaper('A4', 'portrait');

    $fileName = $project->project_number . '_EOT_' . $eot->id . '.pdf';

    return $pdf->download($fileName);
}

public function printEot(ExtensionTime $eot)
{
    $project = $eot->project;

    if (!$project) {
        abort(404);
    }

    return view('admin.project.eot.print', compact('eot', 'project'));
}


    public function getEotDatatableList(Request $request, $id)
    {
        $columns = [
            0 => 'id', 
            1 => 'case_of_delay', 
            2 => 'original_date_practical_completion', 
            3 => 'number_of_day', 
            4 => 'status', 
            5 => 'approve_days', 
            6 => 'variation_no',
            7 => 'date_of_apporoval',
            8 => 'action',
        ];

        $limit  = $request->input('length');
        $start  = $request->input('start');
        $dir    = $request->input('order.0.dir', 'desc');
        $order  = $columns[$request->input('order.0.column', 0)];
        $query = ExtensionTime::where('project_id', $id);
        foreach ($columns as $index => $column) {
            $searchValue = $request->input("columns.$index.search.value");
            if (!empty($searchValue)) {
                switch ($index) {
                    case 0: 
                        if (is_numeric($searchValue)) {
                            $query->where('id', $searchValue);
                        } elseif ($searchValue == 'id_asc') {
                            $query->orderBy('id', 'ASC');
                        } elseif ($searchValue == 'id_desc') {
                            $query->orderBy('id', 'DESC');
                        }
                        break;
                    case 1: 
                        $query->where('case_of_delay', 'like', "%{$searchValue}%");
                        break;
                    case 2: 
                        $date = \Carbon\Carbon::parse($searchValue)->format('Y-m-d');
                        $query->whereDate('original_date_practical_completion', $date);
                        break;
                    case 3:
                        $dates = explode('to', $searchValue);
                        if (isset($dates[0], $dates[1])) {
                            $startDate = \Carbon\Carbon::parse(trim($dates[0]))->format('Y-m-d');
                            $endDate   = \Carbon\Carbon::parse(trim($dates[1]))->format('Y-m-d');
                            $query->whereBetween('original_date_practical_completion', [$startDate, $endDate]);
                        }
                        break;
                    case 4: 
                        $query->where('status', $searchValue);
                        break;
                    case 5: 
                        $query->where('approve_days', $searchValue);
                        break;
                    case 6: 
                        $query->where('variation_no', $searchValue);
                        break;
                    case 7: 
                        $date = \Carbon\Carbon::parse($searchValue)->format('Y-m-d');
                        $query->whereDate('date_of_apporoval', $date);
                        break;
                }
            }
        }
        $globalSearch = $request->input('search.value');
        if (!empty($globalSearch)) {
            $query->where(function($q) use ($globalSearch) {
                $q->where('id', 'like', "%{$globalSearch}%")
                ->orWhere('case_of_delay', 'like', "%{$globalSearch}%")
                ->orWhere('original_date_practical_completion', 'like', "%{$globalSearch}%")
                ->orWhere('number_of_day', 'like', "%{$globalSearch}%")
                ->orWhere('approve_days', 'like', "%{$globalSearch}%")
                ->orWhere('variation_no', 'like', "%{$globalSearch}%")
                ->orWhere('status', 'like', "%{$globalSearch}%");
            });
        }
        $totalData = ExtensionTime::where('project_id', $id)->count();
        $totalFiltered = $query->count();
        $eots = $query->orderBy($order, $dir)
                    ->offset($start)
                    ->limit($limit)
                    ->get();
        $data = [];
        // print_r($eots);
        // die();
        foreach ($eots as $row) {
            $status = match ((int) $row->status) {
    1, 7 => '<span class="pending">Pending</span>',
    2 => '<span class="approved">Approved</span>',
    3 => '<span class="processed">Processed</span>',
    4 => '<span class="paid">Paid</span>',
    5 => '<span class="overdue">Overdue</span>',
    6 => '<span class="part-paid">Part-Paid</span>',
    default => '<span class="unknown">Unknown</span>',
};

            
            $edit_url = '';
            
            if (in_array($row->status, [1, 7])) {
                $route_url = route('admin.project.eot.edit', [$row->id, $row->project_id]);
                $pdfUrl = route('admin.project.eot.download.pdf', $row->id);
                $edit_url = '<a href="'.$route_url.'" title="Edit"><i class="fa fa-pencil"></i></a> <a href="'.$pdfUrl.'" title="Download PDF"><i class="fa fa-file-pdf text-danger"></i></a>';
            }
            $data[] = [
                'eot_no'           => $row->id,
                'description'      => $row->case_of_delay,
                'date_notified'    => $row->original_date_practical_completion ? \Carbon\Carbon::parse($row->original_date_practical_completion)->format('d-m-Y') : '',
                'day_requested'    => $row->number_of_day,
                'approved_day'     => $row->approve_days,
                'variation_no'     => $row->variation_no,
                'date_of_apporoval'=> $row->date_of_apporoval ? \Carbon\Carbon::parse($row->date_of_apporoval)->format('d-m-Y') : '',
                'status'           => $status,
                'action'           => $edit_url,
            ];
        }
        return response()->json([
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        ]);
    }

    // public function getEotDatatableList(Request $request,$id){
    //     $columns = array( 
    //                 0 =>'eot_no', 
    //                 1 =>'description', 
    //                 2 =>'date_notified', 
    //                 3 =>'day_requested', 
    //                 4 =>'status', 
    //                 5 =>'approved_day', 
    //                 6 =>'variation_no',
    //                 7 =>'date_of_apporoval',
    //                 8 =>'action',
    //             );
    //     $limit            = $request->input('length');
    //     $start            = $request->input('start');
    //     $order            = 'id';
    //     $dir              = $request->input('order.0.dir');
    //     $count            = ExtensionTime::where('project_id',$id);
    //     $eots             = ExtensionTime::where('project_id',$id);
    //     if(!empty($request->input('columns.0.search.value'))){  
    //         $search          =   $request->input('columns.0.search.value');
    //         if(!empty($search) && is_numeric($search)){
    //             $eot_id = $search;
    //             $eots->where('id', $eot_id);
    //             $count->where('id', $eot_id);
    //         }
    //         if($search == 'id_asc'){
    //             $eots->orderBy('id', 'ASC');
    //         }else if($search == 'id_desc'){
    //             $eots->orderBy('id', 'DESC');
    //         }
    //     }
    //     if(!empty($request->input('columns.1.search.value'))){  
    //         $search          =   $request->input('columns.1.search.value');
    //         if(!empty($search)){
    //             $description = $search;
    //             $eots->where('case_of_delay','like', '%'.$description.'%');
    //             $count->where('case_of_delay','like', '%'.$description.'%');
    //         }
    //     }
    //     if(!empty($request->input('columns.2.search.value'))){  
    //         $search          =   $request->input('columns.2.search.value');
    //         if(!empty($search)){
    //             $eot_date_notified =  \Carbon\Carbon::parse($search)->format('Y-m-d');
    //             $eots->whereDate('original_date_practical_completion', $eot_date_notified);
    //             $count->whereDate('original_date_practical_completion', $eot_date_notified);
    //         }
    //     }
    //     if(!empty($request->input('columns.3.search.value'))){  
    //         $search = $request->input('columns.3.search.value');
    //         if (!empty($search)) {
    //             $date = explode('to', $search);
    //             if (isset($date[0]) && isset($date[1]) && !empty($date[0]) && !empty($date[1])) {
    //                 $start_date = \Carbon\Carbon::parse($date[0])->format('Y-m-d');
    //                 $end_date   = \Carbon\Carbon::parse($date[1])->format('Y-m-d');
    //                 $eots->where('original_date_practical_completion', '>=', $start_date)
    //                     ->where('original_date_practical_completion', '<=', $end_date);
    //                 $count->where('original_date_practical_completion', '>=', $start_date)
    //                     ->where('original_date_practical_completion', '<=', $end_date);
    //             }
    //         }
    //     }
    //     if(!empty($request->input('columns.4.search.value'))){  
    //         $search          =   $request->input('columns.4.search.value');
    //         if(!empty($search)){
    //             $number_of_day = $search;
    //             $eots->where('number_of_day', $number_of_day);
    //             $count->where('number_of_day', $number_of_day);
    //         }
    //     }
    //     if(!empty($request->input('columns.5.search.value'))){  
    //         $search          =   $request->input('columns.5.search.value');
    //         if(!empty($search)){
    //             $eot_approved_day = $search;
    //             $eots->where('number_of_day', $eot_approved_day);
    //             $count->where('number_of_day', $eot_approved_day);
    //         }
    //     }
    //     if(!empty($request->input('columns.6.search.value'))){  
    //         $search          =   $request->input('columns.6.search.value');
    //         if(!empty($search)){
    //             $eot_status = $search;
    //             $eots->where('status', $eot_status);
    //             $count->where('status', $eot_status);
    //         }
    //     }
    //     if(!empty($request->input('columns.7.search.value'))){  
    //         $search          =   $request->input('columns.7.search.value');
    //         if(!empty($search)){
    //             $eot_variation_no = $search;
    //             $eots->where('variation_no', $eot_variation_no);
    //             $count->where('variation_no', $eot_variation_no);
    //         }
    //     }
    //     $totalData              = $count->count();
    //     $totalFiltered          = $count->count();
    //     $eots                   = $eots->offset($start)
    //     ->limit($limit)->get(); 
    //     $data = array();
    //     if(!empty($eots)){
    //         $i = 0;
    //         foreach ($eots as $row){
    //             $i++;
    //             if($row->status == 1){
    //                 $status                         = '<span class="pending">Pending</span>';
    //             }else if($row->status == 2){
    //                 $status                         = '<span class="approved">Approved</span>';
    //             }else if($row->status == 3){
    //                 $status                         = '<span class="processed">Processed</span>';
    //             }else if($row->status == 4){
    //                 $status                         = '<span class="paid">Paid</span>';
    //             }else if($row->status == 5){
    //                 $status                         = '<span class="overdue">Overdue</span>';
    //             }else if($row->status == 6){
    //                 $status                         = '<span class="part-paid">Part-Paid</span>';
    //             }else if($row->status == 7){
    //                 $status                         = '<span class="pending">Pending</span>';
    //             }
    //             $edit_url                           = '';
    //             if($row->status == 7 || $row->status == 1){
    //                 $route_url = route('admin.project.eot.edit',[$row->id,$row->project_id]);
    //                 $edit_url  = "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit EOT'> <i class='fa-solid fa-pencil'></i></a>";
    //             }
    //             $nestedData['eot_no']                   =   $row->id;
    //             $nestedData['description']              =   $row->case_of_delay;
    //             $nestedData['date_notified']            =   \Carbon\Carbon::parse($row->original_date_practical_completion)->format('d-m-Y');
    //             $nestedData['day_requested']            =   $row->number_of_day;
    //             $nestedData['approved_day']             =   $row->approve_days;
    //             $nestedData['variation_no']             =   $row->variation_no;
    //             $nestedData['date_of_apporoval']        =   \Carbon\Carbon::parse($row->date_of_apporoval)->format('d-m-Y');
    //             $nestedData['status']                   =   $status;
    //             $nestedData['action']                   =   $edit_url ?? '';
    //             $data[]                                 =   $nestedData;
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

    public function DownloadEot($id){
        $project = Projects::find($id);
        if (!$project) {
            abort(401, "Project not found");
        }
        $eot =  ExtensionTime::where(['project_id'=>$project->id,'created_by'=>Auth::user()->id])->get();
        $fileName  =  $project->project_number.'_eot' . '.xlsx';
        return Excel::download(new EotExport($eot), $fileName);
    }
}

