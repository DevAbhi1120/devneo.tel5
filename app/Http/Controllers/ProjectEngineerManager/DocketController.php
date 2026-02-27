<?php
namespace App\Http\Controllers\ProjectEngineerManager;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\{User,Dockets,SubContractors,SupplierCategories,Projects,InvoiceProcess};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DocketExport;

class DocketController extends Controller
{
    public function index(Request $request, $id = null){
        // $dockets = Dockets::where('created_by',Auth::user()->id)->with('supplier_name')->orderBy('id','DESC')->paginate(20);
        $dockets =  Dockets::where(function($query) {
                $query->where('manager_id', Auth::id())
                    ->orWhere('created_by', Auth::id());
            })
            ->with('supplier_name')
            ->orderBy('id', 'DESC')
            ->paginate(20);
        return view('project_engineer.docket.index',compact('dockets','id'));
    }

    public function create(){
        $subcontractors = SubContractors::with('sub_business_name')->get();
        $suppliers      = SupplierCategories::get()->map->only('name', 'id');
        $job_codes      = getJobNumbers();
        $managers       = User::whereHas('roles', function($q){
                                $q->whereIn('roles.id', [1,4,8,7]);
                            })
                            ->where('id', '!=', Auth::id())
                            ->get();
        return view('project_engineer.docket.create',compact('subcontractors','suppliers','job_codes','managers'));
    }

    public function exportDocketExcel($id =null){
        return Excel::download(new DocketExport($id), 'docket.xlsx');
    }

    public function edit($id){
        $docket = Dockets::find($id);
        if($docket){
            $subcontractors = SubContractors::with('sub_business_name')->get();
            $suppliers      = SupplierCategories::get()->map->only('name', 'id');
            $job_codes      = getJobNumbers();
            $invoices = InvoiceProcess::where('approved_status','approved')->get();
            $managers = User::whereHas('roles', function($q){
                        $q->whereIn('roles.id', [1,4,7,8,9]);
                    })->get();
            $project_codes = Projects::select('projects.id','projects.project_number')->get();
            return view('project_engineer.docket.edit',compact('docket','subcontractors','suppliers','job_codes','managers','project_codes','invoices'));
        }else{
            abort(404, "docket not found");
        }
    }
    // public function edit($id){
    //     $docket = Dockets::find($id);
    //     if($docket){
    //         $subcontractors = SubContractors::with('sub_business_name')->get();
    //         $suppliers      = SupplierCategories::get()->map->only('name', 'id');
    //         $job_codes      = getJobNumbers();
    //         $managers = User::whereHas('roles', function($q){
    //                     $q->whereIn('roles.id', [1,4,7,8,9]);
    //                 })->get();
    //         $project_codes = Projects::select('projects.id','projects.project_number')->get();
    //         return view('project_engineer.docket.edit',compact('docket','subcontractors','suppliers','job_codes','managers','project_codes'));
    //     }else{
    //         abort(404, "docket not found");
    //     }
    // }

    public function store(Request $request){
        $this->validate($request, [
            'docket_number'      => 'required|string|unique:dockets,docket_number',
            'docket_date'        => 'required|date',
            'supplier'           => 'required|exists:supplier_categories,id',
            'submitted_date'     => 'required|date',
            'job_code'           => 'required|string',
            'sub_contractor'     => 'required|string',
            'is_invoice'         => 'required|in:1,0',
            'category'           => 'required|string',
            'manager_id'         => 'required|string',
            'docket_file'        => 'required|array',
            'docket_file.*'      => 'file|mimes:pdf,jpg,jpeg,png',
            'e_signature_file'   => 'required|file|mimes:png,jpg,jpeg,pdf,doc,docx',
            'notes'              => 'nullable|string', 
        ]);

        $docket_file_names = [];

        if ($request->hasFile('docket_file')) {
            $directory = 'public/docket_file/' . $request->docket_number;

            if (!Storage::exists($directory)) {
                Storage::makeDirectory($directory);
                $directoryPath = Storage::path($directory);
                if (File::exists($directoryPath)) {
                    chmod($directoryPath, 0755);
                }
            }

            foreach ($request->file('docket_file') as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs($directory, $fileName);
                $docket_file_names[] = basename($path);
            }
        }
        if ($request->hasFile('e_signature_file')) {
            $directory = 'public/docket_file/' . $request->docket_number;
            if (!Storage::exists($directory)) {
                Storage::makeDirectory($directory);
                $directoryPath = Storage::path($directory);
                if (File::exists($directoryPath)) {
                    chmod($directoryPath, 0755);
                }
            }
            $file = $directory . '/' . $request->docket_number;
            Storage::delete($file);
            $fileName = time() . '_' . $request->e_signature_file->getClientOriginalName();
            $path = $request->file('e_signature_file')->storeAs($directory, $fileName);
            $e_signature_file = basename($path);
        }
        $data = [
            'docket_number'        => $request->docket_number,
            'docket_date'          => \Carbon\Carbon::parse($request->docket_date)->format('Y-m-d'),
            'supplier'             => $request->supplier,
            'manager_id'           => $request->manager_id ?? '', 
            'job_code'             => $request->job_code,
            'sub_contractor'       => $request->sub_contractor,
            'category'             => $request->category,
            'notes'                => $request->notes ?? '', 
            'docket_file'          => json_encode($docket_file_names) ?? '',
            'e_signature_file'     => $e_signature_file ?? '',
            'submitted_date'       => $request->submitted_date,
            'is_invoice'           => $request->is_invoice,  
            'created_by'           => Auth::user()->id,
            'updated_by'           => Auth::user()->id,
        ];
        $docket = Dockets::create($data);
        if($docket){
            return redirect()->route('project.engineer.docket.index')
                        ->with('success','Docket Added successfully');
        }
    }

