<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\PermissionCategories;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use DB;


class PermissionController extends Controller
{
   
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $permissions = Permission::orderBy('id','ASC')->paginate(20);
        return view('admin.permission.index',compact('permissions'))
            ->with('i', ($request->input('page', 1) - 1) * 20);
    }
    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $permission_cateories = PermissionCategories::all();
        return view('admin.permission.create',compact('permission_cateories'));
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'permission_name' => 'required',
            'permission_category'=>'required'
        ]);
        
        $permission_name = Str::lower($request->permission_name);
        $permission_name = Str::slug($request->permission_name, '-');
        $permission_data =  [
                                'name'=>$permission_name,
                                'guard_name'=>'web',
                                'category_id'=>$request->permission_category
                            ];
        $user = Permission::create($permission_data);
    
        return redirect()->route('admin.permission.index')
                        ->with('success','Permission created successfully');
    }
    
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::find($id);
        return view('users.show',compact('user'));
    }
    
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $permission             = Permission::find($id);
        $permission_cateories   = PermissionCategories::all();
        $name                   = Str::replace('-', ' ', $permission->name);
        $name                   = Str::title($name);
        $permission->name       = $name;
        return view('admin.permission.edit',compact('permission','permission_cateories'));
    }
    
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
      
        $this->validate($request, [
            'permission_name' => 'required',
        ]);
        
        $permission_name = Str::lower($request->permission_name);
        $permission_name = Str::slug($request->permission_name, '-');
        $permission_data =  [
                                'name'=>$permission_name,
                                'guard_name'=>'web',
                            ];
        
       
        $permission = Permission::find($id);
        $permission->update($permission_data);
       
        return redirect()->route('admin.permission.index')
                        ->with('success','Permission updated successfully');
    }
    
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Permission::find($id)->delete();
        return redirect()->route('admin.permission.index')
                        ->with('success','Permission deleted successfully');
    }
    
}
