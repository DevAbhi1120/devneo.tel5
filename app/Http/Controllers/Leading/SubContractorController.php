<?php

namespace App\Http\Controllers\Leading;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{SubcontractorNameList,SubcontractorTypeWork,SubContractors};
use App\Http\Traits\SubcontractorConfigurationTrait;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SubcontractorExport;

class SubContractorController extends Controller
{
    use SubcontractorConfigurationTrait;

    public function SubcontractorNameConfiguration(){

        $subcontractors = SubContractors::where('created_by',Auth::user()->id)->with('sub_business_name','sub_work_type')->orderBy('id','DESC')->paginate(20);  

        $work_count     = SubcontractorTypeWork::count();   

        return view('leading.configuration.subcontractor.index',compact('count','work_count'));

    }

    public function SubcontractorNameConfigurationList(Request $request){
        return $this->getSubcontractorNameListDatatable($request);

    }

    public function SubcontractorNameConfigurationEdit(Request $request,$id){

        return $this->EditSubcontractorNameList($request,$id);

    }

    public function SubcontractorNameConfigurationSave(Request $request,$id =null){

        return $this->SaveSubcontractorNameList($request,$id);

    }

    public function SubContractorWorkConfigurationList(Request $request){
        return $this->getSubContractorWorkListDatatable($request);

    }

    public function SubcontractorWorkConfigurationEdit(Request $request,$id){

        return $this->EditSubcontractorWorkList($request,$id);

    }

	public function DownloadSubcontractorList($id =null){
        return Excel::download(new SubcontractorExport($id), 'subcontractor.xlsx');
    }

    public function SubcontractorWorkConfigurationSave(Request $request,$id =null){

        return $this->SaveSubcontractorWorkList($request,$id);

    }



    public function index(){

        $subcontractors = SubContractors::where('created_by',Auth::user()->id)->with('sub_business_name','sub_work_type')->orderBy('id','DESC')->paginate(20);

        return view('leading.subcontractor.index',compact('subcontractors'));

    }

    public function create(){

        $business_names = SubcontractorNameList::all();

        $type_works = SubcontractorTypeWork::all();

        return view('leading.subcontractor.create',compact('business_names','type_works'));

    }

    public function edit($id){

        $subcontractor = SubContractors::find($id);

        if($subcontractor){

            $business_names = SubcontractorNameList::all();

            $type_works = SubcontractorTypeWork::all();

            return view('leading.subcontractor.edit',compact('subcontractor','business_names','type_works'));

        }else{

            abort(404, "subcontractor not found");

        }

    }

    public function store(Request $request){

       

        if (!empty($request->business_name)) {

            $business_name = SubcontractorNameList::find($request->business_name);

            if ($business_name && ($business_name->name == 'Other' || $business_name->name == 'other')) {

                $business_name_other = 'required|string';

            } else {

                $business_name_other = 'nullable|string';

            }

        } else {

            $business_name_other    = 'nullable|string';

        }



        if (!empty($request->type_works)) {

            $type_works = SubcontractorTypeWork::find($request->type_works);

            if ($type_works && ($type_works->name == 'Other' || $type_works->name == 'other')) {

                $type_of_work_other = 'required|string';

            } else {

                $type_of_work_other = 'nullable|string';

            }

        } else {

            $type_of_work_other    = 'nullable|string';

        }

        $this->validate($request, [

            'business_name'          => 'required|exists:subcontractor_name_list,id',

            'business_name_other'    => $business_name_other,

            'rep_name'               => 'required',

            'subcontractor_asset_id' => 'required|string',

            'type_of_work'           => 'required|exists:subcontractor_type_of_work,id',

            'type_of_work_other'     => $type_of_work_other,

            'is_docket'              => 'required|in:1,0',

        ]);

        

        $data = [

                    'business_name'          => $request->business_name,

                    'business_name_other'    => $request->business_name_other,

                    'rep_name'               => $request->rep_name,

                    'subcontractor_asset_id' => $request->subcontractor_asset_id,

                    'type_of_work'           => $request->type_of_work,

                    'type_of_work_other'     => $request->type_of_work_other,

                    'is_docket'              => $request->is_docket,  

                    'created_by'             => Auth::user()->id,

                    'updated_by'             => Auth::user()->id,

                ];

                   

        $subcontractors = SubContractors::create($data);

        if($subcontractors){

            return redirect()->route('leading.subcontractor.index')

                        ->with('success','subcontractor Added successfully');

        }

        

    }

    

    public function Update(Request $request,$id){

     

       if (!empty($request->business_name)) {

        $business_name = SubcontractorNameList::find($request->business_name);

        if ($business_name && ($business_name->name == 'Other' || $business_name->name == 'other')) {

            $business_name_other = 'required|string';

        } else {

            $business_name_other = 'nullable|string';

        }

    } else {

        $business_name_other    = 'nullable|string';

    }



    if (!empty($request->type_works)) {

        $type_works = SubcontractorTypeWork::find($request->type_works);

        if ($type_works && ($type_works->name == 'Other' || $type_works->name == 'other')) {

            $type_of_work_other = 'required|string';

        } else {

            $type_of_work_other = 'nullable|string';

        }

    } else {

        $type_of_work_other    = 'nullable|string';

    }

    $this->validate($request, [

        'business_name'          => 'required|exists:subcontractor_name_list,id',

        'business_name_other'    => $business_name_other,

        'rep_name'               => 'required',

        'subcontractor_asset_id' => 'required|string',

        'type_of_work'           => 'required|exists:subcontractor_type_of_work,id',

        'type_of_work_other'     => $type_of_work_other,

        'is_docket'              => 'required|in:1,0',

    ]);

       

        

        $subcontractor  =  SubContractors::find($id);

       

        if($subcontractor){

            $data =       [

                            'business_name'           => $request->business_name,

                            'business_name_other'      => $request->business_name_other,

                            'rep_name'                 => $request->rep_name,

                            'subcontractor_asset_id'   => $request->subcontractor_asset_id,

                            'type_of_work'             => $request->type_of_work,

                            'type_of_work_other'       => $request->type_of_work_other,

                            'is_docket'                => $request->is_docket,

                            'created_by'               => Auth::user()->id,

                            'updated_by'               => Auth::user()->id,   

                         ];

                    

            $subcontractor = $subcontractor->update($data);

           

            if($subcontractor){

                return redirect()->route('leading.subcontractor.index')

                            ->with('success','subcontractors Update successfully');

            }

        }else{

            abort(404, "Client not found");

        }

        

    }



    public function StatusUpdate(Request $request,$id){

        $subcontractor = SubContractors::find($id);

        if($subcontractor){

            $status = $request->status;

            $update = ['status'=>$status];

            $subcontractor->update($update);

            $response = ['success'=>true];

        }else{

            $response = ['success'=>false];

        }

        return $response;

    }

    public function show(Request $request,$id){

        $subcontractor = SubContractors::find($id);

        if($subcontractor){

            return view('leading.subcontractor.show',compact('subcontractor'));

        }else{

            abort(404, "subcontractors not found");

        }

    }

    

    

}

