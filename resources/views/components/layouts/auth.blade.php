@props(['title' => null])
<!DOCTYPE html>
<html lang="id">
<head>
    <x-layouts.head :title="$title" />
</head>
{{--
    Halaman akun: satu kartu di tengah panggung biru (sama dengan hero beranda). Aksa duduk di atas kartu
    dan bereaksi pada isian di dalamnya lewat Alpine.data('aksaJaga'): melirik saat email diketik,
    menutup mata saat password diisi, mengintip saat password ditampilkan.
--}}
<body class="bg-panggung min-h-screen">
    <div class="flex min-h-screen flex-col">
        <header class="container-lebar flex items-center justify-between py-4">
            <a href="{{ route('beranda') }}" aria-label="Kembali ke beranda AKSARA PENS"><x-logo /></a>
            <x-tema-toggle class="border-white/40! text-white! hover:bg-white/10!" />
        </header>

        <main class="flex flex-1 flex-col items-center justify-center px-4 pb-10">
            <div x-data="aksaJaga(@js($errors->any()))" class="w-full max-w-md"
                x-on:focusin="fokus($event)" x-on:input="ketik($event)" x-on:focusout="lepas()" x-on:sandi-ganti="ketik($event)">
                <div class="relative mx-auto -mb-6 flex w-full items-end justify-center">
                    <p aria-live="polite" x-text="pesan" x-show="pesan" x-cloak
                        class="animate-sapa absolute bottom-[62%] left-[calc(50%+4.5rem)] w-max max-w-[170px] rounded-[16px] rounded-bl-[4px] border-2 border-ink bg-white px-3 py-2 text-xs leading-snug font-semibold text-ink sm:max-w-[200px] sm:text-sm"></p>
                    <x-aksa x-ref="aksa" class="relative z-10 w-36 sm:w-40" ::class="kelas" aria-hidden="true" />
                </div>

                <div class="relative rounded-[28px] border-2 border-ink bg-surface p-6 pt-10 text-text sm:p-9 sm:pt-12 dark:border-white/15">
                    {{ $slot }}
                </div>
            </div>

            <a href="{{ route('beranda') }}" class="mt-6 inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-white/85 transition hover:text-white">
                <x-icon name="arrow-left" class="size-4" /> Kembali ke beranda
            </a>
        </main>
    </div>
</body>
</html>
