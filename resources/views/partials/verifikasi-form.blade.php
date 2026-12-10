{{-- Form verifikasi pendaftaran (admin & dosen). Param: $action --}}
<x-card title="Verifikasi">
    @if ($pendaftaran->status === \App\Enums\PendaftaranStatus::Diajukan)
        <form method="POST" action="{{ $action }}" class="space-y-4" x-data="{ keputusan: '{{ old('keputusan', 'setujui') }}' }">
            @csrf
            <fieldset class="grid grid-cols-2 gap-2">
                <legend class="mb-2 text-sm font-medium">Keputusan</legend>
                <label class="flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-[10px] border px-3 text-sm font-semibold"
                    :class="keputusan === 'setujui' ? 'border-success bg-success/15 text-success' : 'border-line text-muted'">
                    <input type="radio" name="keputusan" value="setujui" x-model="keputusan" class="sr-only">
                    <x-icon name="check-circle" class="size-4" /> Setujui
                </label>
                <label class="flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-[10px] border px-3 text-sm font-semibold"
                    :class="keputusan === 'tolak' ? 'border-danger bg-danger/15 text-danger' : 'border-line text-muted'">
                    <input type="radio" name="keputusan" value="tolak" x-model="keputusan" class="sr-only">
                    <x-icon name="x-circle" class="size-4" /> Tolak
                </label>
            </fieldset>
            <x-textarea label="Catatan" name="catatan" rows="3" hint="Wajib diisi bila menolak. Catatan terlihat oleh tim." />
            <x-button class="w-full" icon="shield">Simpan Keputusan</x-button>
        </form>
    @else
        <p class="text-sm text-muted">Verifikasi hanya untuk pendaftaran berstatus <strong>Diajukan</strong>. Status saat ini:</p>
        <x-status :value="$pendaftaran->status" class="mt-2" />
    @endif
</x-card>
