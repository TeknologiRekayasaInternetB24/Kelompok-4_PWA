{{-- Daftar berkas pendaftaran. Param: $berkas, $dapatHapus (bool) --}}
@if ($berkas->isEmpty())
    <x-empty-state icon="document" title="Belum ada berkas" />
@else
    <ul class="divide-y divide-line">
        @foreach ($berkas as $b)
            <li class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="grid size-10 shrink-0 place-items-center rounded-[10px] bg-brand/15 text-brand"><x-icon name="document" /></span>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold">{{ $b->labelJenis() }}</p>
                        <p class="truncate text-xs text-muted">{{ $b->nama_asli }} · {{ number_format($b->ukuran / 1024, 0, ',', '.') }} KB · {{ $b->created_at->translatedFormat('d M Y') }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <x-button :href="route('berkas.download', $b)" variant="secondary" size="sm" icon="download">Unduh</x-button>
                    @if ($dapatHapus)
                        <form method="POST" action="{{ route('mahasiswa.berkas.destroy', $b) }}" data-confirm="Hapus berkas ini?">
                            @csrf
                            @method('DELETE')
                            <x-button variant="ghost" size="sm" icon="trash" aria-label="Hapus berkas">Hapus</x-button>
                        </form>
                    @endif
                </div>
            </li>
        @endforeach
    </ul>
@endif
