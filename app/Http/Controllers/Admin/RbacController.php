<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RbacController extends Controller
{
    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'confirmed', Password::min(8)],
            'roles' => ['nullable', 'string', 'exists:roles,name'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'nama' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $roles = !empty($data['roles']) ? [$data['roles']] : ['Admin'];
        $user->syncRoles($roles);
        $user->load('roles');
        $user->role_id = $user->roles->first()->id ?? null;
        $user->save();

        return back()->with('success', 'Pengguna baru berhasil dibuat.');
    }

    public function index()
    {
        // Eager load roles & permissions untuk menghindari N+1 query
        // Gunakan pagination untuk mencegah load ribuan user sekaligus
        $users = User::with(['roles', 'permissions'])->orderBy('nama')->paginate(min((int) request('per_page', 20), 100))->withQueryString();

        $roles = Role::orderBy('name')->get(['id', 'name']);
        $permissions = Permission::orderBy('name')->get(['id', 'name']);

        return view('admin.rbac.index', compact('users', 'roles', 'permissions'));
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'roles' => ['array'],
            'roles.*' => ['string', 'exists:roles,name'],
            'permissions' => ['array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $user->name = $data['name'];
        $user->nama = $data['name'];
        $user->email = $data['email'];
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        // Sinkronkan roles & permissions
        $user->syncRoles($data['roles'] ?? []);
        $user->syncPermissions($data['permissions'] ?? []);

        // Sync legacy role_id (ambil role pertama jika ada)
        $user->load('roles');
        $user->role_id = $user->roles->first()->id ?? null;
        $user->save();

        return back()->with('success', 'Role & izin pengguna diperbarui.');
    }

    public function destroyUser(Request $request, User $user)
    {
        // Cegah pengguna menghapus dirinya sendiri
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        // Hapus seluruh role & permission terkait sebelum menghapus akun
        $user->syncRoles([]);
        $user->syncPermissions([]);

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
