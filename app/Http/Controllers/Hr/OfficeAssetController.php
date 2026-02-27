<?php
namespace App\Http\Controllers\HR;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{User,Leaves,OfficeAssets,Documents,DiaryForms,Timesheets,TimesheetDailySummaries,OfficeAssetTypes};
use Illuminate\Support\Carbon;
class OfficeAssetController extends Controller
{
    public function index(){
        $officeAssets = OfficeAssets::select('office_asset_register.*','office_asset_type.name as office_asset_name','user.name as user_name')
        ->leftJoin('office_asset_types as office_asset_type','office_asset_type.id','=','office_asset_register.asset_type')
        ->leftJoin('users as user','user.id','=','office_asset_register.assigned_to')
        ->orderBy('id','DESC')->paginate(20);
        return view('hr.report.officeAssistReport.index',compact('officeAssets'));
    }


    public function create()
    {
        $assistTypes = OfficeAssetTypes::all();
        $assignedToUsers = User::all();
        return view('hr.report.officeAssistReport.create',compact('assistTypes','assignedToUsers'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'asset_type'       => 'required',
            'date_to_employee' => 'required|date|before_or_equal:returned_date',
            'returned_date' => 'required|date|after_or_equal:date_to_employee',
            'asset_id'         => 'required',
            'status'           => 'required',
            'assigned_to'      => 'required',
        ]);

        if($request->hasFile('supporting_attachment')) 
        {
            $fileName              = time().'_'.$request->supporting_attachment->getClientOriginalName();
            $path                  = $request->file('supporting_attachment')->store('public/officeAssist/');
            $supporting_attachment = basename($path);

            $directoryPath = storage_path('app/public/officeAssist/');
            if (!is_dir($directoryPath)) {
                mkdir($directoryPath, 0755, true);
            }
            chmod($directoryPath, 0755);
            chmod(storage_path('app/'.$path), 0755);
        }

        $data = [
            'asset_type'            => $request->asset_type,
            'date_to_employee'      => \Carbon\Carbon::parse($request->date_to_employee)->format('d-m-Y'),
            'returned_date'         => \Carbon\Carbon::parse($request->returned_date)->format('d-m-Y'),
            'assist_code'           => $request->assist_code,
            'asset_id'              => $request->asset_id,
            'status'                => $request->status,
            'assigned_to'           => $request->assigned_to,
            'rate'                  => $request->rate,
            'notes'                 => $request->notes ?? '', 
            'attachment'            => $supporting_attachment, 
            'created_by'            => Auth::user()->id,
            'updated_by'            => Auth::user()->id,
        ];
        $officeAssist = OfficeAssets::create($data);
        if($officeAssist){
            return redirect()->route('hr.office.asset.register.index')
                        ->with('success','Docket Added successfully');
        }
    }

    public function edit($id)
    {
        $officeAssist = OfficeAssets::find($id);
        if($officeAssist){
            $assistTypes = OfficeAssetTypes::all();
            $assignedToUsers = User::all();
            $dateToEmployee = \Carbon\Carbon::parse($officeAssist->date_to_employee)->format('d-m-Y');
            $returnedDate = \Carbon\Carbon::parse($officeAssist->returned_date)->format('d-m-Y');
            return view('hr.report.officeAssistReport.edit',compact('officeAssist','assistTypes','assignedToUsers','dateToEmployee','returnedDate'));
        }
        else{
            abort(401, "Project not found");
        }
    }

    public function Update(Request $request, $id)
    {
        // Validate the request
        $this->validate($request, [
            'asset_type'       => 'required',
            'date_to_employee' => 'required|date|before_or_equal:returned_date',
            'returned_date' => 'required|date|after_or_equal:date_to_employee',
            'asset_id'         => 'required',
            'status'           => 'required',
            'assigned_to'      => 'required',
        ]);

        // Find the docket
        $officeAssist = OfficeAssets::find($id);

        if (!$officeAssist) {
            abort(404, "Docket not found");
        }

        $supporting_attachment = $officeAssist->attachment ?? null; 
        if ($request->hasFile('supporting_attachment')) {
            $fileName              = time() . '_' . $request->supporting_attachment->getClientOriginalName();
            $path                  = $request->file('supporting_attachment')->store('public/officeAssist/');
            $supporting_attachment = basename($path);

            $directoryPath = storage_path('app/public/officeAssist/');
            if (!is_dir($directoryPath)) {
                mkdir($directoryPath, 0755, true);
            }
            chmod($directoryPath, 0755);
            chmod(storage_path('app/' . $path), 0755);
        }

        // Update the docket data
        $data = [
            'asset_type'            => $request->asset_type,
            'date_to_employee'      => \Carbon\Carbon::parse($request->date_to_employee)->format('d-m-Y'),
            'returned_date'         => \Carbon\Carbon::parse($request->returned_date)->format('d-m-Y'),
            'assist_code'           => $request->assist_code,
            'asset_id'              => $request->asset_id,
            'status'                => $request->status,
            'assigned_to'           => $request->assigned_to,
            'rate'                  => $request->rate,
            'notes'                 => $request->notes ?? '', 
            'attachment'            => $supporting_attachment, 
            'created_by'            => Auth::user()->id,
            'updated_by'            => Auth::user()->id,
        ];
        
        if ($officeAssist->update($data)) {
            return redirect()->route('hr.office.asset.register.index')
                ->with('success', 'Office assist updated successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to update docket');
        }
    }

    public function show($id)
    {
        $officeAssist = OfficeAssets::find($id);
        if($officeAssist)
        {
            $assistTypes = OfficeAssetTypes::all();
            $assignedToUsers = User::all();
            $dateToEmployee = \Carbon\Carbon::parse($officeAssist->date_to_employee)->format('d-m-Y');
            return view('hr.report.officeAssistReport.show',compact('officeAssist','assistTypes','assignedToUsers','dateToEmployee'));
        }
        else{
            abort(401, "Project not found");
        }
    }

    public function destroy($id)
    {
        OfficeAssets::where('id',$id)->delete();

        return redirect()->route('hr.office.asset.register.index')

                        ->with('success','Office asset deleted successfully');
    }
}