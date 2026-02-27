<?php

namespace App\Http\Traits;
use DB;
trait PermissionTrait {
    public static function getPermissionRole($role_id,$permission_id){
        $count   = DB::table("role_has_permissions")->where(["role_has_permissions.role_id"=>$role_id,'role_has_permissions.permission_id'=>$permission_id])->count();
        
        if($count > 0){
            return 1;
        }else{
            return 0;
        }
    }
}