<x-layouts.app title="Kelola Pengguna">
    <x-page-header title="Kelola Pengguna" subtitle="Setujui permintaan akun, ubah peran, atau nonaktifkan akun." />

    <form method="GET" class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_200px_200px_auto]">
        <div><label for="q" class="sr-only">Cari</label><input id="q" type="search" name="q" value="{{ $filter['q'] ?? '' }}" placeholder="Cari nama, email, NIM/NIP" class="field"></div>
        <div>
            <label for="status" class="sr-only">Status</label>
            <select id="status" name="status" class="field">
                <option value="">Semua status</option>
                @foreach ($statusOptions as $v => $l)<option value="{{ $v }}" @selected(($filter['status'] ?? '') === $v)>{{ $l }}</option>@endforeach
            </select>
        </div>
        <div>
            <label for="peran" class="sr-only">Peran</label>
            <select id="peran" name="peran" class="field">
                <option value="">Semua peran</option>
                @foreach ($peranOptions as $v => $l)<option value="{{ $v }}" @selected(($filter['peran'] ?? '') === $v)>{{ $l }}</option>@endforeach
            </select>
        </div>
        <x-button variant="secondary" icon="search">Filter</x-button>
    </form>

    @if ($pengguna->isEmpty())
        <x-empty-state icon="user" title="Pengguna tidak ditemukan" />
    @else
        <div class="space-y-3">
            @foreach ($pengguna as $u)
                @php $bolehUbah = auth()->user()->can('update', $u); @endphp
                <div class="flex flex-col gap-4 rounded-[16px] border border-line bg-surface p-4 lg:flex-row lg:items-center">
                    <div class="flex min-w-0 flex-1 items-center gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-brand/15 font-bold text-brand">{{ mb_strtoupper(mb_substr($u->nama, 0, 1)) }}</span>
                        <div class="min-w-0">
                            <p class="truncate font-semibold">{{ $u->nama }}</p>
                            <p class="truncate text-xs text-muted">{{ $u->email }} · {{ $u->nim_nip ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <x-status :value="$u->status_akun" />
                        @if ($u->peran())
                            <x-badge tone="info" icon="shield">{{ $u->peran()->label() }}</x-badge>
                        @else
                            <span class="text-muted">Minta: {{ ucfirst($u->peran_diminta) }}</span>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($bolehUbah && $u->status_akun === \App\Enums\StatusAkun::Menunggu)
                            <form method="POST" action="{{ route('admin.pengguna.approve', $u) }}" class="flex items-center gap-2">
                                @csrf
                                <label for="peran-{{ $u->id }}" class="sr-only">Peran</label>
                                <select id="peran-{{ $u->id }}" name="peran" class="field min-h-9 w-36 py-1.5 text-sm">
                                    @foreach ($peranDapatDitetapkan as $v => $l)<option value="{{ $v }}" @selected($u->peran_diminta === $v)>{{ $l }}</option>@endforeach
                                </select>
                                <x-button variant="success" size="sm" icon="check">Setujui</x-button>
                            </form>
                            <x-button type="button" variant="ghost" size="sm" icon="x" x-data x-on:click="$dispatch('open-modal', 'tolak-{{ $u->id }}')">Tolak</x-button>
                            <x-modal :name="'tolak-'.$u->id" :title="'Tolak permintaan '.$u->nama">
                                <form method="POST" action="{{ route('admin.pengguna.reject', $u) }}" class="space-y-4">
                                    @csrf
                                    <x-textarea label="Alasan (opsional, tercatat di log)" name="alasan" rows="3" :id="'alasan-'.$u->id" />
                                    <x-button variant="danger" icon="x">Tolak Permintaan</x-button>
                                </form>
                            </x-modal>
                        @elseif ($bolehUbah)
                            <x-button :href="route('admin.pengguna.edit', $u)" variant="secondary" size="sm" icon="pencil">Ubah</x-button>
                        @else
                            <span class="text-xs text-muted">Dilindungi</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        {{ $pengguna->links() }}
    @endif
</x-layouts.app>
