<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\SiteSetting;
use App\Services\ImageCompressionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KtaCustomizerController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::current();
        // Sample member for live WYSIWYG preview
        $sampleMember = Member::first() ?? new Member([
            'nama' => 'NAUFAL LINSKI WIRA FIGO',
            'nama_lapangan' => 'NAUFAL',
            'nia' => 'GPA.XXV.065',
            'nis' => '32282',
            'ttl_raw' => 'KEDIRI, 22 MARET 2009',
            'jenis_kelamin' => 'LAKI-LAKI',
            'no_hp' => '+62 857-8409-9733',
            'agama' => 'ISLAM',
            'alamat' => 'DSN. WATUGEDE, KEC. PUNCU, KAB. KEDIRI',
            'tipe_anggota' => 'anggota',
        ]);

        return view('manage.kta-customizer', compact('settings', 'sampleMember'));
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = SiteSetting::current();

        $data = $request->validate([
            'kta_layout_mode' => ['required', 'in:standard,canva_bg'],
            'kta_header_bg' => ['required', 'string', 'max:30'],
            'kta_title_1' => ['required', 'string', 'max:255'],
            'kta_title_2' => ['required', 'string', 'max:255'],
            'kta_title_3' => ['required', 'string', 'max:500'],
            'kta_title_4' => ['required', 'string', 'max:255'],
            'kta_title_4_color' => ['required', 'string', 'max:30'],
            'kta_sign_city' => ['required', 'string', 'max:100'],
            'kta_sign_role' => ['required', 'string', 'max:100'],
            'kta_sign_name' => ['required', 'string', 'max:100'],
            'kta_watermark_opacity' => ['required', 'numeric', 'min:0.01', 'max:0.50'],
            'logo_left' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'logo_right' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'watermark' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'signature' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'canva_background' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
        ]);

        // Upload Logo Left (SMK)
        if ($request->hasFile('logo_left')) {
            if ($settings->kta_logo_left_path && Storage::disk('public')->exists($settings->kta_logo_left_path)) {
                Storage::disk('public')->delete($settings->kta_logo_left_path);
            }
            $data['kta_logo_left_path'] = ImageCompressionService::store($request->file('logo_left'), 'kta/logos');
        } elseif ($request->boolean('remove_logo_left')) {
            if ($settings->kta_logo_left_path && Storage::disk('public')->exists($settings->kta_logo_left_path)) {
                Storage::disk('public')->delete($settings->kta_logo_left_path);
            }
            $data['kta_logo_left_path'] = null;
        }

        // Upload Logo Right (GPA)
        if ($request->hasFile('logo_right')) {
            if ($settings->kta_logo_right_path && Storage::disk('public')->exists($settings->kta_logo_right_path)) {
                Storage::disk('public')->delete($settings->kta_logo_right_path);
            }
            $data['kta_logo_right_path'] = ImageCompressionService::store($request->file('logo_right'), 'kta/logos');
        } elseif ($request->boolean('remove_logo_right')) {
            if ($settings->kta_logo_right_path && Storage::disk('public')->exists($settings->kta_logo_right_path)) {
                Storage::disk('public')->delete($settings->kta_logo_right_path);
            }
            $data['kta_logo_right_path'] = null;
        }

        // Upload Watermark
        if ($request->hasFile('watermark')) {
            if ($settings->kta_watermark_path && Storage::disk('public')->exists($settings->kta_watermark_path)) {
                Storage::disk('public')->delete($settings->kta_watermark_path);
            }
            $data['kta_watermark_path'] = ImageCompressionService::store($request->file('watermark'), 'kta/watermarks');
        } elseif ($request->boolean('remove_watermark')) {
            if ($settings->kta_watermark_path && Storage::disk('public')->exists($settings->kta_watermark_path)) {
                Storage::disk('public')->delete($settings->kta_watermark_path);
            }
            $data['kta_watermark_path'] = null;
        }

        // Upload Signature
        if ($request->hasFile('signature')) {
            if ($settings->kta_signature_path && Storage::disk('public')->exists($settings->kta_signature_path)) {
                Storage::disk('public')->delete($settings->kta_signature_path);
            }
            $data['kta_signature_path'] = ImageCompressionService::store($request->file('signature'), 'kta/signatures');
        } elseif ($request->boolean('remove_signature')) {
            if ($settings->kta_signature_path && Storage::disk('public')->exists($settings->kta_signature_path)) {
                Storage::disk('public')->delete($settings->kta_signature_path);
            }
            $data['kta_signature_path'] = null;
        }

        // Upload Canva Background (full card image from Canva export)
        if ($request->hasFile('canva_background')) {
            if ($settings->kta_background_path && Storage::disk('public')->exists($settings->kta_background_path)) {
                Storage::disk('public')->delete($settings->kta_background_path);
            }
            $data['kta_background_path'] = ImageCompressionService::store($request->file('canva_background'), 'kta/backgrounds');
        } elseif ($request->boolean('remove_canva_background')) {
            if ($settings->kta_background_path && Storage::disk('public')->exists($settings->kta_background_path)) {
                Storage::disk('public')->delete($settings->kta_background_path);
            }
            $data['kta_background_path'] = null;
        }

        $settings->update($data);

        return back()->with('status', 'Desain template KTA berhasil diperbarui! Perubahan otomatis diterapkan ke seluruh kartu dan file cetak PDF.');
    }

    public function reset(): RedirectResponse
    {
        $settings = SiteSetting::current();

        // Delete uploaded files if any
        foreach (['kta_logo_left_path', 'kta_logo_right_path', 'kta_watermark_path', 'kta_signature_path', 'kta_background_path'] as $field) {
            if ($settings->{$field} && Storage::disk('public')->exists($settings->{$field})) {
                Storage::disk('public')->delete($settings->{$field});
            }
        }

        $settings->update([
            'kta_layout_mode' => 'standard',
            'kta_background_path' => null,
            'kta_header_bg' => '#f97316',
            'kta_title_1' => 'KARTU TANDA ANGGOTA',
            'kta_title_2' => 'GENERASI PECINTA ALAM SMK CANDA BHIRAWA',
            'kta_title_3' => 'Jl. Mayjen Mas Isman Tulungrejo - Pare - Kediri website : https://smkcbpare.sch.id',
            'kta_title_4' => 'PARE - KEDIRI',
            'kta_title_4_color' => '#990000',
            'kta_logo_left_path' => null,
            'kta_logo_right_path' => null,
            'kta_watermark_path' => null,
            'kta_watermark_opacity' => 0.09,
            'kta_sign_city' => 'Pare',
            'kta_sign_role' => 'Pembina GPA SMK CB',
            'kta_sign_name' => 'RICKY HIDAYAT, S.Pd',
            'kta_signature_path' => null,
        ]);

        return back()->with('status', 'Template KTA berhasil dikembalikan ke format standar fisik asli.');
    }
}
