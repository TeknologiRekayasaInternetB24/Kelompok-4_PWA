<x-layouts.app :title="$lomba->nama">
    <x-page-header :title="$lomba->nama" :back="route('admin.lomba.index')">
        <x-slot:actions>
            @if ($lomba->status !== \App\Enums\LombaStatus::Draf)
                <x-button :href="route('lomba.show', $lomba)" variant="ghost" icon="link" target="_blank">Lihat publik</x-button>
            @endif
            <x-button :href="route('admin.lomba.edit', $lomba)" variant="secondary" icon="pencil">Ubah</x-button>
            <form method="POST" action="{{ route('admin.lomba.destroy', $lomba) }}" data-confirm="Hapus lomba ini?">
                @csrf @method('DELETE')
                <x-button variant="danger" icon="trash">Hapus</x-button>
            </form>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-6 flex flex-wrap items-center gap-3 text-sm">
        <x-bidang-badge :bidang="$lomba->bidang" size="md" />
        <x-status :value="$lomba->status" />
        <span class="text-muted">{{ $lomba->tahun }} · {{ $lomba->penyelenggara ?? '-' }} · {{ $lomba->pendaftaran_count }} pendaftar</span>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1fr_400px]">
        <x-card title="Tahapan lomba">
            @if ($lomba->tahapan->isEmpty())
                <x-empty-state icon="calendar" title="Belum ada tahapan" message="Tambahkan tahapan agar tampil di timeline dan kalender." />
            @else
                <ul class="divide-y divide-line">
                    @foreach ($lomba->tahapan as $t)
                        <li class="py-3 first:pt-0 last:pb-0" x-data="{ edit: false }">
                            <div x-show="!edit" class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs text-muted">#{{ $t->urutan }}</span>
                                        <p class="font-semibold">{{ $t->nama_tahap }}</p>
                                        @if ($t->is_tenggat)<x-badge tone="warning" icon="clock">Tenggat</x-badge>@endif
                                    </div>
                                    <p class="text-sm text-muted">{{ $t->mulai->translatedFormat('d M Y') }}@if ($t->selesai) – {{ $t->selesai->translatedFormat('d M Y') }}@endif</p>
                                    @if ($t->keterangan)<p class="text-sm">{{ $t->keterangan }}</p>@endif
                                </div>
                                <div class="flex gap-1">
                                    <button type="button" x-on:click="edit = true" class="grid size-9 place-items-center rounded-[10px] text-muted hover:bg-surface-raised hover:text-text" aria-label="Ubah tahapan"><x-icon name="pencil" class="size-4" /></button>
                                    <form method="POST" action="{{ route('admin.tahapan.destroy', $t) }}" data-confirm="Hapus tahapan {{ $t->nama_tahap }}?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="grid size-9 place-items-center rounded-[10px] text-muted hover:bg-danger/15 hover:text-danger" aria-label="Hapus tahapan"><x-icon name="trash" class="size-4" /></button>
                                    </form>
                                </div>
                            </div>
                            <form x-show="edit" x-cloak method="POST" action="{{ route('admin.tahapan.update', $t) }}" class="grid gap-3 sm:grid-cols-2">
                                @csrf @method('PUT')
                                <div class="sm:col-span-2"><label class="mb-1 block text-xs text-muted" for="nt-{{ $t->id }}">Nama tahap</label><input id="nt-{{ $t->id }}" name="nama_tahap" value="{{ $t->nama_tahap }}" required class="field"></div>
                                <div><label class="mb-1 block text-xs text-muted" for="m-{{ $t->id }}">Mulai</label><input id="m-{{ $t->id }}" type="date" name="mulai" value="{{ $t->mulai->toDateString() }}" required class="field"></div>
                                <div><label class="mb-1 block text-xs text-muted" for="s-{{ $t->id }}">Selesai</label><input id="s-{{ $t->id }}" type="date" name="selesai" value="{{ $t->selesai?->toDateString() }}" class="field"></div>
                                <div><label class="mb-1 block text-xs text-muted" for="u-{{ $t->id }}">Urutan</label><input id="u-{{ $t->id }}" type="number" name="urutan" value="{{ $t->urutan }}" class="field"></div>
                                <label class="flex items-center gap-2 pt-5 text-sm"><input type="checkbox" name="is_tenggat" value="1" @checked($t->is_tenggat) class="size-5 rounded border-line bg-base text-brand"> Tenggat</label>
                                <div class="sm:col-span-2"><label class="mb-1 block text-xs text-muted" for="k-{{ $t->id }}">Keterangan</label><input id="k-{{ $t->id }}" name="keterangan" value="{{ $t->keterangan }}" class="field"></div>
                                <div class="flex gap-2 sm:col-span-2"><x-button size="sm" icon="check">Simpan</x-button><x-button type="button" variant="ghost" size="sm" x-on:click="edit = false">Batal</x-button></div>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>

        <div class="space-y-6">
            <x-card title="Tambah tahapan">
                @if ($errors->tahapan->any())
                    <x-alert type="error" class="mb-4">{{ $errors->tahapan->first() }}</x-alert>
                @endif
                <form method="POST" action="{{ route('admin.lomba.tahapan.store', $lomba) }}" class="space-y-4">
                    @csrf
                    <x-input label="Nama tahap" name="nama_tahap" required bag="tahapan" placeholder="Batas unggah proposal" />
                    <div class="grid grid-cols-2 gap-3">
                        <x-input label="Mulai" name="mulai" type="date" required bag="tahapan" />
                        <x-input label="Selesai" name="selesai" type="date" bag="tahapan" />
                    </div>
                    <x-input label="Urutan (opsional)" name="urutan" type="number" min="0" bag="tahapan" />
                    <x-checkbox label="Tandai sebagai tenggat" name="is_tenggat" hint="Disorot di kalender dan dashboard." />
                    <x-input label="Keterangan" name="keterangan" bag="tahapan" />
                    <x-button icon="plus">Tambah Tahapan</x-button>
                </form>
            </x-card>
            <x-card title="Agenda dan pembinaan">
                <x-kegiatan-bidang :kegiatan="$kegiatan->filter(fn ($k) => $k['bidang'] === [] || in_array($lomba->bidang->slug, $k['bidang'], true))" :pembina="config('aksara.dosen_pembina.'.$lomba->bidang->slug, [])" />
            </x-card>
            <x-card title="Deskripsi">
                <p class="prose-aksara line-clamp-[12] text-sm">{{ $lomba->deskripsi }}</p>
            </x-card>
        </div>
    </div>
</x-layouts.app>