    // public function Update(Request $request, $id)
    // {
    //     $docket = Dockets::find($id);
    //     if (!$docket) {
    //         abort(404, "Docket not found");
    //     }
    //     $existingFiles = is_array($docket->docket_file)
    //     ? $docket->docket_file
    //     : (json_decode($docket->docket_file, true) ?? explode(',', $docket->docket_file));

    //     $validator = Validator::make($request->all(), [
    //         'docket_number'      => 'required|string|unique:dockets,docket_number,' . $id,
    //         'docket_date'        => 'required|date',
    //         'supplier'           => 'required|exists:supplier_categories,id',
    //         'submitted_date'     => 'required|date',
    //         'job_code'           => 'required|string',
    //         'sub_contractor'     => 'required|string',
    //         'is_invoice'         => 'required|in:1,0',
    //         'category'           => 'required|string',
    //         'manager_id'         => 'required|string',
    //         'docket_file'        => 'nullable|array',
    //         'docket_file.*'      => 'file|mimes:pdf,jpg,jpeg,png',
    //         'invoice_id'         => 'required',
    //         // 'e_signature_file'   => 'nullable|file|mimes:png,jpg,jpeg,pdf,doc,docx',
    //         'e_signature_file'   => [
    //             function ($attribute, $value, $fail) use ($docket, $request) {
    //                 if (!$value && !$docket->e_signature_file && !$request->hasFile('e_signature_file')) {
    //                     $fail('The ' . $attribute . ' is required.');
    //                 }
    //             },
    //             'file',
    //             'mimes:png,jpg,jpeg,pdf,doc,docx',
    //         ],
    //         'notes'              => 'nullable|string', 
    //     ]);

    //     if (!$request->hasFile('docket_file') && empty($existingFiles)) {
    //         $validator->after(function ($validator) {
    //             $validator->errors()->add('docket_file', 'Please upload docket file');
    //         });
    //     }
    //     $validator->validate();
    //     $oldDocketNumber = $docket->docket_number;
    //     $newDocketNumber = $request->docket_number;
    //     $docketFiles = json_decode($docket->docket_file, true) ?? [];
    //     if ($request->hasFile('docket_file')) {
    //         $directory = 'public/docket_file/' . $newDocketNumber;
    //         if (!Storage::exists($directory)) {
    //             Storage::makeDirectory($directory);
    //             $directoryPath = Storage::path($directory);
    //             if (File::exists($directoryPath)) {
    //                 chmod($directoryPath, 0755);
    //             }
    //         }
    //         foreach ($request->file('docket_file') as $file) {
    //             $fileName = time() . '_' . $file->getClientOriginalName();
    //             $path = $file->storeAs($directory, $fileName);
    //             $docketFiles[] = basename($path);
    //         }
    //     }

    //     $e_signature_file = $docket->e_signature_file; 
    //     if ($request->hasFile('e_signature_file')) {
    //         $directory = 'public/docket_file/' . $newDocketNumber;
    //         if (!Storage::exists($directory)) {
    //             Storage::makeDirectory($directory);
    //             $directoryPath = Storage::path($directory);
    //             if (File::exists($directoryPath)) {
    //                 chmod($directoryPath, 0755);
    //             }
    //         }

    //         $oldFilePath = $directory . '/' . $e_signature_file;
    //         if (Storage::exists($oldFilePath)) {
    //             Storage::delete($oldFilePath);
    //         }

