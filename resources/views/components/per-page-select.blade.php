@props(['perPage' => 15])
<label class="d-inline-flex align-items-center gap-2 small text-body-secondary fw-semibold text-nowrap">
    <span>Baris</span>
    <select name="per_page" class="form-select form-select-sm bg-body" onchange="this.form.submit()" style="width: 82px;">
        @foreach([10, 15, 25, 50, 100] as $option)
            <option value="{{ $option }}" @selected((int) $perPage === $option)>{{ $option }}</option>
        @endforeach
    </select>
</label>
