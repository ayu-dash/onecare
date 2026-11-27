<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateRolePermissionsRequest;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RbacController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()?->can('rbac.view') || auth()->user()?->can('rbac.update'), 403);
        $roles = Role::with('permissions:id,slug')->orderByRaw("CASE slug WHEN 'admin' THEN 0 WHEN 'teknisi' THEN 1 WHEN 'tenant' THEN 2 ELSE 3 END")->get();
        $permissions = Permission::orderBy('group')->orderBy('name')->get()->groupBy('group');

        return view('admin.rbac', [
            'title' => 'RBAC',
            'roles' => $roles,
            'permissionGroups' => $permissions,
        ]);
    }

    public function update(UpdateRolePermissionsRequest $request, Role $role): RedirectResponse
    {
        $permissionIds = Permission::whereIn('slug', $request->validated('permissions', []))->pluck('id');
        $role->permissions()->sync($permissionIds);

        return redirect()->route('rbac.index')->with('success', 'Permission role '.$role->name.' berhasil diperbarui.');
    }
}
