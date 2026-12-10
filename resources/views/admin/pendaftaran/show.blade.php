<x-layouts.app title="Detail Pendaftaran">
    <x-page-header :title="$pendaftaran->tim->nama" :subtitle="$pendaftaran->lomba->nama" :back="route('admin.pendaftaran.index')">
        <x-slot:actions>
            <x-button :href="route('admin.tim.show', $pendaftaran->tim)" variant="secondary" icon="users">Kelola Tim</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-[1fr_380px]">
        <div class="space-y-6">
            <x-card title="Berkas">
                @include('partials.berkas-list', ['berkas' => $pendaftaran->berkas, 'dapatHapus' => false])
            </x-card>
            @include('partials.pendaftaran-ringkasan')
        </div>
        <div>
            @include('partials.verifikasi-form', ['action' => route('admin.pendaftaran.verify', $pendaftaran)])
        </div>
    </div>
</x-layouts.app>
