<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{ProjectRegions};
use App\Http\Traits\ProjectRegionTrait;

class ProjectRegionController extends Controller
{
    use ProjectRegionTrait;
    public function configuration(){
        $setting        = $this->getSetting('project',1);
        $asset_types    = ProjectRegions::all();
        return view('admin.configuration.project.index',compact('setting','asset_types'));
    }

    public function index(){
        return view('admin.project.index');
    }

    public function ProjectConfigProjectregionList(Request $request){
        return $this->getProjectRegionListDatatable($request);
    }

    public function ProjectConfigProjectRegionEdit(Request $request,$id){
        return $this->EditProjectRegion($request,$id);
    }

    public function ProjectConfigProjectRegionSave(Request $request,$id =null){
        return $this->SaveProjectRegion($request,$id);
    }

    public function ProjectConfigProjectRegionDelete(Request $request,$id =null){
        return $this->DeleteProjectRegion($request,$id);
    }
}