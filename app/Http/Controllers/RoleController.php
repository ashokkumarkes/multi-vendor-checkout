<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
// use App\Models\Role;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\Permission;
class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render("Roles/Index", [
            "roles" => Role::with('permissions')->get(),
        ]);
    }

    public function create()
    {
        $permissions = Permission::all();
        return Inertia::render("Roles/Create",[
            'permissions'=> $permissions,
        ]);
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'role_name' => 'required|string|max:255',
        ]);
        $role = Role::create([
            'name' => $request->role_name,
            'guard_name'=>'web'
        ]); 
        $role->syncPermissions($request->permissions);
        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }

    public function edit(string $id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();
        return Inertia::render("Roles/Edit", [
            'role' => $role,
            'role_permissions' => $role->permissions->pluck('id')->toArray(),
            'permissions' => $permissions,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'role_name' => 'required|string|max:255',
        ]);
        $role = Role::findOrFail($id);
        $role->name = $request->role_name;
        $role->save();
        $role->syncPermissions($request->permissions);
        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }
}
