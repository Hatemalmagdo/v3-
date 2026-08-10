<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display all HR users with their roles & permissions.
     * Only accessible by super_admin.
     */
    public function index()
    {
        $users = User::with('roles', 'permissions')
            ->whereHas('roles', fn($q) => $q->whereIn('name', ['hr', 'super_admin']))
            ->get()
            ->map(function ($user) {
                return [
                    'id'            => $user->id,
                    'name'          => $user->name,
                    'username'      => $user->username,
                    'email'         => $user->email,
                    'status'        => $user->status,
                    'role'          => $user->roles->first()?->name,
                    'permissions'   => $user->getDirectPermissions()->pluck('name'),
                    'is_super_admin'=> $user->hasRole('super_admin'),
                ];
            });

        $allPermissions = Permission::all()->map(fn($p) => [
            'id'   => $p->id,
            'name' => $p->name,
        ]);

        return Inertia::render('Admin/Users/Index', [
            'users'          => $users,
            'allPermissions' => $allPermissions,
        ]);
    }

    /**
     * Create a new HR user with specified permissions.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'username'      => ['required', 'string', 'max:255', 'unique:users,username'],
            'email'         => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'      => ['required', 'string', 'min:8'],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'username' => $validated['username'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status'   => 'active',
        ]);

        $user->assignRole('hr');

        if (!empty($validated['permissions'])) {
            $user->syncPermissions($validated['permissions']);
        }

        return redirect()->back()->with('success', 'تم إنشاء حساب المستخدم بنجاح');
    }

    /**
     * Update an existing HR user's data and permissions.
     */
    public function update(Request $request, User $user)
    {
        // Protect the last super_admin
        if ($user->hasRole('super_admin')) {
            return redirect()->back()->with('error', 'لا يمكن تعديل حساب المدير الرئيسي');
        }

        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'username'      => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'email'         => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password'      => ['nullable', 'string', 'min:8'],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $data = [
            'name'     => $validated['name'],
            'username' => $validated['username'],
            'email'    => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);
        $user->syncPermissions($validated['permissions'] ?? []);

        return redirect()->back()->with('success', 'تم تحديث بيانات المستخدم بنجاح');
    }

    /**
     * Delete an HR user (cannot delete super_admin or self).
     */
    public function destroy(User $user)
    {
        if ($user->hasRole('super_admin')) {
            return redirect()->back()->with('error', 'لا يمكن حذف المدير الرئيسي');
        }

        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'لا يمكنك حذف حسابك الخاص');
        }

        $user->delete();

        return redirect()->back()->with('success', 'تم حذف المستخدم بنجاح');
    }
}
