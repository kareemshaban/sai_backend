<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
        public function index(Request $request)
        {
            if(!auth()->user()->can('add-role'))abort(403);

            $roles = Role::all();
            $page_name = trans('dashboard.roles');
            return view('roles.index', ['roles'=>$roles,'page_name' => $page_name]);
        }


        public function create()
        {
            if(!auth()->user()->can('add-role'))abort(403);

            $permissions = Permission::get();
            $page_name = trans('dashboard.add_role');
            return view('roles.create', ['permissions' => $permissions,'page_name'=>$page_name]);
        }
        
        public function create_new()
        {
            // if(!auth()->user()->can('add-role'))abort(403);

            $permissions  = Permission::get();
            $permission_groups = Permission::where('parent_id',0)->get();


            $page_name = trans('dashboard.add_role');
            return view('roles.table', compact('permissions','page_name','permission_groups'));
        }

        public function store_new(Request $request)
        {
            // if(!auth()->user()->can('add-role'))abort(403);
            $this->validate($request, [
                'name' => 'required|unique:roles,name',
                'arr' => 'required',
            ]);

            $role = Role::create(['name' => $request->name]);

            $permissions = array_keys($request->arr);

            $role->syncPermissions($permissions);

            return redirect()->route('admin.roles.index')
            ->with('success', 'Role created successfully');

        }
        
         public function edit_new($id)
        {
            if(!auth()->user()->can('edit-role') || $id=='3' )abort(403);

            $role = Role::findOrFail($id);
            $permissions = Permission::get();
            $permission_groups = Permission::where('parent_id',0)->get();

            $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id", $id)
                ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
                ->all();

            // dd($rolePermissions);

            $page_name = trans('dashboard.edit_roles');
            return view('roles.edit-table', ['role'=>$role,'permission_groups'=>$permission_groups,'page_name'=>$page_name,'permissions'=>$permissions,'rolePermissions'=>$rolePermissions]);
        }



        public function store(Request $request)
        {
            if(!auth()->user()->can('add-role'))abort(403);
            
            $this->validate($request, [
                'name' => 'required|unique:roles,name',
                'permissions' => 'required',
            ]);
            $role = Role::create(['name' => $request->name]);

            $role->syncPermissions($request->permissions);

            return redirect()->route('admin.roles.index')
            ->with('success', 'Role created successfully');
        }


        public function show($id)
        {
            if(!auth()->user()->can('edit-role'))abort(403);

            $role = Role::find($id);
            $rolePermissions = Permission::join("role_has_permissions", "role_has_permissions.permission_id", "=", "permissions.id")
                ->where("role_has_permissions.role_id", $id)
                ->get();
            $page_name = trans('dashboard.role');
            return view('roles.view', ['role'=>$role, 'rolePermissions'=>$rolePermissions,'page_name'=>$page_name]);
        }


        public function edit($id)
        {
            if(!auth()->user()->can('edit-role') || $id=='3' )abort(403);

            $role = Role::find($id);
            $permissions = Permission::get();
            $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id", $id)
                ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
                ->all();

            $page_name = trans('dashboard.edit_roles');
            return view('roles.edit', ['role'=>$role,'page_name'=>$page_name,'permissions'=>$permissions,'rolePermissions'=>$rolePermissions]);
        }
        
        public function update_new(Request $request, $id)
        {
            if(!auth()->user()->can('edit-role') || $id=='3')abort(403);

            $this->validate($request, [
                'name' => 'required|unique:roles,name,'.$id,
                'arr' => 'required',
            ]);

            $role = Role::find($id);
            $role->name = $request->name;
            $role->save();
            
            $permissions = array_keys($request->arr);
              
            $role->syncPermissions($permissions);

            return redirect()->route('admin.roles.index')
                ->with('success', 'Role updated successfully');
        }

        public function update(Request $request, $id)
        {
            if(!auth()->user()->can('edit-role'))abort(403);

            $this->validate($request, [
                'name' => 'required|unique:roles,name,'.$id,
                'permissions' => 'required',
            ]);

            $role = Role::find($id);
            $role->name = $request->name;
            $role->save();
            $role->syncPermissions($request->permissions);

            return redirect()->route('admin.roles.index')
                ->with('success', 'Role updated successfully');
        }

        /**
         * Remove the specified resource from storage.

         *

         * @param  int  $id

         * @return \Illuminate\Http\Response

         */

        public function destroy($id)
        {
            if(!auth()->user()->can('delete-role'))abort(403);

             $check_delete  = DB::table("model_has_roles")->where('role_id','=',$id)->get(); 
             
             if($check_delete->count() == 0)
             {
                 DB::table("roles")->where('id', $id)->delete();
                
                
                return redirect()->route('admin.roles.index')
                       ->with('success', 'Role delete successfully');
                   
             }
             else{
             
                 return redirect()->route('admin.roles.index')
                        ->with('success', 'Cannot delete this role');
                    
             }
        }
}
