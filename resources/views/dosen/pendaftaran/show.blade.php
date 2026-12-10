<x-layouts.app title="Verifikasi Pendaftaran">
    <x-page-header :title="$pendaftaran->tim->nama" :subtitle="$pendaftaran->lomba->nama" :back="route('dosen.pendaftaran.index')" />

    <div class="grid gap-6 lg:grid-cols-[1fr_380px]">
        <div class="space-y-6">
            <x-card title="Berkas">
                @include('partials.berkas-list', ['berkas' => $pendaftaran->berkas, 'dapatHapus' => false])
            </x-card>
            @include('partials.pendaftaran-ringkasan')
        </div>
        <div>
            @include('partials.verifikasi-form', ['action' => route('dosen.pendaftaran.verify', $pendaftaran)])
        </div>
    </div>
</x-layouts.app>
