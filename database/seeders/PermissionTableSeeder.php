<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Spatie\Permission\Models\Role;


class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::first();
        if($user){
            $permissions = [
                'role-list',
                'role-create',
                'role-edit',
                'role-delete',
                'dashboad'
             ];
           
             foreach ($permissions as $permission) {
                Permission::create(['name' => $permission]);
             }
            
            $count  = Role::where('name','Admin')->count();
            if($count == 0){
                $role        = Role::create(['name' => 'Admin']);
                $permissions = Permission::pluck('id','id')->all();
                $role->syncPermissions($permissions);
                $user->assignRole([$role->id]);
            }
            
        }
        
    }
}
