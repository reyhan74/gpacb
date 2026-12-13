<?php

namespace App\Http\Controllers;

use App\Models\WebLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WebLogController extends Controller
{
    public function index(Request $request): View
    {
        $perPage = in_array((int) $request->input('per_page', 15), [10, 15, 25, 50, 100], true) ? (int) $request->input('per_page', 15) : 15;
        $logs = WebLog::query()
            ->with('user:id,name,email,role')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $term = '%' . $request->string('search')->toString() . '%';
                $query->where(function ($inner) use ($term): void {
                    $inner->where('path', 'like', $term)
                        ->orWhere('action', 'like', $term)
                        ->orWhere('ip_address', 'like', $term)
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $term)->orWhere('email', 'like', $term));
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('manage.web-logs', compact('logs', 'perPage'));
    }
}
