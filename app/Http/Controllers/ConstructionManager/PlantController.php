<?php

namespace App\Http\Controllers\ConstructionManager;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\{User,Clients,Projects,Plants,PlantAttachments,PlantTypes,PlantCapacities,SupplierCategories,ProjectPlants};
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PlantExport;
use DB;


class PlantController extends Controller
{

    public function getPlantList($id){
        $count              =  ProjectPlants::where('project_id',$id)->count();

        $project            =  Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        if($project){
            return view('construction_manager.project.plant.index',compact('project','count'));
        }
        else{
            abort(401, "Project not found");
        }
    }

    public function CreatePlant($id){
        $plant_types        =  PlantTypes::all();
        $suppliers          =  SupplierCategories::get()->map->only('name', 'id');
        $project            =  Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        if($project){
            return view('construction_manager.project.plant.create',compact('project','plant_types','suppliers'));
        }
        else{
            abort(401, "Project not found");
        }
    }

    public function StorePlant(Request $request,$id){

        $this->validate($request, [
            'belong_to'           => 'required',
            'plant_id'            => 'required',
            'plant_name'          => 'required',
            'plant_make'          => 'required',
            'plant_model'         => 'required',
            'date_commenced'      => 'required|date',
            'rate_inc_gst'        => 'required',
            'rate_exc_gst'        => 'required',
            'photo'               => 'required|mimes:jpeg,png,jpg',
            'attachment[]'        => 'mimes:jpeg,png,jpg,pdf,doc,docx',
        ]);

        $project            =  Projects::with('client','pricing_schedules','assign_codes','materials')->find($id);
        if($project){
            if($request->hasFile('photo')) {
                $fileName                    = time().'_'.$request->photo->getClientOriginalName();
                $path                        = $request->file('photo')->store('public/plant/'.$id);
                $photo                       = basename($path);
            }
            $data = [
                        'project_id'    =>  $project->id,
                        'belong_to'     =>  $request->belong_to,
                        'plant_id'      =>  $request->plant_id,
                        'plant_name'    =>  $request->plant_name,
                        'plant_make'    =>  $request->plant_make,
                        'plant_model'   =>  $request->plant_model,
                        'date_commenced'=>  $request->date_commenced,
                        'rate_inc_gst'  =>  $request->rate_inc_gst,
                        'rate_exc_gst'  =>  $request->rate_exc_gst,
                        'photo'         =>  $photo ?? '',
                        'notes'         =>  $request->notes ?? '',
                        'created_by'    =>  Auth::user()->id,
                    ];
            $plant = Plants::create($data);
            if($request->hasFile('attachment') && count($request->attachment) > 1) {
                foreach ($request->attachment as $key => $file) {
                    $fileName                    = time().'_'.$file->getClientOriginalName();
                    $path                        = $file->store('public/plant/attachments/'.$id);
                    $attachment                  = basename($path);

                    $name                        = $file->getClientOriginalName();
                    $extension                   = $file->extension();
                    if(in_array($extension,['jpg','jpeg','png'])){
                        $type   = 1;
                    }else{
                        $type   = 2;
                    }

                    $data = [
                                'pid'=>$plant->id,
                                'name'=>$name,
                                'file_path'=>$attachment,
                                'file_extension'=>$extension,
                                'type'=>$type,
                            ];
                    PlantAttachments::create($data);
                }
            }
            if($plant){
                $response  = ['success'=>true,'message'=>'Plant Added Successfully','url'=>route('construction.manager.project.plants.list',$project->id)];
            }else{
                $response  = ['success'=>false,'message'=>'Oops Something went wrong'];
            }
            return $response;
        }
        else{
            abort(401, "Project not found");
        }
    }


