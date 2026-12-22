@props(['publication', 'primaryProgram'])

<dl class="flex flex-col gap-gutter-sm">
    <div class="flex flex-col">
        <dt class="font-label text-label-sm text-on-surface-variant">Venue Penerbit</dt>
        <dd class="font-body text-body-md text-on-surface">{{ $publication->venue }}</dd>
    </div>
    <div class="flex flex-col">
        <dt class="font-label text-label-sm text-on-surface-variant">Tahun Terbit</dt>
        <dd class="font-body text-body-md text-on-surface tabular-nums">{{ $publication->year }}</dd>
    </div>
    <div class="flex flex-col">
        <dt class="font-label text-label-sm text-on-surface-variant">Program Studi</dt>
        <dd class="font-body text-body-md text-on-surface">{{ $primaryProgram?->name ?? '—' }}</dd>
    </div>
    <div class="flex flex-col">
        <dt class="font-label text-label-sm text-on-surface-variant">DOI / Identitas</dt>
        <dd class="font-mono text-mono-sm text-primary break-all">{{ $publication->doi }}</dd>
    </div>
</dl>
