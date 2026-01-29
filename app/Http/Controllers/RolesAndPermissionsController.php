<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Models
 */
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::paginate(10);
        return view('rolesandpermissions.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::all();

        return view('rolesandpermissions.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1️⃣ Validate input
        $validatedData = $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'array',
        ]);

        // 2️⃣ Create role
        $role = Role::create([
            'name' => $validatedData['name'],
        ]);

        // 3️⃣ Assign permissions (if any)
        if (!empty($validatedData['permissions'])) {
            $role->syncPermissions($validatedData['permissions']);
        }

        // 4️⃣ Redirect back to Roles index
        return redirect()->route('rolesandpermissions')
                        ->with('success', 'Role created successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $role = Role::findOrFail($id);
        $permissions = $role->permissions;

        return view('rolesandpermissions.show', compact('role', 'permissions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();

        return view('rolesandpermissions.edit', compact('role', 'permissions'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // 1️⃣ Validate input
        $validatedData = $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
            'permissions' => 'array',
        ]);

        // 2️⃣ Find and update role
        $role = Role::findOrFail($id);
        $role->name = $validatedData['name'];
        $role->save();

        // 3️⃣ Sync permissions
        if (isset($validatedData['permissions'])) {
            $role->syncPermissions($validatedData['permissions']);
        } else {
            $role->syncPermissions([]); // Remove all permissions if none selected
        }

        // 4️⃣ Redirect back to Roles index
        return redirect()->route('rolesandpermissions')
                         ->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);
        $role->delete();
        return redirect()->route('rolesandpermissions')
                         ->with('success', 'Role deleted successfully.');
    }
}