    public function getPlantDatatableList(Request $request,$id){
        $columns        =       array(
                                    0 =>'belong_to',
                                    1 =>'plant_name',
                                    2 =>'make',
                                    3 =>'model',
                                    4 =>'date_commenced',
                                    5 =>'action'
                                );


        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');

        $count            = Plants::where('project_id',$id);
        $plants           = Plants::where('project_id',$id);

        $totalData              = $count->count();
        $totalFiltered          = $count->count();
        $plants                 = $plants->offset($start)
        ->limit($limit)->get();

        $data = array();
        if(!empty($plants)){
            $i = 0;
            foreach ($plants as $row){


                $i++;
                if($row->status == 1){
                    $status                         = '<span class="pending">Pending</span>';
                }else if($row->status == 2){
                    $status                         = '<span class="approved">Approved</span>';
                }else if($row->status == 3){
                    $status                         = '<span class="processed">Processed</span>';
                }else if($row->status == 4){
                    $status                         = '<span class="paid">Paid</span>';
                }else if($row->status == 5){
                    $status                         = '<span class="overdue">Overdue</span>';
                }else if($row->status == 6){
                    $status                         = '<span class="part-paid">Part-Paid</span>';
                }else if($row->status == 7){
                    $status                         = '<span class="pending">Pending</span>';
                }


                $route_url                            = route('construction.manager.project.edit.plants',[$row->id,$row->project_id]);
                $edit_url                             = "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Plant'> <i class='fa-solid fa-pencil'></i></a>";

                $nestedData['belong_to']              =   getPlantBelongTo($row->belong_to);
                $nestedData['plant_name']             =   $row->plant_name;
                $nestedData['make']                   =   $row->plant_make;
                $nestedData['model']                  =   $row->plant_model;
                $nestedData['date_commenced']         =   \Carbon\Carbon::parse($row->date_commenced)->format('d-m-Y');
                $nestedData['action']                 =   $edit_url;
                $data[]                               =   $nestedData;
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

    public function EditPlant($id,$project_id){
        $project            =  Projects::with('client','pricing_schedules','assign_codes','materials')->find($project_id);
        if($project){
            $plant          =  Plants::with('attachments')->find($id);
            return view('construction_manager.project.plant.edit',compact('project','plant'));
        }
        else{
            abort(401, "Project not found");
        }
    }
    public function DeleteAttachment(Request $request,$project_id){

        $attachment  = PlantAttachments::find($request->attachment_id);
        if($attachment){
            $file = 'plant/attachments/'.$project_id.'/'.$attachment->file_path;
            Storage::disk('public')->delete($file);
            $attachment->delete();
            $respones = ['success'=>true,'message'=>'Attachment delete successfully.'];
        }else{
            $respones = ['success'=>false,'message'=>'Oops Something went wrong.'];
        }
        return $respones;
    }

    public function UpdatePlant(Request $request,$id,$project_id){

        $this->validate($request, [
            'belong_to'           => 'required',
            'plant_id'            => 'required',
            'plant_name'          => 'required',
            'plant_make'          => 'required',
            'plant_model'         => 'required',
            'date_commenced'      => 'required|date',
            'rate_inc_gst'        => 'required',
            'rate_exc_gst'        => 'required',
            'photo'               => 'mimes:jpeg,png,jpg',
            'attachment[]'        => 'mimes:jpeg,png,jpg,pdf,doc,docx',
        ]);

        $project            =  Projects::with('client','pricing_schedules','assign_codes','materials')->find($project_id);
        $plant              =  Plants::with('attachments')->find($id);
        if($project){
            if($request->hasFile('photo')) {
                $fileName                    = time().'_'.$request->photo->getClientOriginalName();
                $path                        = $request->file('photo')->store('public/plant/'.$id);
                $photo                       = basename($path);
            }
            $data = [
                        'project_id'    =>  $project->id,
                        'belong_to'     =>  $request->belong_to,
                        'plant_id'      =>  $request->plant_id,
                        'plant_name'    =>  $request->plant_name,
                        'plant_make'    =>  $request->plant_make,
                        'plant_model'   =>  $request->plant_model,
                        'date_commenced'=>  $request->date_commenced,
                        'rate_inc_gst'  =>  $request->rate_inc_gst,
                        'rate_exc_gst'  =>  $request->rate_exc_gst,
                        'photo'         =>  $photo ?? $plant->photo,
                        'notes'         =>  $request->notes ?? '',
                    ];
            $plant->update($data);
            if($request->hasFile('attachment') && count($request->attachment) > 1) {
                foreach ($request->attachment as $key => $file) {
                    $fileName                    = time().'_'.$file->getClientOriginalName();
                    $path                        = $file->store('public/plant/attachments/'.$id);
                    $attachment                  = basename($path);

                    $name                        = $file->getClientOriginalName();
                    $extension                   = $file->extension();
                    if(in_array($extension,['jpg','jpeg','png'])){
                        $type   = 1;
                    }else{
                        $type   = 2;
                    }

                    $data = [
                                'pid'=>$plant->id,
                                'name'=>$name,
                                'file_path'=>$attachment,
                                'file_extension'=>$extension,
                                'type'=>$type,
                            ];
                    PlantAttachments::create($data);
                }
            }
            if($plant){
                $response  = ['success'=>true,'message'=>'Plant Update Successfully','url'=>route('construction.manager.project.plants.list',$project->id)];
            }else{
                $response  = ['success'=>false,'message'=>'Oops Something went wrong'];
            }
            return $response;
        }
        else{
            abort(401, "Project not found");
        }
    }
    public function DownloadPlant(Request $request, $id){
        $project = Projects::find($id);
        if (!$project) {
            abort(401, "Project not found");
        }
        $plant      =  Plants::with('attachments')->where(['project_id'=>$project->id,'created_by'=>Auth::user()->id])->get();
        $fileName   = $project->project_number.'_plant' . '.xlsx';

        return Excel::download(new PlantExport($plant), $fileName);
    }

}
