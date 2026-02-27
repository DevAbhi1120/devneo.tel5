<?php
namespace App\Http\Controllers\AccountAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\{Dockets,SubContractors,SupplierCategories};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DocketExport;

class DocketController extends Controller
{
    public function index(Request $request, $id = null){
        $dockets = Dockets::with('supplier_name')->orderBy('id','DESC')->paginate(20);
        return view('account_admin.docket.index',compact('dockets','id'));
    }
    
    public function exportDocketExcel($id =null){
        return Excel::download(new DocketExport($id), 'docket.xlsx');
    }

    public function create(){
        $subcontractors = SubContractors::with('sub_business_name')->get();
        $suppliers      = SupplierCategories::get()->map->only('name', 'id');
        $job_codes      = getJobNumbers();
        return view('account_admin.docket.create',compact('subcontractors','suppliers','job_codes'));
    }

    public function edit($id){
        $docket = Dockets::find($id);
        if($docket){
            $subcontractors = SubContractors::with('sub_business_name')->get();
            $suppliers      = SupplierCategories::get()->map->only('name', 'id');
            $job_codes      = getJobNumbers();
            return view('account_admin.docket.edit',compact('docket','subcontractors','suppliers','job_codes'));
        }else{
            abort(404, "docket not found");
        }
    }

    public function store(Request $request){
        $this->validate($request, [
            'docket_date'            => 'required|date',
            'supplier'               => 'required|exists:supplier_categories,id',
            'job_code'               => 'required',
            'sub_contractor'         => 'required|string',
            'is_invoice'             => 'required|in:1,0',
            'docket_number'         =>'required',
            'category'              =>'required',
        ]);

        if ($request->hasFile('docket_file')) {
            $directory = 'public/docket_file/' . $request->docket_number;
            if (!Storage::exists($directory)) {
                Storage::makeDirectory($directory);
                $directoryPath = Storage::path($directory);
                if (File::exists($directoryPath)) {
                    chmod($directoryPath, 0777);
                }
            }
            $file = $directory . '/' . $request->docket_number;
            Storage::delete($file);

            $fileName = time() . '_' . $request->docket_file->getClientOriginalName();
            $path = $request->file('docket_file')->storeAs($directory, $fileName);
            $docket_file = basename($path);
        }
        $data = [
            'docket_number'         =>$request->docket_number,
            'docket_date'          =>  \Carbon\Carbon::parse($request->docket_date)->format('Y-m-d'),
            'supplier'             => $request->supplier,
            'job_code'             => $request->job_code,
            'sub_contractor'       => $request->sub_contractor,
            'category'              =>$request->category,
            'notes'                => $request->notes ?? '', 
            'docket_file'           =>$docket_file ?? '',
            'submitted_date'         =>$request->submitted_date,
            'is_invoice'           => $request->is_invoice,  
            'created_by'           => Auth::user()->id,
            'updated_by'           => Auth::user()->id,
        ];
        $docket = Dockets::create($data);
        if($docket){
            return redirect()->route('account.admin.docket.index')
                        ->with('success','Docket Added successfully');
        }
    }

    public function Update(Request $request, $id){
        $this->validate($request, [
            'docket_number'        => 'required',
            'docket_date'          => 'required|date',
            'supplier'             => 'required|exists:supplier_categories,id',
            'job_code'             => 'required',
            'sub_contractor'       => 'required|string',
            'is_invoice'           => 'required|in:1,0',
            'category'             => 'required',
        ]);
        $docket = Dockets::find($id);
        if (!$docket) {
            abort(404, "Docket not found");
        }
        $oldDocketNumber = $docket->docket_number;
        $newDocketNumber = $request->docket_number;
        if ($request->hasFile('docket_file')) {
            $directory = 'public/docket_file/' . $newDocketNumber;
            if (!Storage::exists($directory)) {
                Storage::makeDirectory($directory);
                $directoryPath = Storage::path($directory);
                if (File::exists($directoryPath)) {
                    chmod($directoryPath, 0755);
                }
            }
            $file = $directory . '/' . $docket->docket_file;
            if (Storage::exists($file)) {
                Storage::delete($file);
            }
            $fileName = time() . '_' . $request->docket_file->getClientOriginalName();
            $path = $request->file('docket_file')->storeAs($directory, $fileName);
            $docket_file = basename($path);
        } else {
            $docket_file = $docket->docket_file;
        }
        if ($oldDocketNumber !== $newDocketNumber) {
            $oldDirectory = 'public/docket_file/' . $oldDocketNumber;
            $newDirectory = 'public/docket_file/' . $newDocketNumber;
            if (!Storage::exists($newDirectory)) {
                Storage::makeDirectory($newDirectory);
                $newDirectoryPath = Storage::path($newDirectory);
                if (File::exists($newDirectoryPath)) {
                    chmod($newDirectoryPath, 0755);
                }
            }
            if (Storage::exists($oldDirectory . '/' . $docket_file)) {
                Storage::move($oldDirectory . '/' . $docket_file, $newDirectory . '/' . $docket_file);
            }
            if (Storage::exists($oldDirectory) && Storage::files($oldDirectory) == []) {
                Storage::deleteDirectory($oldDirectory);
            }
        }
        $data = [
            'docket_number'       => $newDocketNumber,
            'docket_date'         => \Carbon\Carbon::parse($request->docket_date)->format('Y-m-d'),
            'supplier'            => $request->supplier,
            'job_code'            => $request->job_code,
            'sub_contractor'      => $request->sub_contractor,
            'notes'               => $request->notes ?? '',
            'category'            => $request->category,
            'docket_file'         => $docket_file,
            'submitted_date'      => $request->submitted_date,
            'is_invoice'          => $request->is_invoice,
            'updated_by'          => Auth::user()->id,
        ];
        if ($docket->update($data)) {
            return redirect()->route('account.admin.docket.index')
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
            return view('account_admin.docket.show',compact('docket','subcontractors','suppliers','job_codes'));
        } else {
            abort(404, "docket not found");
        }
    }
}

