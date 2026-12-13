<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'user_id', 'registration_code', 'nama', 'nama_lapangan', 'nis', 'email', 'no_hp',
    'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'alamat',
    'angkatan', 'motivasi', 'kontak_darurat', 'foto', 'status',
    'materi_status', 'diklat_ruang_status', 'diklat_sar_status',
    'materi_date', 'diklat_ruang_date', 'diklat_sar_date', 'consent_at', 'consent_ip', 'notification_consent_at', 'nia_data_completed_at', 'nia_selected_by', 'nia_selected_at', 'nia_approved_by', 'nia_approved_at', 'approved_member_id', 'approved_by', 'approved_at', 'nia_issued_at',
])]
class CandidateRegistration extends Model
{
    use SoftDeletes;
    public static function niaDataRules(bool $requirePhoto = true): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'nama_lapangan' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'digits:5'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'in:Laki-Laki,Perempuan'],
            'agama' => ['required', 'string', 'max:50'],
            'alamat' => ['required', 'string', 'max:1000'],
            'no_hp' => ['required', 'string', 'max:30'],
            'foto' => [$requirePhoto ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
        ];
    }

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'materi_date' => 'date',
            'diklat_ruang_date' => 'date',
            'diklat_sar_date' => 'date',
            'consent_at' => 'datetime',
            'notification_consent_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
            'nia_eligible_at' => 'datetime',
            'nia_issued_at' => 'datetime',
            'nia_data_completed_at' => 'datetime',
            'nia_selected_at' => 'datetime',
            'nia_approved_at' => 'datetime',
            'nia_selected_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function weeklyLogs(): HasMany
    {
        return $this->hasMany(CandidateWeeklyLog::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function approvedMember(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'approved_member_id');
    }

    public function niaSelector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nia_selected_by');
    }

    public static function niaIdentityConflicts(string $name, string $phone, ?int $ignoreCandidateId = null): array
    {
        $normalizedName = mb_strtolower(trim($name), 'UTF-8');
        $normalizedPhone = self::normalizePhone($phone);
        $matches = static::query()
            ->when($ignoreCandidateId, fn ($query) => $query->whereKeyNot($ignoreCandidateId))
            ->get(['id', 'nama', 'no_hp']);

        return [
            'nama' => $matches->contains(fn (self $candidate): bool => mb_strtolower(trim((string) $candidate->nama), 'UTF-8') === $normalizedName),
            'no_hp' => $matches->contains(fn (self $candidate): bool => self::normalizePhone((string) $candidate->no_hp) === $normalizedPhone),
        ];
    }

    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        return str_starts_with($digits, '62') ? $digits : '62'.$digits;
    }

    public function hasValidSchoolNis(): bool
    {
        return (bool) preg_match('/\A\d{5}\z/', trim((string) $this->nis));
    }

    public function niaDataGaps(): array
    {
        $fields = [
            'nama' => 'Nama lengkap',
            'nama_lapangan' => 'Nama lapangan',
            'tempat_lahir' => 'Tempat lahir',
            'tanggal_lahir' => 'Tanggal lahir',
            'jenis_kelamin' => 'Jenis kelamin',
            'agama' => 'Agama',
            'alamat' => 'Alamat',
            'no_hp' => 'Nomor WhatsApp',
            'foto' => 'Foto',
        ];
        $gaps = [];
        if (! $this->hasValidSchoolNis()) {
            $gaps[] = 'NIS sekolah harus tepat 5 digit angka';
        }
        foreach ($fields as $field => $label) {
            if (blank($this->{$field})) {
                $gaps[] = $label;
            }
        }

        return $gaps;
    }

    public function hasCompleteNiaData(): bool
    {
        return $this->niaDataGaps() === [];
    }
}
