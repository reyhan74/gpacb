<x-layouts.manage title="Twibbon GPA">
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
            <h1 class="h3 mb-0">Twibbon GPA</h1>
            <a class="btn btn-success" href="{{ url('/manage/twibbon/create') }}">Buat campaign</a>
        </div>
        @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
        <form method="GET" class="mb-3"><x-per-page-select :per-page="$perPage" /></form>
        <div class="table-responsive"><table class="table align-middle"><tr><th>Judul</th><th>Status</th><th>Aksi</th></tr>@foreach($campaigns as $campaign)<tr><td>{{ $campaign->title }}</td><td>{{ $campaign->is_active ? 'Aktif':'Nonaktif' }}</td><td><a href="{{ url('/manage/twibbon/'.$campaign->id.'/edit') }}">Edit</a> <form class="d-inline" method="POST" action="{{ url('/manage/twibbon/'.$campaign->id.'/toggle') }}">@csrf @method('PATCH')<button class="btn btn-link">Toggle</button></form></td></tr>@endforeach</table></div>
        {{ $campaigns->links() }}
    </div>
</x-layouts.manage>
