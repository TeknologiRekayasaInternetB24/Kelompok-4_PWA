@if ($undangan->isNotEmpty())
    <x-card title="Undangan tim" class="mb-6 border-warning/40">
        <ul class="divide-y divide-line">
            @foreach ($undangan as $u)
                <li class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                    <div>
                        <p class="font-semibold">{{ $u->tim->nama }}</p>
                        <p class="text-sm text-muted">Diundang oleh {{ $u->tim->ketua->nama }} · <x-bidang-badge :bidang="$u->tim->bidang" /></p>
                    </div>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('mahasiswa.undangan.respond', $u) }}">
                            @csrf
                            <input type="hidden" name="jawaban" value="tolak">
                            <x-button variant="secondary" size="sm" icon="x">Tolak</x-button>
                        </form>
                        <form method="POST" action="{{ route('mahasiswa.undangan.respond', $u) }}">
                            @csrf
                            <input type="hidden" name="jawaban" value="terima">
                            <x-button size="sm" icon="check">Terima</x-button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    </x-card>
@endif
