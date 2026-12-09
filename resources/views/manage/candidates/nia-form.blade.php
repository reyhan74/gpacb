<x-layouts.manage title="Lengkapi Data NIA — GPA">
    <div class="card bg-body border-0 shadow-sm rounded-4 p-4 p-md-5">
        <h3 class="fw-bold mb-1">Lengkapi Data NIA</h3>
        <p class="text-body-secondary">Data wajib diisi lengkap sebelum NIA diterbitkan.</p>
        @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
        <form method="POST" action="{{ route('manage.candidates.nia-data', $candidate) }}" enctype="multipart/form-data">
            @csrf @method('PATCH')
            <div class="row g-3">
                @foreach([
                    'nama'=>'Nama Lengkap','nama_lapangan'=>'Nama Lapangan','nis'=>'NIS','tempat_lahir'=>'Tempat Lahir',
                    'no_hp'=>'Nomor HP'
                ] as $name=>$label)
                    <div class="col-md-6"><label class="form-label fw-bold">{{ $label }} *</label><input name="{{ $name }}" class="form-control" value="{{ old($name, $candidate->{$name}) }}" required></div>
                @endforeach
                <div class="col-md-6"><label class="form-label fw-bold">Tanggal Lahir *</label><input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $candidate->tanggal_lahir?->format('Y-m-d')) }}" required></div>
                <div class="col-md-6"><label class="form-label fw-bold">Jenis Kelamin *</label><select name="jenis_kelamin" class="form-select" required><option value="">Pilih</option><option @selected(old('jenis_kelamin', $candidate->jenis_kelamin)==='Laki-Laki')>Laki-Laki</option><option @selected(old('jenis_kelamin', $candidate->jenis_kelamin)==='Perempuan')>Perempuan</option></select></div>
                <div class="col-md-6"><label class="form-label fw-bold">Agama *</label><input name="agama" class="form-control" value="{{ old('agama', $candidate->agama) }}" required></div>
                <div class="col-12"><label class="form-label fw-bold">Alamat *</label><textarea name="alamat" class="form-control" required>{{ old('alamat', $candidate->alamat) }}</textarea></div>
                <div class="col-12"><label class="form-label fw-bold">Foto @if(! $candidate->foto)*@endif</label><input type="file" name="foto" class="form-control" accept="image/*" @required(! $candidate->foto)><div class="form-text">Foto wajib jika belum tersimpan. Foto lama dipertahankan jika tidak diganti.</div></div>
                <div class="col-12"><button class="btn btn-success fw-bold">Simpan Data untuk Persetujuan</button></div>
            </div>
        </form>
    </div>
</x-layouts.manage>
