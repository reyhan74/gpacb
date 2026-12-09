<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

#[Fillable([
    'site_name', 'logo_path', 'slideshow_duration', 'school_name', 'instagram_url', 'tiktok_url', 'whatsapp_number', 'whatsapp_group_link', 'diklat_ruang_schedule', 'diklat_sar_schedule', 'email',
    'address', 'supervisor_name', 'about_text', 'contact_info',
    'email_notifications_enabled', 'mail_host', 'mail_port', 'mail_scheme', 'mail_username', 'mail_password', 'mail_from_address', 'mail_from_name', 'bypass_materi_stage',
    'whatsapp_notifications_enabled', 'whatsapp_api_url', 'whatsapp_api_token',
    // KTA Customizer Fields
    'kta_header_bg', 'kta_background_path', 'kta_layout_mode',
    'kta_title_1', 'kta_title_2', 'kta_title_3', 'kta_title_4', 'kta_title_4_color',
    'kta_logo_left_path', 'kta_logo_right_path', 'kta_watermark_path', 'kta_watermark_opacity',
    'kta_sign_city', 'kta_sign_role', 'kta_sign_name', 'kta_signature_path',
])]
class SiteSetting extends Model
{
    public static function current(): self
    {
        $defaults = [
            'site_name' => 'Generasi Pencinta Alam',
            'school_name' => 'SMK Canda Bhirawa Pare',
            'kta_header_bg' => '#f97316',
            'kta_title_1' => 'KARTU TANDA ANGGOTA',
            'kta_title_2' => 'GENERASI PECINTA ALAM SMK CANDA BHIRAWA',
            'kta_title_3' => 'Jl. Mayjen Mas Isman Tulungrejo - Pare - Kediri website : https://smkcbpare.sch.id',
            'kta_title_4' => 'PARE - KEDIRI',
            'kta_title_4_color' => '#990000',
            'kta_watermark_opacity' => 0.09,
            'kta_sign_city' => 'Pare',
            'kta_sign_role' => 'Pembina GPA SMK CB',
            'kta_sign_name' => 'RICKY HIDAYAT, S.Pd',
        ];

        if (! Schema::hasTable('site_settings')) {
            return new static($defaults);
        }

        return static::query()->firstOrCreate([], $defaults);
    }

    protected $casts = [
        'diklat_ruang_schedule' => 'date',
        'diklat_sar_schedule' => 'date',
        'email_notifications_enabled' => 'boolean',
        'whatsapp_notifications_enabled' => 'boolean',
        'bypass_materi_stage' => 'boolean',
        'mail_password' => 'encrypted',
        'whatsapp_api_token' => 'encrypted',
        'kta_watermark_opacity' => 'float',
    ];

    public function getKtaHeaderBg(): string
    {
        return $this->kta_header_bg ?: '#f97316';
    }

    public function getKtaTitle1(): string
    {
        return $this->kta_title_1 ?: 'KARTU TANDA ANGGOTA';
    }

    public function getKtaTitle2(): string
    {
        return $this->kta_title_2 ?: 'GENERASI PECINTA ALAM SMK CANDA BHIRAWA';
    }

    public function getKtaTitle3(): string
    {
        return $this->kta_title_3 ?: 'Jl. Mayjen Mas Isman Tulungrejo - Pare - Kediri website : https://smkcbpare.sch.id';
    }

    public function getKtaTitle4(): string
    {
        return $this->kta_title_4 ?: 'PARE - KEDIRI';
    }

    public function getKtaTitle4Color(): string
    {
        return $this->kta_title_4_color ?: '#990000';
    }

    public function getKtaLogoLeftUrl(): string
    {
        if ($this->kta_logo_left_path && file_exists(storage_path('app/public/'.$this->kta_logo_left_path))) {
            return asset('storage/'.$this->kta_logo_left_path);
        }
        return asset('assets/logo-smkcb.png');
    }

    public function getKtaLogoRightUrl(): string
    {
        if ($this->kta_logo_right_path && file_exists(storage_path('app/public/'.$this->kta_logo_right_path))) {
            return asset('storage/'.$this->kta_logo_right_path);
        }
        return asset('assets/logo-gpa.png');
    }

    public function getKtaWatermarkUrl(): string
    {
        if ($this->kta_watermark_path && file_exists(storage_path('app/public/'.$this->kta_watermark_path))) {
            return asset('storage/'.$this->kta_watermark_path);
        }
        return asset('assets/logo-gpa.png');
    }

    public function getKtaSignatureUrl(): string
    {
        if ($this->kta_signature_path && file_exists(storage_path('app/public/'.$this->kta_signature_path))) {
            return asset('storage/'.$this->kta_signature_path);
        }
        return asset('assets/ttd-pembina.png');
    }

    public function getKtaSignCity(): string
    {
        return $this->kta_sign_city ?: 'Pare';
    }

    public function getKtaSignRole(): string
    {
        return $this->kta_sign_role ?: 'Pembina GPA SMK CB';
    }

    public function getKtaSignName(): string
    {
        return $this->kta_sign_name ?: ($this->supervisor_name ?: 'RICKY HIDAYAT, S.Pd');
    }

    public function getKtaWatermarkOpacity(): float
    {
        return (float) ($this->kta_watermark_opacity ?: 0.09);
    }

    public function isCanvaMode(): bool
    {
        return $this->kta_layout_mode === 'canva_bg';
    }

    public function getKtaBackgroundUrl(): ?string
    {
        if ($this->kta_background_path && file_exists(storage_path('app/public/'.$this->kta_background_path))) {
            return asset('storage/'.$this->kta_background_path);
        }
        return null;
    }

    public function getMailPasswordForConfig(): ?string
    {
        return $this->mail_password ?: config('mail.mailers.smtp.password');
    }

    public function getWhatsappApiTokenForConfig(): ?string
    {
        return $this->whatsapp_api_token ?: env('WHATSAPP_API_TOKEN');
    }

    public function whatsappUrl(): ?string
    {
        if (blank($this->whatsapp_number)) {
            return null;
        }

        return 'https://wa.me/'.preg_replace('/\D+/', '', $this->whatsapp_number);
    }
}
