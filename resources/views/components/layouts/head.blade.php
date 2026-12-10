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
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='white'/%3E%3Cpath d='M16 4 5 28h5.5L16 15l5.5 13H27L16 4Z' fill='%23104878'/%3E%3Cpath d='M11.8 21.5h8.4l-1.5 3.3h-5.4l-1.5-3.3Z' fill='%23F0C810'/%3E%3C/svg%3E">
@fonts
@vite(['resources/css/app.css', 'resources/js/app.js'])
