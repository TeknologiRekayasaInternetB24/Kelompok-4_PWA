<x-layouts.app title="Pengaturan Sistem">
    <x-page-header title="Pengaturan Sistem" subtitle="Khusus Super Admin. Pengubahan konfigurasi lewat UI menyusul setelah demo." />

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="Peran">
            <ul class="space-y-2">
                @foreach ($peran as $p)
                    <li class="flex items-center justify-between"><span class="font-semibold">{{ $p->label() }}</span><code class="text-xs text-muted">{{ $p->value }}</code></li>
                @endforeach
            </ul>
        </x-card>
        <x-card title="Aturan tim & berkas (config/aksara.php)">
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <div><dt class="text-muted">Maks anggota tim</dt><dd class="font-semibold">{{ $config['tim']['max_anggota'] }}</dd></div>
                <div><dt class="text-muted">Ukuran berkas maks</dt><dd class="font-semibold">{{ $config['berkas']['maks_kb'] / 1024 }} MB</dd></div>
                <div class="col-span-2"><dt class="text-muted">Ekstensi berkas</dt><dd class="font-semibold">{{ implode(', ', $config['berkas']['ekstensi']) }}</dd></div>
                <div class="col-span-2"><dt class="text-muted">Jenis berkas</dt>
                    <dd class="mt-1 flex flex-wrap gap-2">@foreach ($config['berkas']['jenis'] as $j)<x-badge :tone="$j['wajib'] ? 'warning' : 'neutral'">{{ $j['label'] }}{{ $j['wajib'] ? ' · wajib' : '' }}</x-badge>@endforeach</dd>
                </div>
            </dl>
        </x-card>
    </div>
</x-layouts.app>
