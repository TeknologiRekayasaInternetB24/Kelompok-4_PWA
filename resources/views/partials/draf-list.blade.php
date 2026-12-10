{{-- Daftar draf berversi beserta umpan balik. Param: $draf, $linkReview (bool) --}}
@if ($draf->isEmpty())
    <x-empty-state icon="document" title="Belum ada draf" message="Draf yang diunggah anggota tim tampil di sini beserta umpan balik dosen." />
@else
    <ol class="space-y-4">
        @foreach ($draf as $d)
            <li class="rounded-[16px] border border-line bg-base/40 p-4" x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="grid size-10 place-items-center rounded-[10px] bg-brand/15 text-sm font-bold text-brand">v{{ $d->versi }}</span>
                        <div>
                            <p class="font-semibold">{{ $d->judul }}</p>
                            <p class="text-xs text-muted">{{ $d->pengunggah->nama }} · {{ $d->created_at->translatedFormat('d M Y H:i') }} · {{ number_format($d->ukuran / 1024, 0, ',', '.') }} KB</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <x-status :value="$d->status_review" />
                        <x-button :href="route('draf.download', $d)" variant="secondary" size="sm" icon="download">Unduh</x-button>
                        @if ($linkReview)
                            <x-button :href="route('dosen.draf.show', $d)" size="sm" icon="chat">Review</x-button>
                        @endif
                        @if ($d->umpanBalik->isNotEmpty())
                            <button type="button" x-on:click="open = !open" class="inline-flex min-h-9 items-center gap-1 rounded-[10px] px-2 text-sm text-muted hover:text-text" :aria-expanded="open.toString()">
                                <x-icon name="chat" class="size-4" /> {{ $d->umpanBalik->count() }}
                            </button>
                        @endif
                    </div>
                </div>
                @if ($d->umpanBalik->isNotEmpty())
                    <ul x-show="open" x-cloak class="mt-4 space-y-3 border-t border-line pt-4">
                        @foreach ($d->umpanBalik as $u)
                            <li class="rounded-[10px] bg-surface p-3">
                                <div class="mb-1 flex flex-wrap items-center gap-2 text-xs text-muted">
                                    <span class="font-semibold text-text">{{ $u->dosen->nama }}</span>
                                    <span>{{ $u->created_at->translatedFormat('d M Y H:i') }}</span>
                                    <x-status :value="$u->status" />
                                </div>
                                <p class="text-sm whitespace-pre-line">{{ $u->isi }}</p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ol>
@endif
