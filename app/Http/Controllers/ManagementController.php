<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Member;
use App\Models\User;
use App\Models\WebLog;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagementController extends Controller
{
    public function index(): View
    {
        return view('manage.dashboard', [
            'newsCount' => Content::query()->where('type', 'berita')->count(),
            'materialCount' => Content::query()->where('type', 'materi')->count(),
            'activeMemberCount' => Member::query()->where('tipe_anggota', 'anggota')->where('status_keanggotaan', 'Aktif')->count(),
            'cohortCount' => Member::query()->where('tipe_anggota', 'anggota')->where('status_keanggotaan', 'Aktif')->whereNotNull('angkatan')->distinct('angkatan')->count('angkatan'),
            'userCount' => User::query()->count(),
            'recentLogs' => WebLog::query()->with('user:id,name,role')->latest()->limit(5)->get(),
            'recentMembers' => Member::query()->latest('id')->limit(5)->get(),
        ]);
    }

    public function users(): View
    {
        return view('manage.users', ['users' => User::query()->with('roles')->orderBy('name')->get(), 'documentationAdmins' => User::query()->where('is_documentation_admin', true)->get(), 'roles' => Role::query()->where('is_active', true)->orderBy('name')->get()]);
    }

    public function updateUserRoles(Request $request, User $user): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperadmin(), 403);
        $data = $request->validate([
            'role_ids' => ['nullable', 'array'],
            'role_ids.*' => ['integer', 'distinct', 'exists:roles,id'],
        ]);
        $roles = Role::query()->whereIn('id', $data['role_ids'] ?? [])->where('is_active', true)->pluck('id');
        abort_if($roles->count() !== count($data['role_ids'] ?? []), 422, 'Role tidak aktif atau tidak ditemukan.');
        $user->roles()->sync($roles->all());
        WebLog::create([
            'user_id' => auth()->id(),
            'method' => $request->method(),
            'path' => $request->path(),
            'action' => 'rbac.user.roles.updated',
            'status_code' => 200,
            'ip_address' => $request->ip(),
            'user_agent' => 'RBAC target='.$user->id.' role_ids='.implode(',', $roles->all()),
        ]);

        return to_route('manage.users')->with('status', 'Role user berhasil diperbarui.');
    }

    public function documentationAdmin(): View
    {
        abort_unless(auth()->user()->isSuperadmin(), 403);
        return view('manage.documentation-admin', [
            'members' => User::query()->where('role', 'anggota')->orderBy('name')->get(),
        ]);
    }

    public function updateDocumentationAdmin(\Illuminate\Http\Request $request): \Illuminate\Http\RedirectResponse
    {
        return $this->assignDocumentationAdmin($request);
    }


    public function assignDocumentationAdmin(\Illuminate\Http\Request $request): \Illuminate\Http\RedirectResponse
    {
        abort_unless(auth()->user()->isSuperadmin(), 403);
        $data = $request->validate([
            'user_ids' => ['nullable', 'array'],
            'user_ids.*' => ['integer', 'distinct', 'exists:users,id'],
        ]);
        $added = User::query()->whereIn('id', $data['user_ids'] ?? [])->where('role', 'anggota')->pluck('id');
        abort_if($added->count() !== count($data['user_ids'] ?? []), 422, 'Semua Sie Dokumentasi harus berasal dari anggota.');
        $existing = User::query()->where('is_documentation_admin', true)->where('role', 'anggota')->pluck('id');
        $allDocumentation = $existing->merge($added)->unique()->values();
        User::query()->where('is_documentation_admin', true)->update(['is_documentation_admin' => false]);
        User::query()->whereIn('id', $allDocumentation)->update(['is_documentation_admin' => true]);
        return back()->with('status', 'Anggota Sie Dokumentasi berhasil ditambahkan.');
    }
}
