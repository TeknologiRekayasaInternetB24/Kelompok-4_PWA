{{-- Tabel di desktop (slot default), kartu bertumpuk di HP (slot mobile). --}}
<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-[16px] border border-line bg-surface']) }}>
    <div class="hidden overflow-x-auto md:block">
        <table class="table-aksara">
            {{ $slot }}
        </table>
    </div>
    <div class="divide-y divide-line md:hidden">
        {{ $mobile }}
    </div>
</div>
