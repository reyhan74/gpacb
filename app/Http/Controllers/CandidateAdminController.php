<?php

namespace App\Http\Controllers;

use App\Models\CandidateRegistration;
use App\Services\MemberService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CandidateAdminController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $stage = (string) $request->input('stage', '');
        $perPage = in_array((int) $request->input('per_page', 15), [10, 15, 25, 50, 100], true) ? (int) $request->input('per_page', 15) : 15;
        $query = CandidateRegistration::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('registration_code', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }
        if ($stage !== '') {
            $query->where('status', $stage);
        }

        $candidates = $query->latest()->paginate($perPage)->withQueryString();
        return view('manage.candidates.index', compact('candidates', 'search', 'stage', 'perPage'));
    }

    public function show(CandidateRegistration $candidate)
    {
        return view('manage.candidates.show', compact('candidate'));
    }

    public function stage(Request $request, CandidateRegistration $candidate)
    {
        $data = $request->validate([
            'stage' => ['required', 'in:materi,diklat_ruang,diklat_sar'],
            'result' => ['required', 'in:attended,passed,failed'],
            'date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $stage = $data['stage'];
        $settings = \App\Models\SiteSetting::current();
        $scheduledDate = $stage === 'diklat_ruang' ? $settings->diklat_ruang_schedule : ($stage === 'diklat_sar' ? $settings->diklat_sar_schedule : null);
        if (in_array($stage, ['diklat_ruang', 'diklat_sar'], true) && ! $scheduledDate) {
            return back()->withErrors(['stage' => 'Jadwal '.$stage.' belum ditentukan Superadmin.']);
        }
        if ($scheduledDate && $data['date'] && $data['date'] !== $scheduledDate->toDateString()) {
            return back()->withErrors(['date' => 'Tanggal harus mengikuti jadwal yang ditentukan Superadmin.']);
        }
        $column = $stage.'_status';
        $dateColumn = $stage.'_date';
        if ($scheduledDate) {
            $data['date'] = $scheduledDate->toDateString();
        }
        if ($stage === 'diklat_ruang' && ! $settings->bypass_materi_stage && ! in_array($candidate->materi_status, ['attended', 'passed'], true)) {
            return back()->withErrors(['stage' => 'Pematerian harus diikuti sebelum Diklat Ruang.']);
        }
        if ($stage === 'diklat_sar' && ! in_array($candidate->diklat_ruang_status, ['attended', 'passed'], true)) {
            return back()->withErrors(['stage' => 'Diklat Ruang harus diikuti sebelum Diklat SAR.']);
        }

        $candidate->{$column} = $data['result'];
        $candidate->{$dateColumn} = $data['date'] ?: now()->toDateString();
        if ($stage === 'diklat_sar' && in_array($data['result'], ['attended', 'passed'], true)) {
            $candidate->status = 'nia_eligible';
            $candidate->nia_eligible_at = now();
        } elseif ($data['result'] === 'passed') {
            $candidate->status = $stage;
        } else {
            $candidate->status = $stage;
        }
        $candidate->review_notes = $data['notes'] ?? $candidate->review_notes;
        $candidate->reviewed_by = auth()->id();
        $candidate->reviewed_at = now();
        $candidate->save();

        return back()->with('success', 'Tahapan calon berhasil diperbarui.');
    }

    public function sendDataNotification(Request $request, CandidateRegistration $candidate)
    {
        abort_unless(auth()->user()?->isSuperadmin() || auth()->user()?->role === 'admin', 403);
        $data = $request->validate(['custom_note' => ['nullable', 'string', 'max:1000']]);
        $customNote = trim((string) ($data['custom_note'] ?? ''));
        if ($candidate->hasCompleteNiaData() && $customNote === '') {
            return back()->withErrors(['candidate' => 'Data calon sudah lengkap; isi catatan bila ingin mengirim koreksi lain.']);
        }

        try {
            app(NotificationService::class)->candidateDataCorrectionRequired($candidate, $customNote);
        } catch (\Throwable $exception) {
            report($exception);
            return back()->withErrors(['candidate' => 'WhatsApp gagal dikirim: '.$exception->getMessage()]);
        }

        return redirect()->route('manage.candidates.show', $candidate)->with('success', 'Notifikasi kelengkapan data berhasil dikirim melalui WhatsApp.');
    }

    public function reject(Request $request, CandidateRegistration $candidate)
    {
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:2000']]);
        $candidate->update(['status' => 'rejected', 'rejection_reason' => $data['rejection_reason'], 'reviewed_by' => auth()->id(), 'reviewed_at' => now()]);
        return redirect()->route('manage.candidates.show', $candidate)->with('success', 'Calon ditandai ditolak.');
    }

    public function niaSelection(Request $request, CandidateRegistration $candidate)
    {
        abort_unless(in_array($candidate->status, ['nia_eligible'], true) && ! $candidate->approved_member_id, 422, 'Calon belum eligible untuk seleksi NIA.');
        $selected = $request->boolean('selected');
        $candidate->update($selected ? ['nia_selected_by' => auth()->id(), 'nia_selected_at' => now()] : ['nia_selected_by' => null, 'nia_selected_at' => null]);
        return back()->with('success', $selected ? 'Calon dipilih untuk penerbitan NIA.' : 'Calon dikeluarkan dari penerbitan NIA.');
    }

    public function bulkNiaSelection(Request $request)
    {
        $data = $request->validate(['candidate_ids' => ['required', 'array', 'min:1'], 'candidate_ids.*' => ['integer', 'exists:candidate_registrations,id']]);
        $candidates = CandidateRegistration::query()->whereIn('id', $data['candidate_ids'])->where('status', 'nia_eligible')->whereNull('approved_member_id')->get();
        $incomplete = $candidates->filter(fn (CandidateRegistration $candidate) => ! $candidate->hasCompleteNiaData());
        $count = $candidates->each->update(['nia_selected_by' => auth()->id(), 'nia_selected_at' => now()])->count();
        if ($incomplete->isNotEmpty()) {
            return back()->withErrors(['candidate_ids' => 'Tidak dapat menerbitkan NIA. Ada '.$incomplete->count().' calon yang data NIA-nya belum lengkap.'])->with('nia_incomplete_alert', true);
        }
        return back()->with('success', $count.' calon dipilih untuk penerbitan NIA.');
    }


    public function bulkIssueNia(Request $request)
    {
        $data = $request->validate(['candidate_ids' => ['required', 'array', 'min:1'], 'candidate_ids.*' => ['integer', 'exists:candidate_registrations,id']]);
        $candidates = CandidateRegistration::query()->whereIn('id', $data['candidate_ids'])->where('status', 'nia_eligible')->whereNull('approved_member_id')->get();
        $incomplete = $candidates->filter(fn (CandidateRegistration $candidate) => ! $candidate->hasCompleteNiaData());
        if ($incomplete->isNotEmpty()) {
            return back()->withErrors(['candidate_ids' => 'NIA tidak dapat diterbitkan. Ada '.$incomplete->count().' calon yang datanya belum lengkap.'])->with('nia_incomplete_alert', true);
        }
        foreach ($candidates->sortBy(fn (CandidateRegistration $candidate) => mb_strtoupper($candidate->nama))->values() as $candidate) {
            $candidate->update(['nia_selected_by' => auth()->id(), 'nia_selected_at' => now()]);
            $this->approveNia($candidate->fresh());
        }
        return back()->with('success', $candidates->count().' NIA diterbitkan sesuai urutan nama A-Z.');
    }

    public function niaForm(CandidateRegistration $candidate)
    {
        abort_unless($candidate->status === 'nia_eligible' && ! $candidate->approved_member_id, 422);
        return view('manage.candidates.nia-form', compact('candidate'));
    }

    public function selectNia(Request $request, CandidateRegistration $candidate)
    {
        $selected = $request->boolean('selected');
        abort_unless($candidate->status === 'nia_eligible' && ! $candidate->approved_member_id, 422);
        $candidate->update($selected
            ? ['nia_selected_by' => auth()->id(), 'nia_selected_at' => now()]
            : ['nia_selected_by' => null, 'nia_selected_at' => null]);
        return back()->with('success', $selected ? 'Calon dipilih untuk proses NIA.' : 'Calon dikeluarkan dari proses NIA.');
    }

    public function bulkSelectNia(Request $request)
    {
        $data = $request->validate(['candidate_ids' => ['array'], 'candidate_ids.*' => ['integer', 'exists:candidate_registrations,id']]);
        CandidateRegistration::whereIn('id', $data['candidate_ids'] ?? [])
            ->where('status', 'nia_eligible')->whereNull('approved_member_id')
            ->update(['nia_selected_by' => auth()->id(), 'nia_selected_at' => now()]);
        return back()->with('success', 'Calon eligible terpilih untuk proses NIA.');
    }

    public function updateNiaData(Request $request, CandidateRegistration $candidate)
    {
        abort_unless($candidate->status === 'nia_eligible' && $candidate->nia_selected_at && ! $candidate->approved_member_id, 422, 'Calon belum dipilih untuk penerbitan NIA.');
        $data = $request->validate(CandidateRegistration::niaDataRules(! $candidate->foto));
        if ($request->hasFile('foto')) $data['foto'] = $request->file('foto')->store('candidates', 'public');
        $data['nia_data_completed_at'] = now();
        $candidate->update($data);
        return redirect()->route('manage.candidates.show', $candidate)->with('success', 'Data NIA tersimpan. Menunggu persetujuan penerbitan NIA.');
    }

    public function issueNia(CandidateRegistration $candidate)
    {
        abort(403, 'NIA hanya diterbitkan setelah persetujuan manajemen.');
    }

    private function canApproveNia(): bool
    {
        $user = request()->user();
        return (bool) ($user && ($user->isSuperadmin() || $user->role === 'admin' || ($user->role === 'anggota' && $user->is_documentation_admin)));
    }

    public function approveNia(CandidateRegistration $candidate)
    {
        abort_unless($this->canApproveNia(), 403);
        abort_if($candidate->status !== 'nia_eligible' || ! $candidate->nia_selected_at || $candidate->approved_member_id, 422, 'Calon belum dipilih atau NIA sudah diterbitkan.');
        abort_if(! $candidate->hasCompleteNiaData(), 422, 'Data NIA belum lengkap. Lengkapi seluruh field terlebih dahulu.');
        $initialPassword = $candidate->nis;
        $member = DB::transaction(function () use ($candidate) {
            $candidate->angkatan = $candidate->angkatan ?: $candidate->created_at?->format('Y') ?: now()->format('Y');
            $candidate->save();
            $candidate->refresh();
            $angkatan = $this->angkatanCode($candidate->angkatan ?: $candidate->created_at?->format('Y') ?: now()->format('Y'));
            $nomor = $this->nextNiaNumber();
            $nia = 'GPA.'.$angkatan.'.'.$nomor;
            $candidate->angkatan = $angkatan;
            $candidate->save();
            $member = MemberService::importMemberRow(['nia' => $nia, 'nama' => $candidate->nama, 'nama_lapangan' => $candidate->nama_lapangan, 'nis' => $candidate->nis, 'ttl' => $candidate->tempat_lahir.', '.$candidate->tanggal_lahir->format('d-m-Y'), 'alamat' => $candidate->alamat, 'no_hp' => $candidate->no_hp, 'jenis_kelamin' => $candidate->jenis_kelamin, 'agama' => $candidate->agama, 'angkatan' => $angkatan, 'foto' => $candidate->foto]);
            abort_unless($member->exists && $member->user_id && $member->user()->exists(), 500, 'Data anggota atau akun anggota gagal dibuat. Penerbitan NIA dibatalkan.');
            $candidate->user()?->update(['is_active' => false]);
            $candidate->update(['approved_member_id' => $member->id, 'nia_approved_by' => auth()->id(), 'nia_approved_at' => now(), 'approved_by' => auth()->id(), 'approved_at' => now(), 'nia_issued_at' => now(), 'status' => 'member']);
            return $member;
        });
        $member->refresh()->load('user');
        app(NotificationService::class)->memberNiaIssued($member, $initialPassword);
        return back()->with('success', 'Persetujuan manajemen berhasil. Anggota dan akun login dibuat; notifikasi dikirim jika layanan aktif.');
    }

    private function nextNiaNumber(): int
    {
        $max = 0;
        foreach (\App\Models\Member::query()->pluck('nia') as $nia) {
            if (preg_match('/\.(\d+)$/', (string) $nia, $match)) {
                $max = max($max, (int) $match[1]);
            }
        }
        return $max + 1;
    }

    private function angkatanCode(string|int $value): string
    {
        $value = trim((string) $value);
        if (preg_match('/^[IVXLCDM]+$/i', $value)) return strtoupper($value);
        $number = (int) preg_replace('/\D+/', '', $value);
        if ($number >= 1000) $number = (int) substr((string) $number, -2);
        if ($number < 1) $number = (int) now()->format('y');
        $map = [1000 => 'M', 900 => 'CM', 500 => 'D', 400 => 'CD', 100 => 'C', 90 => 'XC', 50 => 'L', 40 => 'XL', 10 => 'X', 9 => 'IX', 5 => 'V', 4 => 'IV', 1 => 'I'];
        $roman = '';
        foreach ($map as $unit => $symbol) { while ($number >= $unit) { $roman .= $symbol; $number -= $unit; } }
        return $roman;
    }

    public function destroy(CandidateRegistration $candidate)
    {
        abort_unless(auth()->user()?->isSuperadmin(), 403);
        abort_if($candidate->approved_member_id || $candidate->status === 'member', 422, 'Batalkan penerbitan NIA terlebih dahulu sebelum menghapus data.');

        DB::transaction(function () use ($candidate): void {
            $candidate->weeklyLogs()->delete();
            if ($candidate->foto) {
                Storage::disk('public')->delete($candidate->foto);
            }
            $candidate->user()?->delete();
            $candidate->delete();
        });

        return redirect()->route('manage.candidates.index')->with('success', 'Data calon anggota dihapus.');
    }

    public function cancelNia(CandidateRegistration $candidate)
    {
        abort_unless($candidate->status === 'member' && $candidate->approved_member_id, 422, 'NIA kandidat ini belum diterbitkan.');

        DB::transaction(function () use ($candidate): void {
            $member = $candidate->approvedMember()->with('user')->first();
            if ($member) {
                $memberUser = $member->user;
                $member->delete();
                $memberUser?->delete();
            }
            $candidate->update([
                'status' => 'nia_eligible',
                'approved_member_id' => null,
                'approved_by' => null,
                'approved_at' => null,
                'nia_approved_by' => null,
                'nia_approved_at' => null,
                'nia_issued_at' => null,
                'nia_selected_at' => null,
                'nia_selected_by' => null,
            ]);
        });

        return back()->with('success', 'Penerbitan NIA dibatalkan. Data anggota dipertahankan, statusnya Dibatalkan, dan akun dinonaktifkan.');
    }
}
