<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Units};
use App\Http\Traits\UnitConfigurationTrait;

class UnitController extends Controller
{
    use UnitConfigurationTrait;
    public function Configuration(){
        $count    = Units::count();
        return view('admin.configuration.unit.index',compact('count'));
    }

    public function ConfigurationList(Request $request){
        return $this->getUnitListDatatable($request);
    }

    public function ConfigurationEdit(Request $request,$id){
        return $this->EditUnit($request,$id);
    }

    public function ConfigurationSave(Request $request,$id =null){
        return $this->SaveUnit($request,$id);
    }

    public function ConfigurationDelete(Request $request,$id =null){
        return $this->DeleteUnit($request,$id);
    }
}

