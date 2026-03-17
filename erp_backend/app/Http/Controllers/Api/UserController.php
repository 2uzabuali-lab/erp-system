<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['roles', 'business']);

        if ($request->business_id) {
            $query->where('business_id', $request->business_id);
        }
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'nullable|string',
            'business_id' => 'nullable|exists:businesses,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'language' => $request->language ?? 'ar',
            'business_id' => $request->business_id,
        ]);

        if ($request->role) {
            $user->assignRole($request->role);
        }

        return response()->json($user->load('roles'), 201);
    }

    public function show(User $user)
    {
        return response()->json($user->load(['roles', 'permissions', 'business']));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
        ]);

        $user->update($request->except(['password', 'role']));

        if ($request->has('role')) {
            $user->syncRoles([$request->role]);
        }

        return response()->json($user->load('roles'));
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'User deleted successfully']);
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return response()->json($user);
    }

    // Roles management
    public function roles()
    {
        return response()->json(Role::with('permissions')->get());
    }

    public function createRole(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:roles']);
        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);

        if ($request->permissions) {
            $role->syncPermissions($request->permissions);
        }

        return response()->json($role->load('permissions'), 201);
    }

    public function updateRole(Request $request, Role $role)
    {
        if ($request->has('name')) {
            $role->update(['name' => $request->name]);
        }
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return response()->json($role->load('permissions'));
    }

    public function deleteRole(Role $role)
    {
        $role->delete();
        return response()->json(['message' => 'Role deleted']);
    }

    public function permissions()
    {
        return response()->json(Permission::all());
    }

    public function createPermission(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:permissions']);
        $permission = Permission::create(['name' => $request->name, 'guard_name' => 'web']);
        return response()->json($permission, 201);
    }
}
