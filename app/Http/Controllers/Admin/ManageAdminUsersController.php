<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Admin\AddAdminUserRequest;
use App\Http\Requests\Admin\EditAdminUserDetailRequest;

class ManageAdminUsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('user-list');

        $adminUsers = Admin::with('roles:id,name')->select('id', 'name', 'email', 'phone', 'is_active')
            ->where(function ($q) use ($request) {
                if (!empty($request['search']))
                    $q->where('name', 'LIKE', $request['search'] . '%');
            })
            ->simplePaginate(session('pagination_value') ?? config('constants.pagination_value'));

        return view('admin.user.index', [
            'adminUsers' => $adminUsers,
            'search' => $request['search']
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('user-add');

        $roles = Role::get()->pluck('id', 'name');

        return view('admin.user.create', [
            'roles' => $roles
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Admin\AddAdminUserRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AddAdminUserRequest $request)
    {
        $this->authorize('user-add');

        $requestData = $request->validated();

        try {

            $admin = new Admin();
            $admin->name = $requestData['name'];
            $admin->email = $requestData['email'];
            $admin->password = bcrypt($requestData['password']);
            $admin->phone = $requestData['phone'];

            // Convert role ID to Role model
            $role = Role::findOrFail($requestData['role']);

            $admin->save(); // Save first before assigning roles

            $admin->assignRole($role); // Now assign

            return redirect()->route('users.index')->with('success', 'Admin User created successfully');

        } catch (\Exception $e) {
            return back()->with('failure', 'Error creating new Admin User: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $this->authorize('user-edit');

        $roles = Role::get()->pluck('id', 'name');
        $adminUser = Admin::with('roles:id,name')->findOrFail($id);

        return view('admin.user.edit', [
            'adminUser' => $adminUser,
            'roles' => $roles
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Admin\EditAdminUserDetailRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(EditAdminUserDetailRequest $request, $id)
    {
        $this->authorize('user-edit');

        $requestData = $request->validated();

        try {
            $admin = Admin::findOrFail($id);

            if (Hash::check($requestData['current_password'], $admin->password)) {
                $admin->password = Hash::make($requestData['password']);
            }
            $admin->save();

            return redirect()->route('users.index')->with('success', 'Admin User updated successfully');
        } catch (\Exception $e) {
            return back()->with('failure', 'Error updating  Admin User' . $e->getMessage());
        }
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function changeStatus($id)
    {
        $this->authorize('user-status');

        if ($id == 1)
            return back()->with('failure', 'Cannot Update status of Super Admin.');

        $admin = Admin::findOrFail($id);
        $admin->is_active = $admin->is_active ? 0 : 1;
        $admin->save();
        return back()->with('success', 'Admin User Status Updated Successfully.');
    }

    public function changeRoleAndPhone($id, Request $request)
    {
        if (isset($_POST['btnChangeRole'])) {
            $admin = Admin::findOrFail($id);
            $admin->syncRoles([
                $request['role'],
            ]);
            $admin->phone = $request['phone'];
            $admin->save();
            return back()->with('success', 'Admin User Role and Phone  updated successfully.');
        }
    }

    public function setRecords($records)
    {
        session()->put('pagination_value', $records);

        return back();
    }
}
