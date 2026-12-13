<?php

namespace App\Http\Controllers;

use App\Models\CandidateRegistration;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CandidateRegistrationController extends Controller
{
    public function create()
    {
        return view('public.candidate-register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'no_hp' => ['required', 'string', 'max:30'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'in:Laki-Laki,Perempuan'],
            'agama' => ['required', 'string', 'max:30'],
            'alamat' => ['required', 'string', 'max:1000'],
            'motivasi' => ['required', 'string', 'max:3000'],
            'consent' => ['accepted'],
            'notification_consent' => ['accepted'],
        ], [
            'consent.accepted' => 'Persetujuan proses seleksi wajib dicentang.',
            'notification_consent.accepted' => 'Persetujuan notifikasi wajib dicentang.',
        ]);

        unset($data['consent'], $data['notification_consent']);
        $normalizedName = mb_strtolower(trim($data['nama']), 'UTF-8');
        $normalizedPhone = $this->normalizePhone($data['no_hp']);
        $duplicate = CandidateRegistration::query()
            ->whereRaw('LOWER(TRIM(nama)) = ?', [$normalizedName])
            ->exists()
            || CandidateRegistration::query()
                ->get(['no_hp'])
                ->contains(fn (CandidateRegistration $existing): bool => $this->normalizePhone($existing->no_hp) === $normalizedPhone);

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors(['nama' => 'Data ini sudah didaftarkan. Nama atau nomor WhatsApp sudah terdaftar.']);
        }

        $data['no_hp'] = trim($data['no_hp']);
        $data['notification_consent_at'] = now();
        $data['registration_code'] = $this->registrationCode();
        $settings = SiteSetting::current();
        $now = now();
        $data['status'] = $settings->bypass_materi_stage ? 'nia_eligible' : 'registered';
        $data['angkatan'] = 'Belum Ditentukan';
        if ($settings->bypass_materi_stage) {
            $data += [
                'materi_status' => 'passed',
                'diklat_ruang_status' => 'passed',
                'diklat_sar_status' => 'passed',
                'materi_date' => $now->toDateString(),
                'diklat_ruang_date' => $now->toDateString(),
                'diklat_sar_date' => $now->toDateString(),
                'nia_eligible_at' => $now,
            ];
        }
        $data['consent_at'] = now();
        $data['consent_ip'] = $request->ip();

        $candidate = DB::transaction(function () use ($data): CandidateRegistration {
            $candidate = CandidateRegistration::create($data);
            $user = User::create([
                'name' => $candidate->nama,
                'email' => strtolower($candidate->registration_code).'@calon.gpa.local',
                'password' => Hash::make($candidate->no_hp),
                'role' => 'calon',
                'must_change_password' => true,
            ]);
            $candidate->update(['user_id' => $user->id]);
            return $candidate->fresh();
        });

        app(NotificationService::class)->candidateRegistered($candidate);

        return redirect()->route('public.candidates.status', ['code' => $candidate->registration_code])
            ->with('initial_login_code', $candidate->registration_code)
            ->with('initial_login_password', $candidate->no_hp)
            ->with('status', 'Pendaftaran calon anggota berhasil dikirim.');
    }

    public function niaForm(Request $request)
    {
        if (! $request->filled('code') && ! $request->filled('no_hp')) {
            return view('public.candidate-nia-form', ['candidate' => null]);
        }

        $candidate = $this->verifiedCandidate($request);
        abort_unless($candidate && $candidate->status === 'nia_eligible' && ! $candidate->nia_issued_at, 404);
        return view('public.candidate-nia-form', compact('candidate'));
    }

    public function storeDirectNia(Request $request)
    {
        $data = $request->validate(CandidateRegistration::niaDataRules(false), [
            'foto.required' => 'Foto wajib diunggah.',
        ]);

        $conflicts = CandidateRegistration::niaIdentityConflicts($data['nama'], $data['no_hp']);
        if ($conflicts['nama'] || $conflicts['no_hp']) {
            $errors = [];
            if ($conflicts['nama']) $errors['nama'] = 'Nama lengkap sudah terdaftar pada data calon lain.';
            if ($conflicts['no_hp']) $errors['no_hp'] = 'Nomor WhatsApp sudah terdaftar pada data calon lain.';
            return back()->withErrors($errors)->withInput();
        }

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('candidates', 'public');
        }

        $now = now();
        $loginUsername = null;
        $initialPassword = $data['no_hp'];
        $clientIp = $request->ip();
        $candidate = DB::transaction(function () use ($data, $now, $clientIp, &$loginUsername): CandidateRegistration {
            $registrationCode = $this->registrationCode();
            $loginUsername = $registrationCode;
            $candidate = CandidateRegistration::create($data + [
                'registration_code' => $registrationCode,
                'angkatan' => 'Belum Ditentukan',
                'status' => 'nia_eligible',
                'materi_status' => 'passed',
                'diklat_ruang_status' => 'passed',
                'diklat_sar_status' => 'passed',
                'nia_eligible_at' => $now,
                'nia_data_completed_at' => $now,
                'consent_at' => $now,
                'consent_ip' => $clientIp,
            ]);
            $user = User::create([
                'name' => $candidate->nama,
                'email' => strtolower($registrationCode).'@calon.gpa.local',
                'password' => Hash::make($data['no_hp']),
                'role' => 'calon',
                'must_change_password' => true,
            ]);
            $candidate->update(['user_id' => $user->id]);
            return $candidate->fresh();
        });

        app(NotificationService::class)->directNiaSubmitted($candidate, $loginUsername, $initialPassword);

        return redirect()->route('public.candidates.nia-form')
            ->with('status', 'Form NIA GPA berhasil diterima. Akun portal calon anggota sudah dibuat. Data menunggu pemeriksaan Admin/Sie Dokumentasi dan persetujuan pengurus.')
            ->with('initial_login_code', $loginUsername)
            ->with('initial_login_password', $initialPassword);
    }

    public function updateNia(Request $request)
    {
        $candidate = $this->verifiedCandidate($request);
        abort_unless($candidate && $candidate->status === 'nia_eligible' && ! $candidate->nia_issued_at, 404);
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'], 'nama_lapangan' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'digits:5'], 'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date'], 'jenis_kelamin' => ['required', 'in:Laki-Laki,Perempuan'],
            'agama' => ['required', 'string', 'max:30'], 'alamat' => ['required', 'string', 'max:1000'],
            'no_hp' => ['required', 'string', 'max:30'], 'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
        ]);
        $conflicts = CandidateRegistration::niaIdentityConflicts($data['nama'], $data['no_hp'], $candidate->id);
        if ($conflicts['nama'] || $conflicts['no_hp']) {
            $errors = [];
            if ($conflicts['nama']) $errors['nama'] = 'Nama lengkap sudah terdaftar pada data calon lain.';
            if ($conflicts['no_hp']) $errors['no_hp'] = 'Nomor WhatsApp sudah terdaftar pada data calon lain.';
            return back()->withErrors($errors)->withInput();
        }
        if ($request->hasFile('foto')) $data['foto'] = $request->file('foto')->store('candidates', 'public');
        elseif (! $candidate->foto) return back()->withErrors(['foto' => 'Foto wajib diunggah.'])->withInput();
        $candidate->update($data + ['nia_data_completed_at' => now()]);
        return redirect()->route('public.candidates.nia-form', ['code' => $candidate->registration_code, 'no_hp' => $candidate->no_hp])->with('status', 'Data NIA berhasil disimpan.');
    }

    private function verifiedCandidate(Request $request): ?CandidateRegistration
    {
        if (! $request->filled('code') || ! $request->filled('no_hp')) return null;
        return CandidateRegistration::where('registration_code', strtoupper(trim($request->input('code'))))->where('no_hp', trim($request->input('no_hp')))->first();
    }

    public function status(Request $request)
    {
        $candidate = null;
        if ($request->filled('code') && $request->filled('no_hp')) {
            $candidate = CandidateRegistration::query()
                ->where('registration_code', strtoupper(trim($request->input('code'))))
                ->where('no_hp', trim($request->input('no_hp')))
                ->first();
        }

        return view('public.candidate-status', compact('candidate'));
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        return str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
    }

    private function registrationCode(): string
    {
        do {
            $code = 'GPA-CALON-'.strtoupper(Str::random(8));
        } while (CandidateRegistration::where('registration_code', $code)->exists());

        return $code;
    }
}
