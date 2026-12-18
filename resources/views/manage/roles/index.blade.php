<x-layouts.manage title="Role & Hak Akses — GPA">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h2 class="fw-bold mb-1">Role & Hak Akses</h2><p class="text-body-secondary mb-0">Kelola role dinamis tanpa mengubah identitas NIA user.</p></div>
    </div>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="row g-4">
        <div class="col-lg-5"><div class="card bg-body border-0 shadow-sm"><div class="card-body">
            <h5 class="fw-bold">Tambah Role</h5>
            <form method="POST" action="{{ route('manage.roles.store') }}">@csrf
                <input class="form-control mb-2" name="name" placeholder="Nama role" required>
                <textarea class="form-control mb-2" name="description" placeholder="Deskripsi"></textarea>
                <label class="form-label fw-semibold">Permission</label>
                <div class="row g-1 mb-3">@foreach($permissions as $permission)<div class="col-md-6"><label class="small"><input type="checkbox" name="permission_ids[]" value="{{ $permission->id }}"> {{ $permission->name }}</label></div>@endforeach</div>
                <button class="btn btn-success">Simpan Role</button>
            </form>
        </div></div></div>
        <div class="col-lg-7"><div class="card bg-body border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Role</th><th>Status</th><th>User</th><th class="text-end">Aksi</th></tr></thead><tbody>
        @foreach($roles as $role)<tr><td><strong>{{ $role->name }}</strong><div class="small text-body-secondary">{{ $role->slug }}</div><div class="small">{{ $role->permissions->count() }} permission</div></td><td><span class="badge {{ $role->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $role->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td>{{ $role->users_count }}</td><td class="text-end"><div class="d-flex justify-content-end gap-1">@if(!$role->is_system)<form method="POST" action="{{ route('manage.roles.toggle', $role) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-warning">{{ $role->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form><form method="POST" action="{{ route('manage.roles.destroy', $role) }}" onsubmit="return confirm('Hapus role ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>@else<span class="badge text-bg-light">Sistem</span>@endif</div></td></tr>@endforeach
        </tbody></table></div></div></div>
    </div>
</x-layouts.manage>
