<?php



namespace App\Http\Controllers\Contract;



use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;

use App\Models\{User,Dockets,SubContractors,SupplierCategories};

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;



class DocketController extends Controller

{

    public function index(){

        $dockets = Dockets::where('created_by',Auth::user()->id)->with('supplier_name')->orderBy('id','DESC')->paginate(20);

        return view('contract.docket.index',compact('dockets'));

    }

    public function create(){

        $subcontractors = SubContractors::with('sub_business_name')->get();

        $suppliers      = SupplierCategories::get()->map->only('name', 'id');

        $job_codes      = getJobNumbers();

        

        return view('contract.docket.create',compact('subcontractors','suppliers','job_codes'));

    }

    public function edit($id){

        $docket = Dockets::find($id);

        if($docket){

            

            $subcontractors = SubContractors::with('sub_business_name')->get();

            $suppliers      = SupplierCategories::get()->map->only('name', 'id');

            $job_codes      = getJobNumbers();

        

            return view('contract.docket.edit',compact('docket','subcontractors','suppliers','job_codes'));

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

            // Ensure the directory exists and create it if necessary
            if (!Storage::exists($directory)) {
                Storage::makeDirectory($directory);

                // Get the physical path of the directory
                $directoryPath = Storage::path($directory);

                // Set permissions (0777 for full access)
                if (File::exists($directoryPath)) {
                    chmod($directoryPath, 0777);
                }
            }

            // Delete the old file if it exists
            $file = $directory . '/' . $request->docket_number;
            Storage::delete($file);

            // Store the new file
            $fileName = time() . '_' . $request->docket_file->getClientOriginalName();
            $path = $request->file('docket_file')->storeAs($directory, $fileName);

            // Get the base name of the stored file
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

            return redirect()->route('contract.docket.index')

                        ->with('success','Docket Added successfully');

        }

        

    }

    

    public function Update(Request $request, $id)
    {
        // Validate the request
        $this->validate($request, [
            'docket_number'        => 'required',
            'docket_date'          => 'required|date',
            'supplier'             => 'required|exists:supplier_categories,id',
            'job_code'             => 'required',
            'sub_contractor'       => 'required|string',
            'is_invoice'           => 'required|in:1,0',
            'category'             => 'required',
        ]);

        // Find the docket
        $docket = Dockets::find($id);

        if (!$docket) {
            abort(404, "Docket not found");
        }

        // Check if docket_number has changed
        $oldDocketNumber = $docket->docket_number;
        $newDocketNumber = $request->docket_number;

        // Handle file upload if a new file is provided
        if ($request->hasFile('docket_file')) {
            $directory = 'public/docket_file/' . $newDocketNumber;

            // Ensure the new directory exists
            if (!Storage::exists($directory)) {
                Storage::makeDirectory($directory);
                $directoryPath = Storage::path($directory);

                // Set permissions (755 for full access except write for group and others)
                if (File::exists($directoryPath)) {
                    chmod($directoryPath, 0755);
                }
            }

            // Delete the old file if necessary
            $file = $directory . '/' . $docket->docket_file;
            if (Storage::exists($file)) {
                Storage::delete($file);
            }

            // Store the new file
            $fileName = time() . '_' . $request->docket_file->getClientOriginalName();
            $path = $request->file('docket_file')->storeAs($directory, $fileName);
            $docket_file = basename($path);
        } else {
            // Keep the old file if no new file is uploaded
            $docket_file = $docket->docket_file;
        }

        // Move the existing file to a new directory if docket_number is changed
        if ($oldDocketNumber !== $newDocketNumber) {
            $oldDirectory = 'public/docket_file/' . $oldDocketNumber;
            $newDirectory = 'public/docket_file/' . $newDocketNumber;

            // Create the new directory if it doesn't exist
            if (!Storage::exists($newDirectory)) {
                Storage::makeDirectory($newDirectory);
                $newDirectoryPath = Storage::path($newDirectory);

                // Set permissions (755 for full access except write for group and others)
                if (File::exists($newDirectoryPath)) {
                    chmod($newDirectoryPath, 0755);
                }
            }

            // Move the file to the new directory if it exists
            if (Storage::exists($oldDirectory . '/' . $docket_file)) {
                Storage::move($oldDirectory . '/' . $docket_file, $newDirectory . '/' . $docket_file);
            }

            // After moving, delete the old directory if it's empty
            if (Storage::exists($oldDirectory) && Storage::files($oldDirectory) == []) {
                Storage::deleteDirectory($oldDirectory);
            }
        }

        // Update the docket data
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

        // Update the docket record
        if ($docket->update($data)) {
            return redirect()->route('contract.docket.index')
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

            return view('contract.docket.show',compact('docket','subcontractors','suppliers','job_codes'));

        }else{

            abort(404, "docket not found");

        }

    }

    

}

