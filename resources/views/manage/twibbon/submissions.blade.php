<x-layouts.manage title="Moderasi Twibbon">
    <div class="container-fluid py-4">
        <h1 class="h3">Moderasi: {{ $campaign->title }}</h1>
        <form method="GET" class="mb-3"><x-per-page-select :per-page="$perPage" /></form>
        @foreach($submissions as $submission)<div class="card mb-2"><div class="card-body d-flex justify-content-between"><span>{{ $submission->display_name ?: 'Anonim' }} · {{ $submission->status }}</span><form method="POST" action="{{ route('manage.twibbon.moderate',[$campaign,$submission]) }}">@csrf @method('PATCH')<select name="status" onchange="this.form.submit()"><option value="pending" @selected($submission->status==='pending')>Pending</option><option value="approved" @selected($submission->status==='approved')>Approved</option><option value="rejected" @selected($submission->status==='rejected')>Rejected</option></select></form></div></div>@endforeach
        {{ $submissions->links() }}
    </div>
</x-layouts.manage>
