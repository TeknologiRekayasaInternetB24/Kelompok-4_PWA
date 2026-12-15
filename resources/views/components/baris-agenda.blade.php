{{-- @fitur Satu agenda di halaman admin, dengan tombol ubah dan hapus. Datanya dari KalenderService::kegiatan(). --}}
@props(['agenda'])
<li style="--lomba: {{ $agenda['warna'] }}" class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
    <span class="size-3 shrink-0 rounded-full bg-[color:var(--lomba)] ring-1 ring-ink/20" aria-hidden="true"></span>
    <span class="min-w-0 flex-1 text-sm">
        <span class="block font-semibold">{{ $agenda['nama'] }}</span>
        <span class="block text-xs text-muted">{{ $agenda['waktu'] ?? 'Menyusul' }}</span>
    </span>
    <span class="flex shrink-0">
        <x-button :href="route('admin.agenda.edit', $agenda['id'])" variant="ghost" size="sm" icon="pencil" aria-label="Ubah {{ $agenda['nama'] }}" />
        <form method="POST" action="{{ route('admin.agenda.destroy', $agenda['id']) }}" data-confirm="Hapus agenda {{ $agenda['nama'] }}?">
            @csrf @method('DELETE')
            <x-button variant="ghost" size="sm" icon="trash" aria-label="Hapus {{ $agenda['nama'] }}" />
        </form>
    </span>
</li>
