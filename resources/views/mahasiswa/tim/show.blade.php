<x-layouts.app :title="$tim->nama">
    <x-page-header :title="$tim->nama" :back="route('mahasiswa.tim.index')">
        <x-slot:actions>
            @if ($isKetua)
                <x-button variant="secondary" icon="pencil" type="button" x-data x-on:click="$dispatch('open-modal', 'ubah-tim')">Ubah Nama</x-button>
                <x-button :href="route('mahasiswa.pendaftaran.create', ['tim' => $tim->id])" icon="clipboard">Daftarkan ke Lomba</x-button>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="mb-6 flex flex-wrap items-center gap-3 text-sm">
        <x-bidang-badge :bidang="$tim->bidang" size="md" />
        <x-status :value="$tim->status" />
        <span class="text-muted">Pembimbing: <strong class="text-text">{{ $tim->dosenPembimbing?->nama ?? 'Belum ditetapkan admin' }}</strong></span>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="Anggota ({{ $tim->anggota->where('status_undangan', \App\Enums\StatusUndangan::Diterima)->count() }}/{{ $maksAnggota }})">
            <ul class="divide-y divide-line">
                @foreach ($tim->anggota as $a)
                    <li class="flex flex-wrap items-center justify-between gap-2 py-3 first:pt-0 last:pb-0">
                        <div class="flex items-center gap-3">
                            <span class="grid size-9 place-items-center rounded-full bg-brand/15 text-sm font-bold text-brand">{{ mb_strtoupper(mb_substr($a->user->nama, 0, 1)) }}</span>
                            <div>
                                <p class="font-semibold">{{ $a->user->nama }}</p>
                                <p class="text-xs text-muted">{{ $a->user->nim_nip }} · {{ $a->user->email }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-status :value="$a->peran_tim" />
                            @if ($a->status_undangan !== \App\Enums\StatusUndangan::Diterima)
                                <x-status :value="$a->status_undangan" />
                            @endif
                            @if ($isKetua && $a->peran_tim !== \App\Enums\PeranTim::Ketua)
                                <form method="POST" action="{{ route('mahasiswa.tim.anggota.destroy', [$tim, $a]) }}" data-confirm="Keluarkan {{ $a->user->nama }} dari tim?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="grid size-9 place-items-center rounded-[10px] text-muted hover:bg-danger/15 hover:text-danger" aria-label="Keluarkan {{ $a->user->nama }}"><x-icon name="trash" class="size-4" /></button>
                                </form>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            @if ($isKetua)
                <form method="POST" action="{{ route('mahasiswa.tim.anggota.store', $tim) }}" class="mt-5 flex flex-col gap-3 border-t border-line pt-5 sm:flex-row sm:items-end">
                    @csrf
                    <x-input label="Undang anggota" name="identitas" placeholder="Email atau NIM mahasiswa" class="flex-1" required />
                    <x-button icon="mail">Undang</x-button>
                </form>
            @endif
        </x-card>

        <x-card title="Pendaftaran lomba">
            @forelse ($tim->pendaftaran as $p)
                <a href="{{ route('mahasiswa.pendaftaran.show', $p) }}" class="flex items-center justify-between gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                    <span class="min-w-0">
                        <span class="block truncate font-semibold">{{ $p->lomba->nama }}</span>
                        <span class="block text-xs text-muted">Dibuat {{ $p->created_at->translatedFormat('d M Y') }}</span>
                    </span>
                    <x-status :value="$p->status" />
                </a>
            @empty
                <x-empty-state icon="clipboard" title="Belum mendaftar lomba" :message="$lombaDibuka->isEmpty() ? 'Belum ada lomba '.$tim->bidang->nama.' yang dibuka.' : $lombaDibuka->count().' lomba '.$tim->bidang->nama.' sedang dibuka.'">
                    @if ($isKetua && $lombaDibuka->isNotEmpty())
                        <x-button :href="route('mahasiswa.pendaftaran.create', ['tim' => $tim->id])" size="sm">Daftar sekarang</x-button>
                    @endif
                </x-empty-state>
            @endforelse
        </x-card>

        <x-card title="Draf karya" class="lg:col-span-2">
            <x-slot:actions>
                <x-button size="sm" icon="upload" type="button" x-data x-on:click="$dispatch('open-modal', 'unggah-draf')">Unggah Draf</x-button>
            </x-slot:actions>
            @include('partials.draf-list', ['draf' => $tim->draf, 'linkReview' => false])
        </x-card>

        <x-card title="Riwayat bimbingan" class="lg:col-span-2">
            @forelse ($tim->bimbingan as $b)
                @include('mahasiswa.bimbingan._item', ['b' => $b])
            @empty
                <p class="text-sm text-muted">Belum ada jadwal bimbingan dari dosen pembimbing.</p>
            @endforelse
        </x-card>
    </div>

    @if ($isKetua)
        <x-modal name="ubah-tim" title="Ubah nama tim">
            <form method="POST" action="{{ route('mahasiswa.tim.update', $tim) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <x-input label="Nama tim" name="nama" :value="$tim->nama" required />
                <x-button icon="check">Simpan</x-button>
            </form>
        </x-modal>
    @endif

    <x-modal name="unggah-draf" title="Unggah draf baru">
        <form method="POST" action="{{ route('mahasiswa.draf.store', $tim) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <x-input label="Judul draf" name="judul" required bag="draf" placeholder="Contoh: Proposal bab 1-3" />
            @if ($tim->bimbingan->isNotEmpty())
                <x-select label="Terkait bimbingan (opsional)" name="bimbingan_id" bag="draf" placeholder="Tidak terkait"
                    :options="$tim->bimbingan->mapWithKeys(fn ($b) => [$b->id => $b->jadwal->translatedFormat('d M Y H:i')])" />
            @endif
            <x-file label="Berkas draf" name="berkas" accept=".pdf,.doc,.docx" required bag="draf" hint="PDF/DOC/DOCX, maks 10 MB. Versi naik otomatis, draf lama tidak ditimpa." />
            <x-button icon="upload">Unggah</x-button>
        </form>
    </x-modal>
    @if ($errors->draf->any())
        <div x-data x-init="$nextTick(() => $dispatch('open-modal', 'unggah-draf'))"></div>
    @endif
</x-layouts.app>
