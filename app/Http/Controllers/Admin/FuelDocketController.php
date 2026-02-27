<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{FuelDockets,Projects,Supplier};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FuelDocketExport;
use Illuminate\Support\Facades\DB;

class FuelDocketController extends Controller
{
    public function index($id = null){
        if($id){
            $dockets = FuelDockets::where('project_id',$id)->with('supplier_name')->orderBy('id','DESC')->paginate(20);
        } else {
            $dockets = FuelDockets::with('supplier_name')->orderBy('id','DESC')->paginate(20);
        }
        return view('admin.fueldocket.index',compact('dockets','id'));
    }

    public function create(){
        // $suppliers      = SupplierCategories::get()->map->only('name', 'id');
        $suppliers      = Supplier::get()->map->only('supplier_name', 'id');
        $projects       = Projects::get()->map->only('id','project_number');
        return view('admin.fueldocket.create',compact('suppliers','projects'));
    }

    public function edit($id){
        $docket = FuelDockets::find($id);
        if($docket){
            $suppliers      = Supplier::get()->map->only('supplier_name', 'id');
            $projects       = Projects::get()->map->only('id','project_number');
            return view('admin.fueldocket.edit',compact('docket','suppliers','projects'));
        }else{
            abort(404, "docket not found");
        }
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name'                     => 'required|string|max:255',
            'email'                    => 'required|email|max:255',
            'date_of_purchase'         => 'nullable|date',
            'time_of_purchase'         => 'nullable',
            'name_on_card'             => 'nullable|string|max:255',
            'card_last_digit'          => 'nullable|string|size:4',
            'supplier_distributor'     => 'required',
            'service_station_location' => 'nullable|string|max:255',

            // --- purchase block fields (arrays)
            'project_number'              => 'required|array|min:1',
            'project_number.*'            => 'required|string|max:100',
            'asset_filled'                => 'required|array|min:1',
            'asset_filled.*'              => 'required|string|max:100',
            'asset_number'                => 'required|array|min:1',
            'asset_number.*'              => 'required|string|max:100',
            'registration_number'         => 'required|array|min:1',
            'registration_number.*'       => 'required|string|max:100',
            'fuel_type'                   => 'required|array|min:1',
            'fuel_type.*'                 => 'required|string|max:100',
            'litres'                      => 'required|array|min:1',
            'litres.*'                    => 'required|numeric|min:0',
            'cost'                        => 'required|array|min:1',
            'cost.*'                      => 'required|numeric|min:0',
            'odometer_reading'            => 'required|array|min:1',
            'odometer_reading.*'          => 'required|numeric|min:0',
            'upload_photo_of_receipt'     => 'required|array|min:1',
            'upload_photo_of_receipt.*'   => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',

            'notes'                       => 'nullable|string|max:5000',
        ]);

        $numberOfPurchases = count($request->fuel_type);

        DB::beginTransaction();
        try {
            // parent docket
            $docket = FuelDockets::create([
                'name'                     => $request->name,
                'email'                    => $request->email,
                'date_of_purchase'         => $request->date_of_purchase ? Carbon::parse($request->date_of_purchase)->format('Y-m-d') : null,
                'time_of_purchase'         => $request->time_of_purchase,
                'name_on_card'             => $request->name_on_card,
                'card_last_digit'          => $request->card_last_digit,
                'supplier_id'              => $request->supplier_distributor,
                'service_station_location' => $request->service_station_location,
                'notes'                    => $request->notes ?? '',
                'status'                   => 0,
                'created_by'               => auth()->id(),
                'updated_by'               => auth()->id(),
                'created_at'               => now(),
                'updated_at'               => now(),
            ]);

            $purchaseDetails = [];

            for ($i = 0; $i < $numberOfPurchases; $i++) {
                $receiptFileName = null;
                if ($request->hasFile("upload_photo_of_receipt.$i")) {
                    $file = $request->file("upload_photo_of_receipt.$i");
                    $receiptFileName = $this->storeReceiptFile($file, $docket->id, $i);
                }

                $purchaseDetails[] = [
                    'project_number'          => $request->project_number[$i],
                    'asset_filled'            => $request->asset_filled[$i],
                    'asset_number'            => $request->asset_number[$i],
                    'registration_number'     => $request->registration_number[$i],
                    'fuel_type'               => $request->fuel_type[$i],
                    'litres'                  => $request->litres[$i],
                    'cost'                    => $request->cost[$i],
                    'odometer_reading'        => $request->odometer_reading[$i],
                    'upload_photo_of_receipt' => $receiptFileName,
                ];
            }

            $docket->purchase_details = $purchaseDetails; // JSON cast column
            $docket->save();

            DB::commit();

            return redirect()->route('admin.fueldocket.index')->with('success', 'Fuel docket added successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to create fuel docket: ' . $e->getMessage())->withInput();
        }
    }

    private function storeReceiptFile($file, $docketId, $purchaseIndex)
    {
        // Define paths
        $relativePath = "fuel_dockets/{$docketId}/purchase_{$purchaseIndex}";
        $storagePath = "public/{$relativePath}";
        $absoluteDirPath = storage_path("app/{$storagePath}");
        $fuelDocketDirPath = storage_path("app/public/fuel_dockets/{$docketId}");

        // Step 1: Create directory if it doesn't exist
        if (!Storage::exists($storagePath)) {
            Storage::makeDirectory($storagePath);

            // Ensure permissions on both docket folder and subfolder
            if (file_exists($absoluteDirPath)) {
                try {
                    chmod($fuelDocketDirPath, 0755);
                    chmod($absoluteDirPath, 0755);
                } catch (\Exception $e) {
                    \Log::warning("Failed to set directory permissions: " . $e->getMessage());
                }
            }
        }

        // Step 2: Generate a safe file name
        $safeFileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());

        // Step 3: Store the file
        $filePath = $file->storeAs($storagePath, $safeFileName);

        // Step 4: Set file permissions
        $absoluteFilePath = storage_path("app/{$filePath}");
        if (file_exists($absoluteFilePath)) {
            try {
                chmod($absoluteFilePath, 0644);
            } catch (\Exception $e) {
                \Log::warning("Failed to set file permissions: " . $e->getMessage());
            }
        }

        return $safeFileName;
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'                     => 'required|string|max:255',
            'email'                    => 'required|email|max:255',
            'date_of_purchase'         => 'required|date',
            'time_of_purchase'         => 'nullable',
            'name_on_card'             => 'nullable|string|max:255',
            'card_last_digit'          => 'nullable|string|size:4',
            'supplier_distributor'     => 'required',
            'service_station_location' => 'nullable|string|max:255',

            // purchase-block fields
            'project_number'              => 'required|array|min:1',
            'project_number.*'            => 'required|string|max:100',
            'asset_filled'                => 'required|array|min:1',
            'asset_filled.*'              => 'required|string|max:100',
            'asset_number'                => 'required|array|min:1',
            'asset_number.*'              => 'required|string|max:100',
            'registration_number'         => 'required|array|min:1',
            'registration_number.*'       => 'required|string|max:100',
            'fuel_type'                   => 'required|array|min:1',
            'fuel_type.*'                 => 'required|string|max:100',
            'litres'                      => 'required|array|min:1',
            'litres.*'                    => 'required|numeric|min:0',
            'cost'                        => 'required|array|min:1',
            'cost.*'                      => 'required|numeric|min:0',
            'odometer_reading'            => 'required|array|min:1',
            'odometer_reading.*'          => 'required|numeric|min:0',
            'upload_photo_of_receipt'     => 'nullable|array',
            'upload_photo_of_receipt.*'   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',

            'notes'                    => 'nullable|string|max:5000',
        ]);

        $docket = FuelDockets::findOrFail($id);

        $docket->fill([
            'name'                     => $request->name,
            'email'                    => $request->email,
            'date_of_purchase'         => Carbon::parse($request->date_of_purchase)->format('Y-m-d'),
            'time_of_purchase'         => $request->time_of_purchase,
            'name_on_card'             => $request->name_on_card,
            'card_last_digit'          => $request->card_last_digit,
            'supplier_id'              => $request->supplier_distributor,
            'service_station_location' => $request->service_station_location,
            'notes'                    => $request->notes ?? '',
            'updated_by'               => auth()->id(),
            'updated_at'               => now(),
        ]);

        $oldPurchaseDetails = $docket->purchase_details ? json_decode($docket->purchase_details, true) : [];
        $purchaseDetails = [];

        $numberOfPurchases = count($request->fuel_type ?? []);

        for ($i = 0; $i < $numberOfPurchases; $i++) {
            $uploadFileName = null;
            $relativeDir = "fuel_dockets/{$docket->id}/purchase_{$i}";
            $storagePath = "public/{$relativeDir}";
            $absoluteDirPath = storage_path("app/{$storagePath}");

            // Ensure directory exists
            if (!Storage::exists($storagePath)) {
                Storage::makeDirectory($storagePath);
            }

            // Set correct folder permissions
            if (file_exists($absoluteDirPath)) {
                @chmod(storage_path("app/public/fuel_dockets/{$docket->id}"), 0755);
                @chmod($absoluteDirPath, 0755);
            }

            // Handle file upload
            if ($request->hasFile("upload_photo_of_receipt.$i")) {
                $file = $request->file("upload_photo_of_receipt.$i");

                // Delete old file if exists
                if (!empty($oldPurchaseDetails[$i]['upload_photo_of_receipt'] ?? null)) {
                    $oldPath = "public/{$relativeDir}/" . $oldPurchaseDetails[$i]['upload_photo_of_receipt'];
                    if (Storage::exists($oldPath)) {
                        Storage::delete($oldPath);
                    }
                }

                $safeFileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
                $file->storeAs($storagePath, $safeFileName);

                $fullFilePath = $absoluteDirPath . '/' . $safeFileName;
                if (file_exists($fullFilePath)) {
                    @chmod(storage_path("app/public/fuel_dockets/{$docket->id}"), 0755);
                    @chmod($fullFilePath, 0644);
                }

                $uploadFileName = $safeFileName;
            } else {
                $uploadFileName = $oldPurchaseDetails[$i]['upload_photo_of_receipt'] ?? null;
            }

            $purchaseDetails[$i] = [
                'project_number'          => $request->project_number[$i] ?? null,
                'asset_filled'            => $request->asset_filled[$i] ?? null,
                'asset_number'            => $request->asset_number[$i] ?? null,
                'registration_number'     => $request->registration_number[$i] ?? null,
                'fuel_type'               => $request->fuel_type[$i] ?? null,
                'litres'                  => $request->litres[$i] ?? null,
                'cost'                    => $request->cost[$i] ?? null,
                'odometer_reading'        => $request->odometer_reading[$i] ?? null,
                'upload_photo_of_receipt' => $uploadFileName,
            ];
        }

        $docket->purchase_details = json_encode($purchaseDetails);

        if ($docket->save()) {
            return redirect()->route('admin.fueldocket.index')
                ->with('success', 'Fuel docket updated successfully.');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to update fuel docket.');
    }

    public function show(Request $request,$id){
        $docket = FuelDockets::with('supplier_name','project_number')->find($id);
        if($docket){
            $suppliers      = Supplier::get()->map->only('supplier_name', 'id');
            $projects       = Projects::get()->map->only('id','project_number');
            return view('admin.fueldocket.show',compact('docket','suppliers','projects'));
        }else{
            abort(404, "docket not found");
        }
    }

    public function destroy($id)
    {
        $docket = FuelDockets::findOrFail($id);
        $purchaseDetails = json_decode($docket->purchase_details, true);
        if (is_array($purchaseDetails)) {
            foreach ($purchaseDetails as $index => $purchase) {
                if (!empty($purchase['upload_photo_of_receipt'])) {
                    $filePath = "public/fuel_dockets/{$id}/purchase_{$index}/" . $purchase['upload_photo_of_receipt'];
                    if (Storage::exists($filePath)) {
                        Storage::delete($filePath);
                    }
                }
            }
        }
        Storage::deleteDirectory("public/fuel_dockets/{$id}");
        $docket->delete();
        return redirect()->route('admin.fueldocket.index')->with('success', 'Fuel Docket deleted successfully.');
    }


    public function DownloadFuelDocket(){
        $fuelDocket = FuelDockets::orderBy('id', 'desc')->get();
        if (!$fuelDocket) {
            abort(401, "Fuel Docket not found");
        }
        $fileName   = 'fuel_docket' . '.xlsx';
        return Excel::download(new FuelDocketExport($fuelDocket), $fileName);
    }
}