    //         $fileName = time() . '_' . $request->e_signature_file->getClientOriginalName();
    //         $path = $request->file('e_signature_file')->storeAs($directory, $fileName);
    //         $e_signature_file = basename($path);
    //     }

    //     $approval_e_signature_file = $docket->approval_e_signature_file; 
    //     if ($request->hasFile('approval_e_signature_file')) {
    //         $directory = 'public/docket_file/' . $newDocketNumber;
    //         if (!Storage::exists($directory)) {
    //             Storage::makeDirectory($directory);
    //             $directoryPath = Storage::path($directory);
    //             if (File::exists($directoryPath)) {
    //                 chmod($directoryPath, 0755);
    //             }
    //         }

    //         $oldFilePath = $directory . '/' . $approval_e_signature_file;
    //         if (Storage::exists($oldFilePath)) {
    //             Storage::delete($oldFilePath);
    //         }

    //         $fileName = time() . '_' . $request->approval_e_signature_file->getClientOriginalName();
    //         $path = $request->file('approval_e_signature_file')->storeAs($directory, $fileName);
    //         $approval_e_signature_file = basename($path);
    //     }

    //     if ($oldDocketNumber !== $newDocketNumber) {
    //         $oldDirectory = 'public/docket_file/' . $oldDocketNumber;
    //         $newDirectory = 'public/docket_file/' . $newDocketNumber;

    //         if (!Storage::exists($newDirectory)) {
    //             Storage::makeDirectory($newDirectory);
    //             $newDirectoryPath = Storage::path($newDirectory);
    //             if (File::exists($newDirectoryPath)) {
    //                 chmod($newDirectoryPath, 0755);
    //             }
    //         }

    //         foreach ($docketFiles as $file) {
    //             if (Storage::exists($oldDirectory . '/' . $file)) {
    //                 Storage::move($oldDirectory . '/' . $file, $newDirectory . '/' . $file);
    //             }
    //         }

    //         if ($approval_e_signature_file && Storage::exists($oldDirectory . '/' . $approval_e_signature_file)) {
    //             Storage::move($oldDirectory . '/' . $approval_e_signature_file, $newDirectory . '/' . $approval_e_signature_file);
    //         }

    //         if ($e_signature_file && Storage::exists($oldDirectory . '/' . $e_signature_file)) {
    //             Storage::move($oldDirectory . '/' . $e_signature_file, $newDirectory . '/' . $e_signature_file);
    //         }

    //         if (Storage::exists($oldDirectory) && empty(Storage::files($oldDirectory))) {
    //             Storage::deleteDirectory($oldDirectory);
    //         }
    //     }

    //     if(isset($request->is_invoice) && $request->is_invoice){
    //         $updateStatus = 3;
    //     } else {
    //         $updateStatus = $request->status;
    //     }

    //     $data = [
    //         'docket_number'             => $newDocketNumber,
    //         'docket_date'               => \Carbon\Carbon::parse($request->docket_date)->format('Y-m-d'),
    //         'invoice_id'                => $request->invoice_id,
    //         'supplier'                  => $request->supplier,
    //         'job_code'                  => $request->job_code,
    //         'sub_contractor'            => $request->sub_contractor,
    //         'notes'                     => $request->notes ?? '',
    //         'category'                  => $request->category,
    //         'submitted_date'            => $request->submitted_date,
    //         'is_invoice'                => $request->is_invoice,
    //         'status'                    => $updateStatus,
    //         'updated_by'                => Auth::user()->id,
    //         'manager_id'                => $request->manager_id ?? '',
    //         'project_number'            => $request->project_number ?? '',
    //         'docket_file'               => json_encode($docketFiles),
    //         'e_signature_file'          => $e_signature_file,
    //         'approval_e_signature_file' => $approval_e_signature_file
    //     ];

    //     if ($docket->update($data)) {
    //         return redirect()->route('project.engineer.docket.index')
    //             ->with('success', 'Docket updated successfully');
    //     } else {
    //         return redirect()->back()->with('error', 'Failed to update docket');
    //     }
    // }

