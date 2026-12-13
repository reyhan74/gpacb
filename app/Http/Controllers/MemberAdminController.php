<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\SiteSetting;
use App\Services\KtaService;
use App\Services\MemberService;
use App\Services\ImageCompressionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MemberAdminController extends Controller
{
    public function index(Request $request)
    {
        // Terima `search` sebagai nama field utama dan `q` sebagai alias agar
        // pencarian tetap bekerja dari form lama maupun bookmark/filter eksternal.
        $search = trim((string) ($request->input('search') ?? $request->input('q', '')));
        $angkatan = (string) $request->input('angkatan', '');
        $perPage = in_array((int) $request->input('per_page', 15), [10, 15, 25, 50, 100], true) ? (int) $request->input('per_page', 15) : 15;

        $query = Member::query()->with('user');

        if ($search !== '') {
            $term = mb_strtolower($search, 'UTF-8');
            $like = "%{$term}%";

            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(COALESCE(nama, \'\')) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(nia, \'\')) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(nis, \'\')) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(nama_lapangan, \'\')) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(ttl_raw, \'\')) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(no_hp, \'\')) LIKE ?', [$like])
                    ->orWhereHas('user', function ($user) use ($like) {
                        $user->whereRaw('LOWER(COALESCE(name, \'\')) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(COALESCE(email, \'\')) LIKE ?', [$like]);
                    });
            });
        }

        if ($angkatan !== '') {
            $query->where('angkatan', $angkatan);
        }

        $members = $query->latest('id')->paginate($perPage)->withQueryString();
        $memberStats = [
            'active' => Member::query()->where('tipe_anggota', 'anggota')->where('status_keanggotaan', 'Aktif')->count(),
            'pengurus' => Member::query()->whereIn('tipe_anggota', ['pembina', 'pelatih'])->where('status_keanggotaan', 'Aktif')->count(),
            'alumni' => Member::query()->where('tipe_anggota', 'alumni')->count(),
        ];
        $listAngkatan = Member::whereNotNull('angkatan')
            ->where('angkatan', '!=', '')
            ->distinct()
            ->orderBy('angkatan')
            ->pluck('angkatan');

        return view('manage.members.index', compact('members', 'search', 'angkatan', 'perPage', 'listAngkatan', 'memberStats'));
    }

    public function create()
    {
        return view('manage.members.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nia' => ['required', 'string', 'max:50', 'unique:members,nia'],
            'nama' => ['required', 'string', 'max:255'],
            'nama_lapangan' => ['nullable', 'string', 'max:100'],
            'nis' => ['nullable', 'string', 'max:30'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['required', 'in:Laki-Laki,Perempuan'],
            'agama' => ['required', 'string', 'max:50'],
            'tipe_anggota' => ['required', 'in:anggota,pembina,pelatih,alumni'],
            'tanggal_purna' => ['nullable', 'date', 'required_if:tipe_anggota,pembina,pelatih'],
            'angkatan' => [
                'nullable',
                'string',
                'max:30',
                Rule::in(in_array($request->input('tipe_anggota'), ['pembina', 'pelatih', 'alumni'], true)
                    ? array_merge(config('gpa.active_cohorts', []), ['XXIII'])
                    : config('gpa.active_cohorts', [])),
            ],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'pembina_nama' => ['nullable', 'string', 'max:100'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $data['status_keanggotaan'] = $data['tipe_anggota'] === 'alumni' ? 'Alumni' : 'Aktif';
        if (in_array($data['tipe_anggota'], ['anggota', 'alumni'], true)) {
            $data['tanggal_purna'] = null;
        }

        if ($request->hasFile('foto')) {
            $data['foto'] = ImageCompressionService::store($request->file('foto'), 'members/photos');
        }

        MemberService::importMemberRow($data);

        return redirect()->route('manage.members.index')->with('success', 'Anggota berhasil ditambahkan dan akun login telah dibuat.');
    }

    public function edit(Member $member)
    {
        return view('manage.members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nama_lapangan' => ['nullable', 'string', 'max:100'],
            'nis' => ['nullable', 'string', 'max:30'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['required', 'in:Laki-Laki,Perempuan'],
            'agama' => ['required', 'string', 'max:50'],
            'tipe_anggota' => ['required', 'in:anggota,pembina,pelatih,alumni'],
            'tanggal_purna' => ['nullable', 'date', 'required_if:tipe_anggota,pembina,pelatih'],
            'angkatan' => [
                'nullable',
                'string',
                'max:30',
                Rule::in(in_array($request->input('tipe_anggota'), ['pembina', 'pelatih', 'alumni'], true)
                    ? array_merge(config('gpa.active_cohorts', []), ['XXIII'])
                    : config('gpa.active_cohorts', [])),
            ],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'password' => ['nullable', 'string', 'min:4'],
        ]);

        $data['status_keanggotaan'] = $data['tipe_anggota'] === 'alumni' ? 'Alumni' : 'Aktif';
        if (in_array($data['tipe_anggota'], ['anggota', 'alumni'], true)) {
            $data['tanggal_purna'] = null;
        }

        if ($request->hasFile('foto')) {
            if ($member->foto && Storage::disk('public')->exists($member->foto)) {
                Storage::disk('public')->delete($member->foto);
            }
            $data['foto'] = ImageCompressionService::store($request->file('foto'), 'members/photos');
        }

        $memberUpdate = collect($data)->except(['password'])->toArray();
        $member->update($memberUpdate);

        if ($member->user) {
            $userRole = match($data['tipe_anggota']) {
                'pembina' => 'pembina',
                'pelatih' => 'pelatih',
                default => 'anggota',
            };
            $userData = ['name' => $member->nama];
            if (! $member->user->isSuperadmin()) {
                $userData['role'] = $userRole;
            }
            if ($request->filled('password')) {
                $userData['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
                $userData['must_change_password'] = false;
            }
            $member->user->update($userData);
        }

        return redirect()->route('manage.members.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        if ($member->foto && Storage::disk('public')->exists($member->foto)) {
            Storage::disk('public')->delete($member->foto);
        }

        if ($member->user) {
            $member->user->delete();
        }

        $member->delete();

        return redirect()->route('manage.members.index')->with('success', 'Data anggota dan akun login berhasil dihapus.');
    }

    public function exportCsv(Request $request)
    {
        $search = trim((string) ($request->input('search') ?? $request->input('q', '')));
        $angkatan = (string) $request->input('angkatan', '');
        $query = Member::query()->with('user')->latest('id');

        if ($search !== '') {
            $term = mb_strtolower($search, 'UTF-8');
            $like = "%{$term}%";
            $query->where(function ($q) use ($like) {
                $q->whereRaw("LOWER(COALESCE(nama, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(nia, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(nis, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(nama_lapangan, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(ttl_raw, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(no_hp, '')) LIKE ?", [$like]);
            });
        }
        if ($angkatan !== '') {
            $query->where('angkatan', $angkatan);
        }

        $members = $query->get();
        $stream = fopen('php://temp', 'w+');
        fwrite($stream, "\\xEF\\xBB\\xBF");
        fputcsv($stream, ['nia', 'nama', 'nama_lapangan', 'nis', 'ttl', 'alamat', 'no_hp', 'jenis_kelamin', 'agama', 'tipe_anggota', 'angkatan', 'status_keanggotaan']);
        foreach ($members as $member) {
            fputcsv($stream, [
                $member->nia, $member->nama, $member->nama_lapangan, $member->nis,
                $member->ttl_raw ?: trim(($member->tempat_lahir ?? '').', '.($member->tanggal_lahir?->format('d-m-Y') ?? '')),
                $member->alamat, $member->no_hp, $member->jenis_kelamin, $member->agama,
                $member->tipe_anggota, $member->angkatan, $member->status_keanggotaan,
            ]);
        }
        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="export-data-nia-'.now()->format('Ymd-His').'.csv"',
        ]);
    }

    public function downloadImportTemplate()
    {
        $headers = ['nia', 'nama', 'nama_lapangan', 'nis', 'ttl', 'alamat', 'no_hp', 'jenis_kelamin', 'agama'];
        $example = ['GPA.XXVI.001', 'NAMA LENGKAP ANGGOTA', 'nama rimba', '12345', 'Kediri, 01 Januari 2010', 'Alamat lengkap', '081234567890', 'Laki-Laki', 'Islam'];

        $stream = fopen('php://temp', 'w+');
        fputcsv($stream, $headers);
        fputcsv($stream, $example);
        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template-import-anggota-gpa.csv"',
        ]);
    }

    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');
        $header = null;
        $count = 0;

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            if (! $header) {
                $header = array_map(fn($h) => strtolower(trim(preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $h))), $row);
                continue;
            }

            if (empty(array_filter($row))) continue;

            $data = array_combine($header, $row);
            if ($data && !empty($data['nia'])) {
                MemberService::importMemberRow($data);
                $count++;
            }
        }
        fclose($handle);

        return redirect()->route('manage.members.index')->with('success', "Berhasil mengimpor {$count} data anggota dari CSV!");
    }

    public function previewKta(Member $member)
    {
        $photoUrl = null;
        if ($member->foto && Storage::disk('public')->exists($member->foto)) {
            $photoUrl = '/storage/' . ltrim($member->foto, '/');
        }

        $siteSettings = SiteSetting::current();

        return view('manage.members.kta-preview', compact('member', 'photoUrl', 'siteSettings'));
    }

    public function downloadKta(Member $member)
    {
        $pdf = KtaService::generatePdf($member);
        return $pdf->download('KTA-' . str_replace('.', '-', $member->nia) . '.pdf');
    }
}
