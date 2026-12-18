<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\WebLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RoleManagementController extends Controller
{
    public function index(): View
    {
        return view('manage.roles.index', [
            'roles' => Role::withCount('users')->with('permissions')->orderBy('name')->get(),
            'permissions' => Permission::orderBy('module')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['integer', 'distinct', 'exists:permissions,id'],
        ]);
        $role = Role::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'] ?? null,
            'is_system' => false,
            'is_active' => true,
        ]);
        $role->permissions()->sync($data['permission_ids'] ?? []);
        $this->audit('rbac.role.created', $role->id, ['permission_count' => count($data['permission_ids'] ?? [])]);

        return to_route('manage.roles.index')->with('status', 'Role berhasil dibuat.');
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['integer', 'distinct', 'exists:permissions,id'],
        ]);
        $role->update(['name' => $data['name'], 'description' => $data['description'] ?? null]);
        $role->permissions()->sync($data['permission_ids'] ?? []);
        $this->audit('rbac.role.updated', $role->id, ['permission_count' => count($data['permission_ids'] ?? [])]);

        return to_route('manage.roles.index')->with('status', 'Role berhasil diperbarui.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->is_system) {
            return back()->withErrors(['role' => 'Role sistem tidak dapat dihapus.']);
        }
        if ($role->users()->exists()) {
            return back()->withErrors(['role' => 'Role yang masih digunakan user tidak dapat dihapus.']);
        }
        $roleId = $role->id;
        $role->delete();
        $this->audit('rbac.role.deleted', $roleId);

        return to_route('manage.roles.index')->with('status', 'Role berhasil dihapus.');
    }

    public function toggle(Role $role): RedirectResponse
    {
        if ($role->is_system) {
            return back()->withErrors(['role' => 'Role sistem tidak dapat dinonaktifkan.']);
        }
        $role->update(['is_active' => ! $role->is_active]);
        $this->audit('rbac.role.toggled', $role->id, ['is_active' => $role->is_active]);

        return to_route('manage.roles.index')->with('status', 'Status role berhasil diubah.');
    }

    private function audit(string $action, int $targetId, array $summary = []): void
    {
        WebLog::create([
            'user_id' => auth()->id(),
            'method' => request()->method(),
            'path' => request()->path(),
            'action' => $action,
            'status_code' => 200,
            'ip_address' => request()->ip(),
            'user_agent' => 'RBAC target='.$targetId.' '.json_encode($summary),
        ]);
    }
}
