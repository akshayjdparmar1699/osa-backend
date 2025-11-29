<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;

class ManageRoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('role-list');

        $roles = Role::where(function ($q) use ($request) {
            if (!empty($request['search'])) {
                $q->where('name', 'LIKE', $request['search'] . '%');
            }
        })
            ->simplePaginate(session('pagination_value') ?? config('constants.pagination_value'));

        return view('admin.role.index', [
            'roles' => $roles,
            'search' => $request['search']
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authorize('role-add');

        $roleNameArray = Role::pluck('name')->toArray();

        $requestData = $request->only('name');

        if (in_array($requestData['name'], $roleNameArray))
            return back()->with('failure', 'Role is already available. Role name must be unique');

        $role = new Role();
        $role->name = $requestData['name'];
        $role->guard_name = 'admin';
        $role->save();

        return back()->with('success', 'Role added successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $this->authorize('role-permissionEdit');

        $roleWithPermissions = Role::with('permissions:id')
            ->find($id);

        $assignedPermissionIds = [];

        foreach ($roleWithPermissions->permissions as $roleWithPermission) {
            array_push($assignedPermissionIds, $roleWithPermission->id);
        }

        $permissions = Permission::all();

        $modules = getDistinctModuleNamesFromPermissionArray($permissions);

        return view('admin.role.show', [
            'roleWithPermissions' => $roleWithPermissions,
            'assignedPermissionIds' => $assignedPermissionIds,
            'permissions' => $permissions,
            'modules' => $modules
        ]);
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
        $this->authorize('role-permissionEdit');

        if (!$request->permission) {
            return back()->with('failure', 'You must assign atleast one permission');
        }

        $role = Role::findOrFail($id);

        // Convert incoming permission IDs to proper models
        $permissions = Permission::whereIn('id', $request->permission)->get();

        $role->syncPermissions($permissions);

        return back()->with('success', 'Permissions Changed Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->authorize('role-delete');

        try {
            $role = Role::findOrFail($id);

            $admin = Admin::role($role->name)->first();

            DB::beginTransaction();
            if ($admin) {
                $admin->delete();
            }

            $role->delete();
            DB::commit();

            return redirect()->route('roles.index')->with('success', 'Role deleted uccessfully with corresponding Admin User and Permissions.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('roles.index')->with('failure', 'Error deleting Role :' . $e->getMessage());
        }
    }
}
