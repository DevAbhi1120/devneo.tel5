<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\{Projects, Plants, PlantAttachments, PlantTypes, SupplierCategories, ProjectPlants, PlantCapacities};
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PlantExport;
class PlantController extends Controller
{
    public function getPlantList($id)
    {
        $count = ProjectPlants::where('project_id', $id)->count();
        $project = Projects::with('client', 'pricing_schedules', 'assign_codes', 'materials')->find($id);
        
        // dd($project->toArray());
        if ($project) {
            return view('admin.project.plant.index', compact('project', 'count'));
        } else {
            return view('admin.project.plant.index', compact('project', 'count'));
        }
    }
    public function CreatePlant($id)
    {
        $plant_types = PlantTypes::all();
        $suppliers = SupplierCategories::get()->map->only('name', 'id');
        $project = Projects::with('client', 'pricing_schedules', 'assign_codes', 'materials')->find($id);
        if ($project) {
            return view('admin.project.plant.create', compact('project', 'plant_types', 'suppliers'));
        } else {
            abort(401, "Project not found");
        }
    }
    public function StorePlant(Request $request, $id)
    {
        $this->validate($request, [
            'belong_to' => 'required',
            'plant_id' => 'required',
            'plant_name' => 'required',
            'plant_make' => 'required',
            'plant_model' => 'required',
            'date_commenced' => 'required|date',
            'rate_inc_gst' => 'required',
            'rate_exc_gst' => 'required',
            'photo' => 'required|mimes:jpeg,png,jpg',
            'attachment[]' => 'mimes:jpeg,png,jpg,pdf,doc,docx',
            'plant_type' => 'required|exists:plant_types,id',
            'plant_capacity' => 'required|exists:plant_capacities,id',
        ]);
        $project = Projects::with('client', 'pricing_schedules', 'assign_codes', 'materials')->find($id);
        if ($project) {
            if ($request->hasFile('photo')) {
                $fileName = time() . '_' . $request->photo->getClientOriginalName();
                $path = $request->file('photo')->store('public/plant/' . $id);
                $photo = basename($path);
                $directoryPath = storage_path('app/public/plant/' . $id);
                if (!is_dir($directoryPath)) {
                    mkdir($directoryPath, 0755, true);
                }
                chmod($directoryPath, 0755);
                chmod(storage_path('app/' . $path), 0755);
            }
            $data = [
                'project_id' => $project->id,
                'belong_to' => $request->belong_to,
                'plant_id' => $request->plant_id,
                'plant_name' => $request->plant_name,
                'plant_make' => $request->plant_make,
                'plant_model' => $request->plant_model,
                'date_commenced' => $request->date_commenced,
                'rate_inc_gst' => $request->rate_inc_gst,
                'rate_exc_gst' => $request->rate_exc_gst,
                'photo' => $photo ?? '',
                'notes' => $request->notes ?? '',
                'plant_type' => $request->plant_type,
                'plant_capacity' => $request->plant_capacity,
                'created_by' => Auth::user()->id,
            ];
            $plant = Plants::create($data);
            if ($request->hasFile('attachment')) {
                foreach ($request->attachment as $key => $file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $path = $file->store('public/plant/attachments/' . $id);
                    $attachment = basename($path);
                    $name = $file->getClientOriginalName();
                    $extension = $file->extension();
                    $plantAttachDirectoryPath = storage_path('app/public/plant/attachments/' . $id);
                    if (!is_dir($plantAttachDirectoryPath)) {
                        mkdir($plantAttachDirectoryPath, 0755, true);
                    }
                    chmod($plantAttachDirectoryPath, 0755);
                    chmod(storage_path('app/' . $path), 0755);
                    if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
                        $type = 1;
                    } else {
                        $type = 2;
                    }
                    $data = [
                        'pid' => $plant->id,
                        'name' => $name,
                        'file_path' => $attachment,
                        'file_extension' => $extension,
                        'type' => $type,
                    ];
                    PlantAttachments::create($data);
                }
            }
            if ($plant) {
                $response = ['success' => true, 'message' => 'Plant Added Successfully', 'url' => route('admin.project.plants.list', $project->id)];
            } else {
                $response = ['success' => false, 'message' => 'Oops Something went wrong'];
            }
            return $response;
        } else {
            abort(401, "Project not found");
        }
    }
    public function getPlantDatatableList(Request $request, $id)
    {
        $columns = [
            0 => 'belong_to',
            1 => 'plant_name',
            2 => 'plant_make',
            3 => 'plant_model',
            4 => 'date_commenced',
            5 => 'action'
        ];
        $limit = $request->input('length');
        $start = $request->input('start');
        $dir = $request->input('order.0.dir', 'desc');
        $order = $columns[$request->input('order.0.column', 0)];
        // Base query
        $query = Plants::where('project_id', $id);
        // Apply column-specific filters
        foreach ($columns as $index => $column) {
            $searchValue = $request->input("columns.$index.search.value");
            if (!empty($searchValue)) {
                switch ($index) {
                    case 0:
                        $query->where('belong_to', $searchValue);
                        break;
                    case 1:
                        $query->where('plant_name', 'like', "%{$searchValue}%");
                        break;
                    case 2:
                        $query->where('plant_make', 'like', "%{$searchValue}%");
                        break;
                    case 3:
                        $query->where('plant_model', 'like', "%{$searchValue}%");
                        break;
                    case 4:
                        try {
                            $date = \Carbon\Carbon::parse($searchValue)->format('Y-m-d');
                            $query->whereDate('date_commenced', $date);
                        } catch (\Exception $e) {
                            // Ignore invalid date input
                        }
                        break;
                }
            }
        }
        // Global search
        $globalSearch = $request->input('search.value');
        if (!empty($globalSearch)) {
            $query->where(function ($q) use ($globalSearch) {
                $q->where('belong_to', 'like', "%{$globalSearch}%")
                    ->orWhere('plant_name', 'like', "%{$globalSearch}%")
                    ->orWhere('plant_make', 'like', "%{$globalSearch}%")
                    ->orWhere('plant_model', 'like', "%{$globalSearch}%")
                    ->orWhere('date_commenced', 'like', "%{$globalSearch}%");
            });
        }
        // Get totals
        $totalData = Plants::where('project_id', $id)->count();
        $totalFiltered = $query->count();
        // Pagination & ordering
        $plants = $query->orderBy($order, $dir)
            ->offset($start)
            ->limit($limit)
            ->get();
        // Build response data
        $data = [];
        foreach ($plants as $row) {
            $status = match ($row->status) {
                1, 7 => '<span class="pending">Pending</span>',
                2 => '<span class="approved">Approved</span>',
                3 => '<span class="processed">Processed</span>',
                4 => '<span class="paid">Paid</span>',
                5 => '<span class="overdue">Overdue</span>',
                6 => '<span class="part-paid">Part-Paid</span>',
                default => '<span class="unknown">Unknown</span>',
            };
            $route_url = route('admin.project.edit.plants', [$row->id, $row->project_id]);
            $edit_url = "<a href='{$route_url}' data-toggle='tooltip' title='Edit Plant'>
                        <i class='fa-solid fa-pencil'></i>
                      </a>";
            $data[] = [
                'belong_to' => getPlantBelongTo($row->belong_to),
                'id' => $row->id, // ✅ added for DataTables
                'plant_name' => $row->plant_name,
                'make' => $row->plant_make,
                'model' => $row->plant_model,
                'date_commenced' => $row->date_commenced
                    ? \Carbon\Carbon::parse($row->date_commenced)->format('d-m-Y')
                    : '',
                'action' => $edit_url,
            ];
        }
        // Return JSON for DataTables
        return response()->json([
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data
        ]);
    }
    public function EditPlant($id, $project_id)
    {
        $project = Projects::with('client', 'pricing_schedules', 'assign_codes', 'materials')->find($project_id);
        $plant_types = PlantTypes::all();
        $suppliers = SupplierCategories::get()->map->only('name', 'id');
        $plant = Plants::with('attachments')->find($id);
        $plant_capacities = PlantCapacities::where('plant_type_id', $plant->plant_type)->get();
        if ($project) {
            return view('admin.project.plant.edit', compact('project', 'plant_types', 'suppliers', 'plant', 'plant_capacities'));
        } else {
            abort(401, "Project not found");
        }
    }
    public function DeleteAttachment(Request $request, $project_id)
    {
        $attachment = PlantAttachments::find($request->attachment_id);
        if ($attachment) {
            $file = 'plant/attachments/' . $project_id . '/' . $attachment->file_path;
            Storage::disk('public')->delete($file);
            $attachment->delete();
            $respones = ['success' => true, 'message' => 'Attachment delete successfully.'];
        } else {
            $respones = ['success' => false, 'message' => 'Oops Something went wrong.'];
        }
        return $respones;
    }
    public function UpdatePlant(Request $request, $id, $project_id)
    {
        $this->validate($request, [
            'belong_to' => 'required',
            'plant_id' => 'required',
            'plant_name' => 'required',
            'plant_make' => 'required',
            'plant_model' => 'required',
            'date_commenced' => 'required|date',
            'rate_inc_gst' => 'required',
            'rate_exc_gst' => 'required',
            'photo' => 'mimes:jpeg,png,jpg',
            'attachment[]' => 'mimes:jpeg,png,jpg,pdf,doc,docx',
            'plant_type' => 'required|exists:plant_types,id',
            'plant_capacity' => 'required|exists:plant_capacities,id',
        ]);
        $project = Projects::with('client', 'pricing_schedules', 'assign_codes', 'materials')->find($project_id);
        $plant = Plants::with('attachments')->find($id);
        if ($project) {
            if ($request->hasFile('photo')) {
                $fileName = time() . '_' . $request->photo->getClientOriginalName();
                $path = $request->file('photo')->store('public/plant/' . $project_id);
                $photo = basename($path);
                $plantDirectoryPathUpdate = storage_path('app/public/plant/' . $project_id);
                if (!is_dir($plantDirectoryPathUpdate)) {
                    mkdir($plantDirectoryPathUpdate, 0755, true);
                }
                chmod($plantDirectoryPathUpdate, 0755);
                chmod(storage_path('app/' . $path), 0755);
            }
            $data = [
                'project_id' => $project->id,
                'belong_to' => $request->belong_to,
                'plant_id' => $request->plant_id,
                'plant_name' => $request->plant_name,
                'plant_make' => $request->plant_make,
                'plant_model' => $request->plant_model,
                'date_commenced' => $request->date_commenced,
                'rate_inc_gst' => $request->rate_inc_gst,
                'rate_exc_gst' => $request->rate_exc_gst,
                'photo' => $photo ?? $plant->photo,
                'notes' => $request->notes ?? '',
                'plant_type' => $request->plant_type,
                'plant_capacity' => $request->plant_capacity,
            ];
            $plant->update($data);
            if ($request->hasFile('attachment')) {
                foreach ($request->attachment as $key => $file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $path = $file->store('public/plant/attachments/' . $project_id);
                    $attachment = basename($path);
                    $name = $file->getClientOriginalName();
                    $extension = $file->extension();
                    $plantAttachDirectoryPathUpdate = storage_path('app/public/plant/attachments/' . $project_id);
                    if (!is_dir($plantAttachDirectoryPathUpdate)) {
                        mkdir($plantAttachDirectoryPathUpdate, 0755, true);
                    }
                    chmod($plantAttachDirectoryPathUpdate, 0755);
                    chmod(storage_path('app/' . $path), 0755);
                    if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
                        $type = 1;
                    } else {
                        $type = 2;
                    }
                    $data = [
                        'pid' => $plant->id,
                        'name' => $name,
                        'file_path' => $attachment,
                        'file_extension' => $extension,
                        'type' => $type,
                    ];
                    PlantAttachments::create($data);
                }
            }
            if ($plant) {
                $response = ['success' => true, 'message' => 'Plant Update Successfully', 'url' => route('admin.project.plants.list', $project->id)];
            } else {
                $response = ['success' => false, 'message' => 'Oops Something went wrong'];
            }
            return $response;
        } else {
            abort(401, "Project not found");
        }
    }
    public function DownloadPlant(Request $request, $id)
    {
        $project = Projects::find($id);
        if (!$project) {
            abort(401, "Project not found");
        }
        $plant = Plants::with('attachments')->where(['project_id' => $project->id, 'created_by' => Auth::user()->id])->get();
        $fileName = $project->project_number . '_plant' . '.xlsx';
        return Excel::download(new PlantExport($plant), $fileName);
    }
    public function getCapacityList(Request $request)
    {
        $asset_type_id = $request->asset_type_id;
        if (!$asset_type_id) {
            return response()->json(['success' => false, 'message' => 'Invalid type ID']);
        }
        $capacities = PlantCapacities::where('plant_type_id', $asset_type_id)->get();
        return response()->json(['success' => true, 'capacities' => $capacities]);
    }
}