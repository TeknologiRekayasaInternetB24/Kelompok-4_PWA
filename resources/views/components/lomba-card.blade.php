{{-- Kartu katalog: tenggat berikutnya ditaruh di atas karena itulah yang menentukan langkah mahasiswa. --}}
@props(['lomba'])
<article style="--lomba: {{ $lomba->bidang->warna }}"
    class="group relative flex flex-col overflow-hidden rounded-[16px] border border-line bg-surface transition duration-300 ease-[var(--ease-lembut)] hover:-translate-y-1 hover:border-[color:var(--lomba)]">
    <div class="h-1.5 bg-[color:var(--lomba)]" aria-hidden="true"></div>
    <div class="flex flex-1 flex-col gap-3 p-5">
        <div class="flex flex-wrap items-center gap-2">
            <x-bidang-badge :bidang="$lomba->bidang" />
            <x-status :value="$lomba->status" />
        </div>
        <h3 class="text-lg leading-snug font-bold">
            <a href="{{ route('lomba.show', $lomba) }}" class="after:absolute after:inset-0 after:rounded-[16px]">
                <span class="relative">{{ $lomba->nama }}</span>
            </a>
        </h3>
        <p class="line-clamp-2 text-sm text-muted">{{ $lomba->deskripsi }}</p>
        <dl class="mt-auto flex flex-wrap justify-between gap-2 pt-2 text-xs text-muted">
            <div class="min-w-0">
                <dt class="sr-only">Penyelenggara</dt>
                <dd class="truncate">{{ $lomba->penyelenggara ?? 'Kemendiktisaintek' }}</dd>
            </div>
            <div>
                <dt class="sr-only">Jenjang dan tahun</dt>
                <dd>{{ $lomba->jenjang ?? '-' }} · {{ $lomba->tahun }}</dd>
            </div>
        </dl>
    </div>
    <div class="flex items-center gap-2 border-t border-dashed border-line px-5 py-3 text-sm">
        <x-icon name="clock" class="size-4 shrink-0 text-lomba" />
        @if ($lomba->tenggatBerikutnya)
            <span class="truncate text-muted">{{ $lomba->tenggatBerikutnya->nama_tahap }}</span>
            <span class="ml-auto shrink-0 font-bold tabular-nums">{{ $lomba->tenggatBerikutnya->mulai->translatedFormat('d M Y') }}</span>
        @else
            <span class="text-muted">Belum ada tenggat mendatang</span>
        @endif
    </div>
</article>
