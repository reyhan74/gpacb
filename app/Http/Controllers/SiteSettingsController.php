<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Services\ImageCompressionService;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiteSettingsController extends Controller
{
    public function edit(): View
    {
        return view('manage.settings', ['settings' => SiteSetting::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless(in_array($request->user()?->role, ['superadmin', 'admin'], true), 403);
        abort_if($request->user()?->role === 'admin' && $request->boolean('bypass_materi_stage'), 403);
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'slideshow_duration' => ['sometimes', 'integer', 'min:3', 'max:60'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
            'school_name' => ['nullable', 'string', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'tiktok_url' => ['nullable', 'url', 'max:255'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'whatsapp_group_link' => ['nullable', 'url', 'max:255', 'regex:/^https:\/\/chat\.whatsapp\.com\//i'],
            'diklat_ruang_schedule' => ['nullable', 'date'],
            'diklat_sar_schedule' => ['nullable', 'date', 'after_or_equal:diklat_ruang_schedule'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'supervisor_name' => ['nullable', 'string', 'max:255'],
            'about_text' => ['nullable', 'string'],
            'contact_info' => ['nullable', 'string'],
            'email_notifications_enabled' => ['nullable', 'boolean'],
            'mail_host' => ['nullable', 'string', 'max:255'],
            'mail_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'mail_scheme' => ['nullable', 'in:tls,ssl'],
            'mail_username' => ['nullable', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:1000'],
            'mail_from_address' => ['nullable', 'email', 'max:255'],
            'mail_from_name' => ['nullable', 'string', 'max:255'],
            'whatsapp_notifications_enabled' => ['nullable', 'boolean'],
            'whatsapp_api_url' => ['nullable', 'url', 'max:500'],
            'whatsapp_api_token' => ['nullable', 'string', 'max:1000'],
            'bypass_materi_stage' => ['nullable', 'boolean'],
        ]);

        $settings = SiteSetting::current();
        unset($data['logo'], $data['remove_logo']);
        $data['email_notifications_enabled'] = $request->boolean('email_notifications_enabled');
        $data['whatsapp_notifications_enabled'] = $request->boolean('whatsapp_notifications_enabled');
        $data['bypass_materi_stage'] = $request->boolean('bypass_materi_stage');
        if (! $request->filled('mail_password')) {
            unset($data['mail_password']);
        }
        if (! $request->filled('whatsapp_api_token')) {
            unset($data['whatsapp_api_token']);
        }

        if ($request->hasFile('logo')) {
            $oldLogo = $settings->logo_path;
            $data['logo_path'] = ImageCompressionService::store($request->file('logo'), 'branding');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
        } elseif ($request->boolean('remove_logo') && $settings->logo_path) {
            if (Storage::disk('public')->exists($settings->logo_path)) {
                Storage::disk('public')->delete($settings->logo_path);
            }
            $data['logo_path'] = null;
        }

        $wasBypassEnabled = (bool) $settings->bypass_materi_stage;
        $settings->update($data);

        if (! $wasBypassEnabled && $settings->bypass_materi_stage) {
            $now = now();
            \App\Models\CandidateRegistration::query()
                ->whereNotIn('status', ['member', 'rejected'])
                ->whereNull('nia_issued_at')
                ->update([
                    'materi_status' => 'passed',
                    'diklat_ruang_status' => 'passed',
                    'diklat_sar_status' => 'passed',
                    'materi_date' => $now->toDateString(),
                    'diklat_ruang_date' => $now->toDateString(),
                    'diklat_sar_date' => $now->toDateString(),
                    'status' => 'nia_eligible',
                    'nia_eligible_at' => $now,
                    'reviewed_by' => $request->user()->id,
                    'reviewed_at' => $now,
                ]);
        }

        return back()->with('status', 'Informasi website berhasil diperbarui.');
    }

    public function testEmail(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'test_email_recipient' => ['required', 'email', 'max:255'],
        ]);
        $settings = SiteSetting::current();

        if (! $settings->email_notifications_enabled) {
            return back()->withErrors(['test_email_recipient' => 'Aktifkan Notifikasi Email (SMTP) terlebih dahulu.']);
        }

        try {
            app(NotificationService::class)->sendEmail(
                $data['test_email_recipient'],
                'Tes Email GPA berhasil',
                "Tes Email GPA berhasil. Gateway SMTP aktif dan siap mengirim notifikasi otomatis. Waktu tes: ".now()->locale('id')->isoFormat('D MMMM Y, HH:mm').'.',
                $settings,
            );
        } catch (\Throwable $exception) {
            report($exception);
            return back()->withErrors(['test_email_recipient' => 'Email gagal dikirim: '.$exception->getMessage()]);
        }

        return back()->with('status', 'Email tes berhasil dikirim ke '.$data['test_email_recipient'].'.');
    }

    public function testWhatsapp(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'test_whatsapp_recipient' => ['required', 'string', 'min:8', 'max:30'],
        ]);
        $settings = SiteSetting::current();

        if (! $settings->whatsapp_notifications_enabled) {
            return back()->withErrors(['test_whatsapp_recipient' => 'Aktifkan Gateway WhatsApp terlebih dahulu.']);
        }

        try {
            app(NotificationService::class)->sendWhatsapp(
                $data['test_whatsapp_recipient'],
                "Tes WhatsApp GPA berhasil. Gateway Fonnte aktif dan siap mengirim notifikasi otomatis. Waktu tes: ".now()->locale('id')->isoFormat('D MMMM Y, HH:mm').'.',
                $settings,
            );
        } catch (\Throwable $exception) {
            report($exception);
            return back()->withErrors(['test_whatsapp_recipient' => 'WhatsApp gagal dikirim: '.$exception->getMessage()]);
        }

        return back()->with('status', 'WhatsApp tes berhasil dikirim ke '.preg_replace('/\D+/', '', $data['test_whatsapp_recipient']).'.');
    }

    public function logo()
    {
        $settings = SiteSetting::current();
        abort_unless($settings->logo_path && Storage::disk('public')->exists($settings->logo_path), 404);

        return Storage::disk('public')->response($settings->logo_path);
    }
}
