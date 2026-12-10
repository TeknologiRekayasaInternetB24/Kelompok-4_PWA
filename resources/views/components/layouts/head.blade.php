@props(['title' => null])
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#f3f5fc" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#010c2b" media="(prefers-color-scheme: dark)">
<meta name="color-scheme" content="light dark">
<meta name="description" content="Portal informasi, pendaftaran, dan pembinaan lomba penalaran Komunitas AKSARA PENS.">
<title>{{ $title ? $title.' · ' : '' }}AKSARA PENS</title>
{{-- Tema dipasang sebelum CSS agar halaman tidak berkedip. Pilihan pengguna disimpan; bila belum ada, ikut sistem. --}}
<script>
    (() => {
        let tema = null;
        try { tema = localStorage.getItem('aksara-tema'); } catch (e) {}
        if (tema !== 'light' && tema !== 'dark') {
            tema = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }
        document.documentElement.dataset.theme = tema;
    })();
</script>
<link rel="icon" type="image/png" href="{{ asset('images/logo-aksara-ikon.png') }}">
@fonts
@vite(['resources/css/app.css', 'resources/js/app.js'])
