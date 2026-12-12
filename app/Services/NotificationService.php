<?php

namespace App\Services;

use App\Models\CandidateRegistration;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function memberNiaIssued(\App\Models\Member $member, string $initialPassword): void
    {
        $settings = SiteSetting::current();
        $login = $member->nia ?: $member->user?->email;
        $message = "Selamat {$member->nama}, NIA GPA kamu telah diterbitkan.\n\n".
            "Angkatan: {$member->angkatan}\n".
            "Login akun anggota:\n".
            "Username/NIA: {$login}\n".
            "Password awal: {$initialPassword}\n\n".
            "Silakan login dan segera ganti password. Website: ".url('/login');

        if ($settings->whatsapp_notifications_enabled && $settings->getWhatsappApiTokenForConfig() && $member->no_hp) {
            try {
                $this->sendWhatsapp($member->no_hp, $message, $settings);
            } catch (\Throwable $exception) {
                Log::warning('GPA member NIA WhatsApp notification failed', ['member_id' => $member->id, 'error' => $exception->getMessage()]);
            }
        }

        if ($settings->email_notifications_enabled && $member->user?->email) {
            try {
                $this->sendEmail($member->user->email, 'Akun anggota GPA dan NIA diterbitkan', $message, $settings);
            } catch (\Throwable $exception) {
                Log::warning('GPA member NIA email notification failed', ['member_id' => $member->id, 'error' => $exception->getMessage()]);
            }
        }
    }

    public function directNiaSubmitted(CandidateRegistration $candidate, string $loginUsername, string $initialPassword): void
    {
        $settings = SiteSetting::current();
        $message = "Form NIA GPA berhasil diterima untuk {$candidate->nama}.\n\n".
            "Username login: {$loginUsername}\n".
            "Password awal: {$initialPassword}\n\n".
            "Wajib mengganti password setelah login pertama. Data menunggu pemeriksaan Admin/Sie Dokumentasi dan persetujuan pengurus.\n".
            "Login: ".url('/login');
        if ($settings->whatsapp_notifications_enabled && $settings->getWhatsappApiTokenForConfig() && $candidate->no_hp) {
            try {
                $this->sendWhatsapp($candidate->no_hp, $message, $settings);
            } catch (\Throwable $exception) {
                Log::warning('GPA direct NIA WhatsApp notification failed', ['candidate_id' => $candidate->id, 'error' => $exception->getMessage()]);
            }
        }
        if ($settings->email_notifications_enabled && $candidate->email) {
            try {
                $this->sendEmail($candidate->email, 'Form NIA GPA diterima', $message, $settings);
            } catch (\Throwable $exception) {
                Log::warning('GPA direct NIA email notification failed', ['candidate_id' => $candidate->id, 'error' => $exception->getMessage()]);
            }
        }
    }

    public function candidateDataCorrectionRequired(CandidateRegistration $candidate, string $customNote = ''): void
    {
        $settings = SiteSetting::current();
        $gaps = $candidate->niaDataGaps();
        if ($gaps === [] && blank($customNote)) {
            throw new \RuntimeException('Data calon sudah lengkap; notifikasi koreksi tidak diperlukan.');
        }
        if (! $settings->whatsapp_notifications_enabled || blank($settings->getWhatsappApiTokenForConfig())) {
            throw new \RuntimeException('Gateway WhatsApp belum aktif atau token belum diatur.');
        }
        if (blank($candidate->no_hp)) {
            throw new \RuntimeException('Nomor WhatsApp calon belum tersedia.');
        }

        $details = collect($gaps)->map(fn (string $gap) => '- '.$gap)->all();
        if (filled($customNote)) {
            $details[] = '- Catatan admin: '.$customNote;
        }
        $message = "Halo {$candidate->nama}, data pendaftaran GPA perlu dilengkapi/diperbaiki:\n\n".
            implode("\n", $details).
            "\n\nNIS dari sekolah wajib tepat 5 digit angka. Silakan lengkapi melalui portal calon anggota: ".url('/login');

        $this->sendWhatsapp($candidate->no_hp, $message, $settings);
    }

    public function candidateRegistered(CandidateRegistration $candidate): void
    {
        $settings = SiteSetting::current();
        $message = "Pendaftaran GPA berhasil. Kode: {$candidate->registration_code}. Login: kode pendaftaran, password: nomor WhatsApp. Cek status di website GPA.";

        if ($settings->email_notifications_enabled && $candidate->email) {
            try {
                $this->sendEmail($candidate->email, 'Pendaftaran GPA berhasil', $message, $settings);
            } catch (\Throwable $exception) {
                Log::warning('GPA email notification failed', ['error' => $exception->getMessage()]);
            }
        }

        if ($settings->whatsapp_notifications_enabled && $settings->getWhatsappApiTokenForConfig() && $candidate->no_hp) {
            try {
                $this->sendWhatsapp($candidate->no_hp, $message, $settings);
            } catch (\Throwable $exception) {
                Log::warning('GPA WhatsApp notification failed', ['error' => $exception->getMessage()]);
            }
        }
    }

    public function sendEmail(string $recipient, string $subject, string $message, ?SiteSetting $settings = null): void
    {
        $settings ??= SiteSetting::current();

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => $settings->mail_host ?: config('mail.mailers.smtp.host'),
            'mail.mailers.smtp.port' => $settings->mail_port ?: config('mail.mailers.smtp.port'),
            'mail.mailers.smtp.username' => $settings->mail_username ?: config('mail.mailers.smtp.username'),
            'mail.mailers.smtp.password' => $settings->getMailPasswordForConfig(),
            'mail.mailers.smtp.scheme' => $settings->mail_scheme ?: config('mail.mailers.smtp.scheme'),
            'mail.from.address' => $settings->mail_from_address ?: ($settings->email ?: config('mail.from.address')),
            'mail.from.name' => $settings->mail_from_name ?: $settings->site_name,
        ]);

        Mail::raw($message, fn ($mail) => $mail->to($recipient)->subject($subject));
    }

    public function sendWhatsapp(string $recipient, string $message, ?SiteSetting $settings = null): void
    {
        $settings ??= SiteSetting::current();
        $token = $settings->getWhatsappApiTokenForConfig();

        if (blank($token)) {
            throw new \RuntimeException('Token Fonnte belum diatur.');
        }

        $apiUrl = $settings->whatsapp_api_url ?: 'https://api.fonnte.com/send';
        $target = preg_replace('/\D+/', '', $recipient);
        if (str_starts_with($target, '0')) {
            $target = '62'.substr($target, 1);
        }

        $response = Http::asForm()->timeout(15)->withHeaders([
            'Authorization' => $token,
        ])->post($apiUrl, [
            'target' => $target,
            'message' => $message,
        ])->throw();

        $payload = $response->json();
        if (is_array($payload) && array_key_exists('status', $payload) && $payload['status'] === false) {
            throw new \RuntimeException('Fonnte menolak pengiriman: '.($payload['reason'] ?? 'alasan tidak tersedia'));
        }
    }
}
