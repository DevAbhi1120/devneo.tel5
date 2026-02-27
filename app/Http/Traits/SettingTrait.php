<?php

namespace App\Http\Traits;
use App\Models\Settings;

trait SettingTrait {
    public function saveSetting($request,$name,$type){
        if($request->has('action_type') && $request->has('action_edit')){
            if ($request->action_type == 'payment_term') {
                $rules =    [
                    'project.payment_term_day' => 'required|unique:settings,value,'. $request->payment_term_id,
                ];
                $messages = [
                    "project.payment_term_day.required" => "Please enter payment term day",
                    "project.payment_term_day.unique" => "Payment term day has already been taken",
                ];
            }
            if ($request->action_type == 'contract') {
                $rules =    [
                    'project.contract_type_name' => 'required|unique:settings,value,'. $request->contract_id,
                ];
                $messages = [
                    "project.contract_type_name.required" => "Please enter contract type name",
                    "project.contract_type_name.unique" => "Contract type name has already been taken",
                ];
            }
        } else if($request->has('action_type')){
            if ($request->action_type == 'payment_term') {
                $rules =    [
                    'project.payment_term_day' => 'required|unique:settings,value'
                ];
                $messages = [
                    "project.payment_term_day.required" => "Please enter payment term day",
                    "project.payment_term_day.unique" => "Payment term day has already been taken",
                ];
            }
            if ($request->action_type == 'contract') {
                $rules =    [
                    'project.contract_type_name' => 'required|unique:settings,value'
                ];
                $messages = [
                    "project.contract_type_name.required" => "Please enter contract type name",
                    "project.contract_type_name.unique" => "Contract type name has already been taken",
                ];
            }
        } else {
            if ($request->has('project.project_number_start')) {
                $rules['project.project_number_start']              = 'required';
                $messages['project.project_number_start.required']  = 'Please enter project number start';
            }
            if ($request->has('project.project_number_prefix')) {
                $rules['project.project_number_prefix']              = 'required';
                $messages['project.project_number_prefix.required']  = 'Please enter project number prefix';
            }
        }
        $validatedData  = $request->validate($rules, $messages);
        $value          = '';
        if($request->has($name)){
            $settings = $request[$name];
            unset($settings['payment_eom']);
            foreach ($settings as $key => $item) {
                if($request->filled('action_type') && $request->filled('action_edit')){
                    if ($request->action_type == 'payment_term') {
                        $setting_id = $request->payment_term_id;
                        $setting    = Settings::find($setting_id);
                        $setting->update(['value'=>$item]);
                        $message = $name.' Payment term day updated successfully';
                        $value   = $setting;
                    }
                    if ($request->action_type == 'contract') {
                        $setting_id = $request->contract_id;
                        $setting = Settings::find($setting_id);
                        $setting->update(['value'=>$item]);
                        $message = $name.' Contract type updated successfully';
                        $value   = $setting;
                    }
                } else if($request->filled('action_type')){
                    if ($request->action_type == 'payment_term') {
                        $setting = Settings::create(['name'=>$name,'type'=>$type,'key'=>$key,'value'=>$item]);
                        $value   = $setting;
                        $message = $name.' Payment term day added successfully';
                    }
                    if ($request->action_type == 'contract') {  
                        $setting = Settings::create(['name'=>$name,'type'=>$type,'key'=>$key,'value'=>$item]);
                        $value   = $setting;
                        $message = $name.' Contract type added successfully';
                    }
                } else {
                    $setting = Settings::where(['name'=>$name,'type'=>$type,'key'=>$key])->first();
                    if($setting){
                        $setting->update(['name'=>$name,'type'=>$type,'key'=>$key,'value'=>$item]);
                        $message = $name.' configuration updated successfully';
                    } else {
                        $setting = Settings::create(['name'=>$name,'type'=>$type,'key'=>$key,'value'=>$item]);
                        $message = $name.' configuration added successfully';
                    }
                }
            }
            $response = ['success'=>true,'message'=>$message,'value'=>$value];
        } else {
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again','value'=>$value];
        }
        return $response;
    }

   public function getSetting($name,$type){
      $count         = Settings::where(['name'=>$name,'type'=>$type])->count();
      $responseArr   = [];
        if($count){
            $settings   = Settings::whereNotIn('key', ['contract_type_name','payment_term_day'])->where(['name'=>$name,'type'=>$type])->get()->toArray();
            foreach ($settings as $key => $setting) {
                $responseArr[$setting['key']] = $setting['value'];
            }
            $responseArr['contracts']      = Settings::where(['name'=>$name,'type'=>$type,'key'=>'contract_type_name'])->get()->toArray();

            $responseArr['payment_terms']  = Settings::where(['name'=>$name,'type'=>$type,'key'=>'payment_term_day'])->get()->toArray();
        }
        return $responseArr;
    }

    public function deleteSetting($request){
        $setting = Settings::find($request->id);
        if($setting){
            $message = 'Project configuration deleted successfully';
            if($setting->key == 'contract_type_name'){
                $message = 'Contract type deleted successfully';
            }
            if($setting->key == 'payment_term_day'){
                $message = 'Payment term deleted successfully';
            }
            $setting->delete();
            $response = ['success'=>true,'message'=>$message];
        } else {
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
        }
        return $response;
    }
}