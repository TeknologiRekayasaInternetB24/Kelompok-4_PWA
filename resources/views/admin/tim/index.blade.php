<x-layouts.app title="Tim & Pembimbing">
    <x-page-header title="Tim & Dosen Pembimbing" subtitle="Tetapkan dosen pembimbing untuk setiap tim." />

    <form method="GET" class="mb-6 grid gap-3 sm:grid-cols-[1fr_220px_auto]">
        <div><label for="q" class="sr-only">Cari tim</label><input id="q" type="search" name="q" value="{{ $filter['q'] ?? '' }}" placeholder="Cari nama tim" class="field"></div>
        <div>
            <label for="bidang" class="sr-only">Bidang</label>
            <select id="bidang" name="bidang" class="field">
                <option value="">Semua bidang</option>
                @foreach ($bidang as $b)<option value="{{ $b->slug }}" @selected(($filter['bidang'] ?? '') === $b->slug)>{{ $b->nama }}</option>@endforeach
            </select>
        </div>
        <x-button variant="secondary" icon="search">Filter</x-button>
    </form>

    @if ($tim->isEmpty())
        <x-empty-state icon="users" title="Belum ada tim" />
    @else
        <div class="space-y-3">
            @foreach ($tim as $t)
                <div class="flex flex-col gap-4 rounded-[16px] border border-line bg-surface p-4 lg:flex-row lg:items-center">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('admin.tim.show', $t) }}" class="font-semibold hover:text-brand">{{ $t->nama }}</a>
                            <x-bidang-badge :bidang="$t->bidang" />
                        </div>
                        <p class="text-xs text-muted">Ketua {{ $t->ketua->nama }} · {{ $t->anggota_diterima_count }} anggota</p>
                    </div>
                    <form method="POST" action="{{ route('admin.tim.pembimbing', $t) }}" class="flex flex-wrap items-center gap-2">
                        @csrf @method('PUT')
                        <label for="dosen-{{ $t->id }}" class="text-sm text-muted">Pembimbing</label>
                        <select id="dosen-{{ $t->id }}" name="dosen_pembimbing_id" class="field min-h-9 w-56 py-1.5 text-sm">
                            <option value="">Belum ditetapkan</option>
                            @foreach ($dosen as $d)<option value="{{ $d->id }}" @selected($t->dosen_pembimbing_id === $d->id)>{{ $d->nama }}</option>@endforeach
                        </select>
                        <x-button size="sm" variant="secondary" icon="check">Simpan</x-button>
                    </form>
                </div>
            @endforeach
        </div>
        {{ $tim->links() }}
    @endif
</x-layouts.app>
