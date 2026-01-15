<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;
use Illuminate\Support\Facades\DB as FacadesDB;
use Yoeunes\Toastr\Facades\Toastr;

class RoleController extends Controller
{


function __construct()
{

/* $this->middleware('permission:عرض صلاحية', ['only' => ['index']]);
$this->middleware('permission:اضافة صلاحية', ['only' => ['create','store']]);
$this->middleware('permission:تعديل صلاحية', ['only' => ['edit','update']]);
$this->middleware('permission:حذف صلاحية', ['only' => ['destroy']]); */

}





public function index(Request $request)
{
    $roles = Role::orderBy('id','DESC')->get();
    return view('roles.index',compact('roles'));//->with('i', ($request->input('page', 1) - 1) * 5);
}

public function create()
{
$permission = Permission::get();
return view('roles.create',compact('permission'));
}



public function store(Request $request)
{
$this->validate($request, [
'name' => 'required|unique:roles,name',
'permission' => 'required',
]);
$role = Role::create(['name' => $request->name]);

$permissions = Permission::whereIn('id', $request->permission)->get();
$role->syncPermissions($permissions);
return redirect()->route('roles.index')
->with('success','Role created successfully');
}



public function show($id)
{
$role = Role::find($id);
$rolePermissions = Permission::join("role_has_permissions","role_has_permissions.permission_id","=","permissions.id")
->where("role_has_permissions.role_id",$id)
->get();
return view('roles.show',compact('role','rolePermissions'));
}





public function edit($id)
{
$role = Role::find($id);
$permission = Permission::get();
$rolePermissions = FacadesDB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)
->pluck('role_has_permissions.permission_id','role_has_permissions.permission_id')
->all();
return view('roles.edit',compact('role','permission','rolePermissions'));
}


public function update(Request $request, $id)
{
$this->validate($request, [
'name' => 'required',
'permission' => 'required',
]);
$role = Role::find($id);
$role->name = $request->input('name');
$role->save();
$permissions = Permission::whereIn('id', $request->permission)->get();
$role->syncPermissions($permissions);
return redirect()->route('roles.index')
->with('success','Role updated successfully');
}


public function destroy($id)
{
$role = Role::where('id',$id)->first();
$role->forceDelete();
//toastr($role->name);
Toastr('تم الحذف بنجاح','success');
return redirect()->route('roles.index');
} 
}