    public function Update(Request $request, $id)
    {
        $docket = Dockets::find($id);
        if (!$docket) {
            abort(404, "Docket not found");
        }
        $existingFiles = is_array($docket->docket_file)
        ? $docket->docket_file
        : (json_decode($docket->docket_file, true) ?? explode(',', $docket->docket_file));

        $validator = Validator::make($request->all(), [
            'invoice_id'         => 'required',
        ]);

        if (!$request->hasFile('docket_file') && empty($existingFiles)) {
            $validator->after(function ($validator) {
                $validator->errors()->add('docket_file', 'Please upload docket file');
            });
        }
        $validator->validate();
        $oldDocketNumber = $docket->docket_number;
        $newDocketNumber = $request->docket_number;
        $docketFiles = json_decode($docket->docket_file, true) ?? [];
        if ($request->hasFile('docket_file')) {
            $directory = 'public/docket_file/' . $oldDocketNumber;
            if (!Storage::exists($directory)) {
                Storage::makeDirectory($directory);
                $directoryPath = Storage::path($directory);
                if (File::exists($directoryPath)) {
                    chmod($directoryPath, 0755);
                }
            }
            foreach ($request->file('docket_file') as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs($directory, $fileName);
                $docketFiles[] = basename($path);
            }
        }

        $e_signature_file = $docket->e_signature_file; 
        if ($request->hasFile('e_signature_file')) {
            $directory = 'public/docket_file/' . $oldDocketNumber;
            if (!Storage::exists($directory)) {
                Storage::makeDirectory($directory);
                $directoryPath = Storage::path($directory);
                if (File::exists($directoryPath)) {
                    chmod($directoryPath, 0755);
                }
            }

            $oldFilePath = $directory . '/' . $e_signature_file;
            if (Storage::exists($oldFilePath)) {
                Storage::delete($oldFilePath);
            }

            $fileName = time() . '_' . $request->e_signature_file->getClientOriginalName();
            $path = $request->file('e_signature_file')->storeAs($directory, $fileName);
            $e_signature_file = basename($path);
        }

        $approval_e_signature_file = $docket->approval_e_signature_file;

        if ($request->hasFile('approval_e_signature_file')) {
            $directory = 'public/docket_file/' . $oldDocketNumber;

            if (!Storage::exists($directory)) {
                Storage::makeDirectory($directory);
                $directoryPath = Storage::path($directory);
                if (File::exists($directoryPath)) {
                    chmod($directoryPath, 0755);
                }
            }

            // Delete old file if exists
            if (!empty($approval_e_signature_file)) {
                $oldFilePath = $directory . '/' . $approval_e_signature_file;
                if (Storage::exists($oldFilePath)) {
                    Storage::delete($oldFilePath);
                }
            }

            // Store new file
            $fileName = time() . '_' . $request->approval_e_signature_file->getClientOriginalName();
            $path = $request->file('approval_e_signature_file')->storeAs($directory, $fileName);
            $approval_e_signature_file = basename($path);
        }

        if(isset($request->is_invoice) && $request->is_invoice){
            $updateStatus = 3;
        } else {
            $updateStatus = $request->status;
        }

        $data = [
            'docket_number'             => $request->docket_number ?? $docket['docket_number'],
            'docket_date'               => \Carbon\Carbon::parse($request->docket_date)->format('Y-m-d') ?? $docket['docket_number'],
            'invoice_id'                => $request->invoice_id ?? $docket['invoice_id'],
            'supplier'                  => $request->supplier ?? $docket['supplier'],
            'job_code'                  => $request->job_code ?? $docket['job_code'],
            'sub_contractor'            => $request->sub_contractor ?? $docket['sub_contractor'],
            'notes'                     => $request->notes ?? $docket['notes'],
            'category'                  => $request->category ?? $docket['category'],
            'submitted_date'            => $request->submitted_date ?? $docket['submitted_date'],
            'is_invoice'                => $request->is_invoice ?? $docket['is_invoice'],
            'status'                    => $updateStatus,
            'updated_by'                => Auth::user()->id,
            'manager_id'                => $request->manager_id ?? $docket['manager_id'],
            'project_number'            => $request->project_number ?? $docket['project_number'],
            'docket_file'               => json_encode($docketFiles),
            'e_signature_file'          => $e_signature_file,
            'approval_e_signature_file' => $approval_e_signature_file
        ];

        if ($docket->update($data)) {
            return redirect()->route('project.engineer.docket.index')
                ->with('success', 'Docket updated successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to update docket');
        }
    }

    public function show(Request $request,$id){
        $docket = Dockets::find($id);
        if($docket){
            $subcontractors = SubContractors::with('sub_business_name')->get();
            $suppliers      = SupplierCategories::get()->map->only('name', 'id');
            $job_codes      = getJobNumbers();
            $managers = User::whereHas('roles', function($q){
                        $q->whereIn('roles.id', [1,4,7,8,9]);
                    })->get();
            $project_codes = Projects::select('projects.id','projects.project_number')->get();
            $invoices = InvoiceProcess::where('approved_status','approved')->get();
            return view('project_engineer.docket.show',compact('docket','subcontractors','suppliers','job_codes','managers','project_codes','invoices'));
        }else{
            abort(404, "docket not found");
        }
    }
}

