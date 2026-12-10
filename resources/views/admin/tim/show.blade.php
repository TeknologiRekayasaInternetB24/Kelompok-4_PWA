<x-layouts.app :title="$tim->nama">
    <x-page-header :title="$tim->nama" :back="route('admin.tim.index')" />
    <div class="mb-6 flex flex-wrap items-center gap-3"><x-bidang-badge :bidang="$tim->bidang" size="md" /><x-status :value="$tim->status" /></div>

    <div class="grid gap-6 lg:grid-cols-[360px_1fr]">
        <div class="space-y-6">
            <x-card title="Dosen pembimbing">
                <form method="POST" action="{{ route('admin.tim.pembimbing', $tim) }}" class="space-y-3">
                    @csrf @method('PUT')
                    <x-select label="Pilih dosen" name="dosen_pembimbing_id" :options="$dosen->pluck('nama', 'id')" :value="$tim->dosen_pembimbing_id" placeholder="Belum ditetapkan" />
                    <x-button size="sm" icon="check">Simpan</x-button>
                </form>
            </x-card>
            <x-card title="Anggota">
                <ul class="space-y-3">
                    @foreach ($tim->anggota as $a)
                        <li class="flex items-center justify-between gap-2">
                            <span><span class="block font-semibold">{{ $a->user->nama }}</span><span class="block text-xs text-muted">{{ $a->user->nim_nip }}</span></span>
                            <span class="flex gap-1"><x-status :value="$a->peran_tim" />@if ($a->status_undangan !== \App\Enums\StatusUndangan::Diterima)<x-status :value="$a->status_undangan" />@endif</span>
                        </li>
                    @endforeach
                </ul>
            </x-card>
            <x-card title="Pendaftaran">
                @forelse ($tim->pendaftaran as $p)
                    <a href="{{ route('admin.pendaftaran.show', $p) }}" class="flex items-center justify-between gap-2 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                        <span class="truncate text-sm font-semibold">{{ $p->lomba->nama }}</span><x-status :value="$p->status" />
                    </a>
                @empty
                    <p class="text-sm text-muted">Belum ada pendaftaran.</p>
                @endforelse
            </x-card>
        </div>
        <div class="space-y-6">
            <x-card title="Draf berversi">@include('partials.draf-list', ['draf' => $tim->draf, 'linkReview' => false])</x-card>
            <x-card title="Riwayat bimbingan">
                @forelse ($tim->bimbingan as $b)
                    @include('mahasiswa.bimbingan._item', ['b' => $b])
                @empty
                    <p class="text-sm text-muted">Belum ada bimbingan.</p>
                @endforelse
            </x-card>
        </div>
    </div>
</x-layouts.app>
