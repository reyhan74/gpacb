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
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use ZipArchive;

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

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Anggota');
        $headers = ['NIA', 'Nama', 'Nama Lapangan', 'NIS', 'TTL', 'Alamat', 'No. HP', 'Jenis Kelamin', 'Agama', 'Tipe Anggota', 'Angkatan', 'Status Keanggotaan'];
        $sheet->fromArray($headers, null, 'A1');
        $sheet->getStyle('A1:L1')->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
        $sheet->getStyle('A1:L1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF047857');
        $sheet->freezePane('A2');
        $sheet->setAutoFilter('A1:L1');

        $row = 2;
        foreach ($query->cursor() as $member) {
            $sheet->fromArray([
                $member->nia, $member->nama, $member->nama_lapangan, null,
                $member->tempat_lahir && $member->tanggal_lahir
                    ? $member->tempat_lahir.', '.$member->tanggal_lahir->locale('id')->translatedFormat('d F Y')
                    : $member->ttl_raw,
                $member->alamat, null, $member->jenis_kelamin, $member->agama,
                $member->tipe_anggota, $member->angkatan, $member->status_keanggotaan,
            ], null, 'A'.$row);
            $sheet->setCellValueExplicit('D'.$row, (string) $member->nis, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('G'.$row, (string) $member->no_hp, DataType::TYPE_STRING);
            $row++;
        }
        foreach (['A' => 20, 'B' => 30, 'C' => 22, 'D' => 16, 'E' => 25, 'F' => 40, 'G' => 18, 'H' => 18, 'I' => 14, 'J' => 18, 'K' => 14, 'L' => 22] as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        return response()->streamDownload(function () use ($spreadsheet): void {
            (new Xlsx($spreadsheet))->save('php://output');
        }, 'export-data-anggota-gpa.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function exportPhotos(Request $request)
    {
        $search = trim((string) ($request->input('search') ?? $request->input('q', '')));
        $angkatan = (string) $request->input('angkatan', '');
        $query = Member::query()->whereNotNull('foto');

        if ($search !== '') {
            $like = '%'.mb_strtolower($search, 'UTF-8').'%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw("LOWER(COALESCE(nama, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(nia, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(nis, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(nama_lapangan, '')) LIKE ?", [$like]);
            });
        }
        if ($angkatan !== '') {
            $query->where('angkatan', $angkatan);
        }

        return response()->streamDownload(function () use ($query): void {
            $archivePath = tempnam(sys_get_temp_dir(), 'gpa-member-photos-');
            $zip = new ZipArchive();
            if ($zip->open($archivePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('Arsip foto tidak dapat dibuat.');
            }

            try {
                foreach ($query->cursor() as $member) {
                    $path = (string) $member->foto;
                    $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                    if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true) || ! Storage::disk('public')->exists($path)) {
                        continue;
                    }
                    $filename = preg_replace('/[^A-Za-z0-9._-]/', '-', (string) $member->nia).'.'.$extension;
                    $zip->addFromString($filename, Storage::disk('public')->get($path));
                }
            } finally {
                $zip->close();
            }

            try {
                readfile($archivePath);
            } finally {
                @unlink($archivePath);
            }
        }, 'foto-anggota-gpa.zip', [
            'Content-Type' => 'application/zip',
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
