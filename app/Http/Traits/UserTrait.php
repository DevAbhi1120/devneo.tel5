<?php

namespace App\Http\Traits;
use App\Models\{User,ProjectLabours};

trait UserTrait {
   public function getuserByRole($role_id){
      return User::whereHas('roles', function($q) use ($role_id){
         $q->where('id', $role_id);
      })->get();
   }

   public function getAreaManager($role_id){
      return User::whereHas('roles', function($q) use ($role_id){
          $q->where('id', $role_id);
      })->get();
   }

   public function getProjectEngineer($role_id){
      return User::whereHas('roles', function($q) use ($role_id){
          $q->where('id', $role_id);
      })->get();
   }

   public function getContractAdmin($role_id){
      return User::whereHas('roles', function($q) use ($role_id){
         $q->where('id', $role_id);
      })->get();
   }

   public function getFieldUser($role_ids,$search){
      return  User::whereHas('roles', function($q) use ($role_ids){
         if(!is_array($role_ids)){
            $q->whereIn('id', [$role_ids]);
         } else {
            $q->whereIn('id', $role_ids);
         }
      })->where('name', 'LIKE', "%{$search}%")
      ->get();
   }

   public function getNeoHireUsers(){
      return ProjectLabours::where('labour_type',2)->get()->map->only('name', 'id');
   }
}

