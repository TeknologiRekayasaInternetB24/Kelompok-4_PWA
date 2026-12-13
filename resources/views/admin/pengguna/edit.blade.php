<x-layouts.app title="Ubah Pengguna">
    <x-page-header :title="'Ubah '.$pengguna->nama" :back="route('admin.pengguna.index')" />

    <x-card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.pengguna.update', $pengguna) }}" class="space-y-5">
            @csrf
            @method('PUT')
            <x-input label="Nama" name="nama" :value="$pengguna->nama" required />
            <x-input label="Email" name="email" type="email" :value="$pengguna->email" required />
            <x-input label="NIM atau NIP" name="nim_nip" :value="$pengguna->nim_nip" />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-select label="Peran" name="peran" :options="$peranOptions" :value="$pengguna->peran()?->value ?? $pengguna->peran_diminta" required />
                <x-select label="Status akun" name="status_akun" :options="$statusOptions" :value="$pengguna->status_akun" required />
            </div>
            <p class="text-xs text-muted">Perubahan peran dan status tercatat di log aktivitas.</p>
            <div class="flex flex-wrap items-center gap-3">
                <x-button icon="check">Simpan</x-button>
                @if ($pengguna->ktm_path)
                    <x-button :href="route('admin.pengguna.ktm', $pengguna)" variant="secondary" icon="document" target="_blank" rel="noopener">Lihat KTM</x-button>
                @endif
            </div>
        </form>
    </x-card>

    {{-- @fitur Hapus akun (Super Admin): alasan wajib, penghalang ditampilkan, konfirmasi ketik email. --}}
    @if (auth()->user()->can('delete', $pengguna) && ! $pengguna->is(auth()->user()))
        <section class="mt-6 max-w-2xl rounded-[16px] border-2 border-danger/40 bg-surface p-5">
            <h2 class="text-lg font-bold text-danger">Hapus akun</h2>
            <p class="mt-1 text-sm text-muted">Untuk akun yang tidak dipakai lagi, misalnya mahasiswa sudah lulus atau dosen pindah tugas. Riwayat tim dan pendaftaran tetap tersimpan, KTM dan foto dihapus, dan akun bisa dipulihkan dari filter Terhapus.</p>

            @if ($penghalangHapus !== [])
                <x-alert type="warning" class="mt-4">
                    <p class="font-bold">Akun ini belum bisa dihapus:</p>
                    <ul class="mt-1 list-disc space-y-1 pl-5">
                        @foreach ($penghalangHapus as $alasan)<li>{{ $alasan }}</li>@endforeach
                    </ul>
                </x-alert>
            @else
                <x-button type="button" variant="danger" icon="trash" class="mt-4" x-data x-on:click="$dispatch('open-modal', 'hapus-akun')">Hapus akun ini</x-button>

                <x-modal name="hapus-akun" :title="'Hapus akun '.$pengguna->nama">
                    <form method="POST" action="{{ route('admin.pengguna.destroy', $pengguna) }}" class="space-y-4">
                        @csrf
                        @method('DELETE')
                        <x-select label="Alasan" name="alasan" :options="$alasanHapus" placeholder="Pilih alasan" required />
                        <x-textarea label="Catatan" name="catatan" rows="2" hint="Wajib jika memilih alasan lain. Tercatat di log aktivitas." />
                        <x-input label="Ketik email akun untuk konfirmasi" name="konfirmasi" :placeholder="$pengguna->email" required autocomplete="off" />
                        <div class="flex justify-end gap-2">
                            <x-button type="button" variant="ghost" x-on:click="open = false">Batal</x-button>
                            <x-button variant="danger" icon="trash">Hapus akun</x-button>
                        </div>
                    </form>
                </x-modal>
                @if ($errors->hasAny(['alasan', 'catatan', 'konfirmasi']))
                    <div x-data x-init="$nextTick(() => $dispatch('open-modal', 'hapus-akun'))"></div>
                @endif
            @endif
        </section>
    @endif
</x-layouts.app>
