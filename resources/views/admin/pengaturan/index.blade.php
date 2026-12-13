{{-- @fitur Pengaturan sistem (Super Admin): satu form untuk semua grup, dan dua tindakan keamanan terpisah. --}}
<x-layouts.app title="Pengaturan Sistem">
    <x-page-header title="Pengaturan Sistem" subtitle="Atur akun, keamanan, privasi, serta aturan tim dan berkas. Perubahan langsung berlaku dan tercatat di log aktivitas." />

    <div class="grid gap-6 lg:grid-cols-[220px_1fr] lg:items-start">
        {{-- Navigasi grup: di desktop menempel di kiri, di HP bergeser mendatar. --}}
        <nav aria-label="Grup pengaturan" class="-mx-4 overflow-x-auto px-4 lg:sticky lg:top-6 lg:mx-0 lg:px-0">
            <ul class="flex gap-2 lg:flex-col">
                @foreach ($grup as $kunciGrup => $g)
                    <li class="shrink-0">
                        <a href="#grup-{{ $kunciGrup }}" class="flex min-h-11 items-center gap-3 rounded-full px-4 text-sm font-semibold text-muted transition hover:bg-surface-raised hover:text-text">
                            <x-icon :name="$g['ikon']" class="size-5" /> {{ $g['judul'] }}
                        </a>
                    </li>
                @endforeach
                <li class="shrink-0">
                    <a href="#tindakan" class="flex min-h-11 items-center gap-3 rounded-full px-4 text-sm font-semibold text-danger transition hover:bg-danger/10">
                        <x-icon name="warning" class="size-5" /> Tindakan darurat
                    </a>
                </li>
            </ul>
        </nav>

        <div class="space-y-6">
            <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                @foreach ($grup as $kunciGrup => $g)
                    <section id="grup-{{ $kunciGrup }}" class="scroll-mt-6 overflow-hidden rounded-[24px] border border-line bg-surface">
                        <header class="flex items-center gap-4 border-b border-line px-5 py-4">
                            <span class="grid size-11 shrink-0 place-items-center rounded-[14px] bg-aksara text-ink"><x-icon :name="$g['ikon']" class="size-5" /></span>
                            <div>
                                <h2 class="text-lg font-bold">{{ $g['judul'] }}</h2>
                                <p class="text-sm text-muted">{{ $g['keterangan'] }}</p>
                            </div>
                        </header>

                        <ul class="divide-y divide-line">
                            @foreach ($definisi[$kunciGrup] ?? [] as $kunci => $d)
                                @php
                                    $nama = $field($kunci);
                                    $id = 'p-'.$nama;
                                    $galat = $errors->first($nama);
                                @endphp
                                <li class="grid gap-3 px-5 py-4 sm:grid-cols-[1fr_auto] sm:items-center sm:gap-8">
                                    <div>
                                        <label for="{{ $id }}" class="font-semibold">{{ $d['label'] }}</label>
                                        <p class="mt-0.5 text-sm text-muted">{{ $d['bantuan'] }}</p>
                                        @if ($galat)
                                            <p class="mt-1 flex items-center gap-1 text-sm text-danger"><x-icon name="warning" class="size-4" />{{ $galat }}</p>
                                        @endif
                                    </div>

                                    @if ($d['tipe'] === 'bool')
                                        {{-- Saklar: checkbox asli (tetap bisa dipakai keyboard dan pembaca layar), tampil sebagai sakelar. --}}
                                        <span class="relative inline-flex">
                                            <input type="hidden" name="{{ $nama }}" value="0">
                                            <input id="{{ $id }}" type="checkbox" role="switch" name="{{ $nama }}" value="1" @checked(old($nama, $nilai[$kunci]))
                                                class="peer h-7 w-12 cursor-pointer appearance-none rounded-full border-0 bg-line bg-none! transition checked:bg-brand checked:bg-none! focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                                            <span class="pointer-events-none absolute top-1 left-1 size-5 rounded-full bg-white shadow transition peer-checked:translate-x-5" aria-hidden="true"></span>
                                        </span>
                                    @else
                                        <div class="flex items-center gap-2">
                                            <input id="{{ $id }}" type="number" name="{{ $nama }}" value="{{ old($nama, $nilai[$kunci]) }}" min="{{ $d['min'] }}" max="{{ $d['max'] }}" required
                                                @if ($galat) aria-invalid="true" @endif
                                                @class(['field w-24 text-right tabular-nums', 'field-error' => $galat])>
                                            <span class="w-24 text-sm text-muted">{{ $d['satuan'] }}</span>
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach

                <div class="sticky bottom-4 z-10 flex flex-wrap items-center justify-between gap-3 rounded-full border border-line bg-surface p-2 pl-5 shadow-[0_12px_30px_-12px_rgb(1_12_43_/_0.35)]">
                    <p class="text-sm text-muted">Nilai baru langsung berlaku untuk semua pengguna.</p>
                    <x-button icon="check">Simpan pengaturan</x-button>
                </div>
            </form>

            {{-- Tindakan darurat: terpisah dari form karena langsung dijalankan, masing-masing dengan konfirmasi. --}}
            <section id="tindakan" class="scroll-mt-6 rounded-[24px] border-2 border-danger/40 bg-surface">
                <header class="border-b border-line px-5 py-4">
                    <h2 class="text-lg font-bold text-danger">Tindakan darurat</h2>
                    <p class="text-sm text-muted">Langsung dijalankan dan tidak bisa dibatalkan.</p>
                </header>
                <ul class="divide-y divide-line">
                    <li class="grid gap-3 px-5 py-4 sm:grid-cols-[1fr_auto] sm:items-center sm:gap-8">
                        <div>
                            <p class="font-semibold">Keluarkan semua pengguna lain</p>
                            <p class="text-sm text-muted">Pakai jika ada akun yang dicurigai dibobol. Semua orang selain Anda harus masuk ulang, termasuk yang memilih "Ingat saya".</p>
                        </div>
                        <x-button type="button" variant="danger" icon="logout" x-data x-on:click="$dispatch('open-modal', 'keluarkan-sesi')">Keluarkan semua</x-button>
                    </li>
                    <li class="grid gap-3 px-5 py-4 sm:grid-cols-[1fr_auto] sm:items-center sm:gap-8">
                        <div>
                            <p class="font-semibold">Bersihkan log aktivitas lama</p>
                            <p class="text-sm text-muted">Hapus sekarang log yang lebih tua dari {{ $nilai['privasi.log_simpan_hari'] }} hari. Pembersihan ini juga berjalan otomatis setiap hari.</p>
                        </div>
                        <x-button type="button" variant="secondary" icon="trash" x-data x-on:click="$dispatch('open-modal', 'bersihkan-log')">Bersihkan sekarang</x-button>
                    </li>
                </ul>
            </section>
        </div>
    </div>

    <x-modal name="keluarkan-sesi" title="Keluarkan semua pengguna lain?">
        <p class="mb-5 text-sm text-muted">Semua sesi login selain milik Anda akan diakhiri. Tindakan ini tercatat di log aktivitas.</p>
        <form method="POST" action="{{ route('admin.pengaturan.sesi') }}" class="flex justify-end gap-2">
            @csrf
            <x-button type="button" variant="ghost" x-on:click="open = false">Batal</x-button>
            <x-button variant="danger" icon="logout">Ya, keluarkan</x-button>
        </form>
    </x-modal>

    <x-modal name="bersihkan-log" title="Bersihkan log aktivitas lama?">
        <p class="mb-5 text-sm text-muted">Log yang lebih tua dari {{ $nilai['privasi.log_simpan_hari'] }} hari dihapus permanen.</p>
        <form method="POST" action="{{ route('admin.pengaturan.log') }}" class="flex justify-end gap-2">
            @csrf
            <x-button type="button" variant="ghost" x-on:click="open = false">Batal</x-button>
            <x-button variant="danger" icon="trash">Ya, bersihkan</x-button>
        </form>
    </x-modal>
</x-layouts.app>
