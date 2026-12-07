<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    public function index()
    {
        $users = User::with(['roles', 'permissions'])->orderBy('id')->paginate(15);
        $roles = Role::with('permissions')->get();

        return view('usuarios.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();
        $permissions = Permission::orderBy('name')->get();

        return view('usuarios.create', compact('roles', 'permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|exists:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'email_verified_at' => now(),
        ]);

        $user->assignRole($request->role);

        $role = Role::findByName($request->role);
        $directPermissions = array_diff($request->input('permissions', []), $role->permissions->pluck('name')->toArray());
        $user->syncPermissions($directPermissions);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario creado y permisos asignados correctamente.');
    }

    public function show(User $usuario)
    {
        $usuario->load(['roles', 'permissions']);
        $allPermissions = $usuario->getAllPermissions()->pluck('name');

        return view('usuarios.show', compact('usuario', 'allPermissions'));
    }

    public function edit(User $usuario)
    {
        $roles = Role::orderBy('name')->get();
        $permissions = Permission::orderBy('name')->get();
        $userRole = $usuario->roles->first()?->name;
        $userDirectPermissions = $usuario->getDirectPermissions()->pluck('name')->toArray();
        $effectivePermissions = $usuario->getAllPermissions()->pluck('name')->toArray();

        return view('usuarios.edit', compact(
            'usuario',
            'roles',
            'permissions',
            'userRole',
            'userDirectPermissions',
            'effectivePermissions'
        ));
    }

    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $usuario->id,
            'role' => 'required|exists:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $usuario->update($data);
        $usuario->syncRoles([$request->role]);

        $role = Role::findByName($request->role);
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        $selectedPermissions = $request->input('permissions', []);

        // Guarda como permisos directos los que exceden el rol base
        $extraPermissions = array_diff($selectedPermissions, $rolePermissions);
        $usuario->syncPermissions($extraPermissions);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario y permisos actualizados correctamente.');
    }

    public function destroy(User $usuario)
    {
        if ($usuario->id === (int) Auth::id()) {
            return back()->with('Error', 'No puedes eliminar tu propio usuario.');
        }

        $usuario->delete();

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}
