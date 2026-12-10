{{-- Tanpa slot: menampilkan flash session (success/error/info) dan error validasi umum. --}}
@props(['type' => null])
@php
    $styles = [
        'success' => ['border-success/40 bg-success/10 text-success', 'check-circle', 'Berhasil'],
        'error' => ['border-danger/40 bg-danger/10 text-danger', 'x-circle', 'Gagal'],
        'warning' => ['border-warning/40 bg-warning/10 text-warning', 'warning', 'Perhatian'],
        'info' => ['border-info/40 bg-info/10 text-info', 'info', 'Info'],
    ];
@endphp
@if ($type)
    <div role="status" {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-[16px] border px-4 py-3 text-sm '.$styles[$type][0]]) }}>
        <x-icon :name="$styles[$type][1]" class="mt-0.5 size-5 shrink-0" />
        <div class="text-text">{{ $slot }}</div>
    </div>
@else
    @foreach (['success', 'error', 'info'] as $flash)
        @if (session($flash))
            <div role="status" x-data="{ show: true }" x-show="show" x-transition
                class="mb-4 flex items-start gap-3 rounded-[16px] border px-4 py-3 text-sm {{ $styles[$flash][0] }}">
                <x-icon :name="$styles[$flash][1]" class="mt-0.5 size-5 shrink-0" />
                <p class="flex-1 text-text"><span class="sr-only">{{ $styles[$flash][2] }}: </span>{{ session($flash) }}</p>
                <button type="button" x-on:click="show = false" class="text-muted hover:text-text" aria-label="Tutup"><x-icon name="x" class="size-4" /></button>
            </div>
        @endif
    @endforeach
    @php
        $umum = collect($errors->getBags())->flatMap(fn ($bag) => $bag->getMessages())
            ->only(['status', 'berkas', 'undangan', 'anggota', 'lomba', 'bidang', 'pendaftaran'])->flatten();
    @endphp
    @if ($umum->isNotEmpty())
        <div role="alert" class="mb-4 flex items-start gap-3 rounded-[16px] border px-4 py-3 text-sm {{ $styles['error'][0] }}">
            <x-icon name="x-circle" class="mt-0.5 size-5 shrink-0" />
            <ul class="space-y-1 text-text">
                @foreach ($umum as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif
@endif
