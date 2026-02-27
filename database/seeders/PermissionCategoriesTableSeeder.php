<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\PermissionCategories;


class PermissionCategoriesTableSeeder extends Seeder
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
            $permissionCats = [
                'admin',
                'user',
                'role',
                'permission',
                'invoices',
                'projects'
               
             ];
           
             foreach ($permissionCats as $permissioncat) {
                $permission = PermissionCategories::where('name',$permissioncat)->first();
                if($permission){
                    $permission->update(['name' => $permissioncat]);
                }else{
                    PermissionCategories::create(['name' => $permissioncat]);
                }
             }
        }
        
    }
}
