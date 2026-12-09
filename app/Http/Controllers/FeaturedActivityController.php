<?php

namespace App\Http\Controllers;

use App\Models\FeaturedActivity;
use App\Services\ImageCompressionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FeaturedActivityController extends Controller
{
    public function index(): View
    {
        return view('manage.featured-activities.index', [
            'activities' => FeaturedActivity::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('manage.featured-activities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        if ($request->hasFile('logo')) {
            $data['logo_path'] = ImageCompressionService::store($request->file('logo'), 'featured-activities');
        }
        FeaturedActivity::query()->create($data);
        return redirect()->route('manage.featured-activities.index')->with('status', 'Kegiatan unggulan berhasil ditambahkan.');
    }

    public function edit(FeaturedActivity $featuredActivity): View
    {
        return view('manage.featured-activities.edit', ['activity' => $featuredActivity]);
    }

    public function update(Request $request, FeaturedActivity $featuredActivity): RedirectResponse
    {
        $data = $this->validated($request);
        if ($request->hasFile('logo')) {
            $oldLogo = $featuredActivity->logo_path;
            $data['logo_path'] = ImageCompressionService::store($request->file('logo'), 'featured-activities');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
        } elseif ($request->boolean('remove_logo')) {
            if ($featuredActivity->logo_path && Storage::disk('public')->exists($featuredActivity->logo_path)) {
                Storage::disk('public')->delete($featuredActivity->logo_path);
            }
            $data['logo_path'] = null;
        }
        $featuredActivity->update($data);
        return redirect()->route('manage.featured-activities.index')->with('status', 'Kegiatan unggulan berhasil diperbarui.');
    }

    public function destroy(FeaturedActivity $featuredActivity): RedirectResponse
    {
        if ($featuredActivity->logo_path && Storage::disk('public')->exists($featuredActivity->logo_path)) {
            Storage::disk('public')->delete($featuredActivity->logo_path);
        }
        $featuredActivity->delete();
        return back()->with('status', 'Kegiatan unggulan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'icon' => ['required', 'string', 'max:50', 'regex:/^[a-z0-9-]+$/'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
            'color' => ['required', 'string', 'max:30', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'link_url' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
        unset($validated['logo'], $validated['remove_logo']);
        return $validated;
    }
}
