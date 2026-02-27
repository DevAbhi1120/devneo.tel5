<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\PermissionCategories;
use App\Http\Traits\PermissionTrait;
use DB;

class RoleController extends Controller
{
    use PermissionTrait;
    function __construct()
    {
         $this->middleware('permission:role-list|role-create|role-edit|role-delete', ['only' => ['index','store']]);
         $this->middleware('permission:role-create', ['only' => ['create','store']]);
         $this->middleware('permission:role-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:role-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $roles = Role::with('permissions')->orderBy('id','ASC')->paginate(100);
        return view('admin.roles.index',compact('roles'))
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }

    public function create()
    {   
        $permissions            = Permission::get();
        $roles                  = Role::all();
        $permissioncategories   = PermissionCategories::get();
        return view('admin.roles.create',compact('permissions','permissioncategories','roles'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'role_name' => 'required|unique:roles,name',
            'permission' => 'required',
        ]);
        $role = Role::create(['name' => $request->input('role_name')]);
        $role->syncPermissions($request->input('permission'));
        return redirect()->route('admin.role.index')
                        ->with('success','Role created successfully');
    }

    public function show($id)
    {
        $role = Role::find($id);
        $rolePermissions = Permission::join("role_has_permissions","role_has_permissions.permission_id","=","permissions.id")
            ->where("role_has_permissions.role_id",$id)
            ->get();
        return view('admin.roles.show',compact('role','rolePermissions'));
    }

    public function edit($id)
    {
        $role                   = Role::with('permissions')->find($id);
        $permissions            = Permission::get();
        $permissioncategories   = PermissionCategories::get();
        $rolePermissions        = DB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)->get();
        return view('admin.roles.edit',compact('role','permissions','rolePermissions','permissioncategories'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'role_name' => 'required',
            'permission' => 'required',
        ]);
        $role = Role::find($id);
        $role->name = $request->input('role_name');
        $role->save();
        $role_permissions = DB::table("role_has_permissions")->where(["role_has_permissions.role_id"=>$id])->get();
        if($role_permissions){
            foreach($role_permissions as $permission){
                $permission_ids = $request->input('permission')[$id];
                if(in_array($permission->permission_id,$permission_ids)){
                    $role->revokePermissionTo($permission->permission_id);
                }
            }
        }
        if(is_array($request->input('permission')[$id])){
            $role->syncPermissions($request->input('permission')[$id]);
        }
        return redirect()->route('admin.role.index')
                ->with('success','Role updated successfully');
    }

    public function destroy($id)
    {
        DB::table("roles")->where('id',$id)->delete();
        return redirect()->route('admin.role.index')
                        ->with('success','Role deleted successfully');
    }

    public function getRolePermissions()
    {
        $roles                  = Role::all();
        $permissions            = Permission::get();
        $permissioncategories   = PermissionCategories::get();
        $rolePermissions        = DB::table("role_has_permissions")->get();
        return view('admin.roles.permission',compact('permissions','permissioncategories','roles'));
    }

    public function RoleUpdatePermissions(Request $request){
        $role_permissions = DB::table("role_has_permissions")->get();
        if($role_permissions){
            foreach($role_permissions as $permission){
                if(isset($request->input('permission')[$permission->role_id])){
                    $permission_ids = $request->input('permission')[$permission->role_id];
                    $role           = Role::find($permission->role_id);
                    if(in_array($permission->permission_id,$permission_ids)){
                        $role->revokePermissionTo($permission->permission_id);
                        $role->syncPermissions($request->input('permission')[$permission->role_id]);
                    }
                }
            }
        }
        return redirect()->route('admin.role.index')
                    ->with('success','Role permission updated successfully');
    }
}

