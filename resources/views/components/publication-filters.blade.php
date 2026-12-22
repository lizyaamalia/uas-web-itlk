@props(['filters', 'years', 'types', 'programs', 'idPrefix' => 'desktop'])

<div class="flex flex-col gap-gutter-lg">
    <div class="flex flex-col gap-gutter-xs">
        <label for="filter-year-{{ $idPrefix }}" class="font-label text-label-md md:text-label-lg text-on-surface">Tahun Terbit</label>
        <select id="filter-year-{{ $idPrefix }}" name="year" class="w-full rounded-md border border-outline-variant bg-surface text-on-surface font-body text-body-md px-3 py-2 focus:border-primary focus:ring-primary">
            <option value="">Semua Tahun</option>
            @foreach ($years as $year)
                <option value="{{ $year }}" @selected((string) ($filters['year'] ?? '') === (string) $year)>{{ $year }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col gap-gutter-xs pt-gutter-md border-t border-outline-variant">
        <label for="filter-type-{{ $idPrefix }}" class="font-label text-label-md md:text-label-lg text-on-surface">Jenis Publikasi</label>
        <select id="filter-type-{{ $idPrefix }}" name="type" class="w-full rounded-md border border-outline-variant bg-surface text-on-surface font-body text-body-md px-3 py-2 focus:border-primary focus:ring-primary">
            <option value="">Semua Jenis</option>
            @foreach ($types as $value => $label)
                <option value="{{ $value }}" @selected(($filters['type'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col gap-gutter-xs pt-gutter-md border-t border-outline-variant">
        <label for="filter-prodi-{{ $idPrefix }}" class="font-label text-label-md md:text-label-lg text-on-surface">Program Studi</label>
        <select id="filter-prodi-{{ $idPrefix }}" name="prodi" class="w-full rounded-md border border-outline-variant bg-surface text-on-surface font-body text-body-md px-3 py-2 focus:border-primary focus:ring-primary">
            <option value="">Semua Program Studi</option>
            @foreach ($programs as $program)
                <option value="{{ $program->slug }}" @selected(($filters['prodi'] ?? '') === $program->slug)>{{ $program->name }}</option>
            @endforeach
        </select>
    </div>
</div>
