{{--
    Badge bidang lomba: titik warna bidang + nama di atas tint bidang. Teks memakai warna teks tema,
    karena tidak semua warna bidang mencapai 4.5:1 sebagai latar teks kecil (DESIGN.md §6).
--}}
@props(['bidang', 'size' => 'sm'])
<span style="--lomba: {{ $bidang->warna }}"
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full border border-[color:var(--lomba)]/50 bg-[color:var(--lomba)]/15 font-bold text-text whitespace-nowrap '.($size === 'sm' ? 'px-2.5 py-0.5 text-xs' : 'px-3 py-1 text-sm')]) }}>
    <span class="size-2 rounded-full bg-[color:var(--lomba)]" aria-hidden="true"></span>
    {{ $bidang->nama }}
</span>
