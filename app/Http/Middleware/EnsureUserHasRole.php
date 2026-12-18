<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        $allowed = $user !== null && (
            in_array($user->role, $roles, true)
            || (in_array('documentation', $roles, true) && $user->role === 'anggota' && $user->is_documentation_admin)
            || ($this->dynamicRoleAllowed($user, $roles) && ! $this->isStrictSuperadminOnly($roles))
        );
        abort_unless($allowed, 403);

        return $next($request);
    }

    private function dynamicRoleAllowed(object $user, array $roles): bool
    {
        if (! $user->roles()->exists()) {
            return false;
        }

        $permissionMap = [
            'admin' => ['dashboard.view', 'members.view', 'members.manage', 'candidates.view', 'candidates.manage', 'cms.manage', 'users.manage'],
            'editor' => ['cms.manage'],
            'pembina' => ['members.view', 'candidates.view', 'activities.view', 'training.view', 'training.evaluate', 'inventory.view'],
            'pelatih' => ['members.view', 'candidates.view', 'activities.view', 'training.view', 'training.manage', 'training.evaluate', 'inventory.view'],
            'documentation' => ['members.view', 'candidates.view', 'cms.manage'],
        ];

        foreach ($roles as $legacyRole) {
            foreach ($permissionMap[$legacyRole] ?? [] as $permission) {
                if ($user->hasPermission($permission)) {
                    return true;
                }
            }
        }

        return false;
    }

    private function isStrictSuperadminOnly(array $roles): bool
    {
        return $roles === ['superadmin'];
    }
}
