<?php

return [

    /*
    | Batas jumlah anggota tim (termasuk ketua).
    */
    'tim' => [
        'min_anggota' => 1,
        'max_anggota' => 5,
    ],

    /*
    | Aturan unggah berkas (lihat QA_SECURITY.md bagian 4).
    */
    'berkas' => [
        'disk' => 'private',
        'ekstensi' => ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'],
        'mime' => [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'image/jpeg',
            'image/png',
        ],
        'maks_kb' => 10240,
        'maks_per_jenis' => 1,

        /*
        | Jenis berkas pendaftaran. `wajib` menentukan syarat pengajuan.
        */
        'jenis' => [
            'proposal' => ['label' => 'Proposal / Karya', 'wajib' => true],
            'ktm' => ['label' => 'Kartu Tanda Mahasiswa (gabungan)', 'wajib' => true],
            'surat_pernyataan' => ['label' => 'Surat Pernyataan Orisinalitas', 'wajib' => false],
            'lainnya' => ['label' => 'Berkas Pendukung Lainnya', 'wajib' => false],
        ],
    ],

    'draf' => [
        'ekstensi' => ['pdf', 'doc', 'docx'],
        'maks_kb' => 10240,
    ],

    'paginasi' => [
        'publik' => 9,
        'admin' => 15,
    ],

    'beranda' => [
        'jumlah_tenggat' => 5,
        'jumlah_pengumuman' => 12,
        'jumlah_prestasi' => 6,
    ],

    /*
    | Keluarga maskot dan logo lomba (asset/). Kunci = slug bidang lomba.
    | Maskot di public/images/maskot, logo di public/images/logo-lomba.
    | `sapaan` adalah kalimat Aksa di jalur lomba beranda. `aksa` adalah maskot induk komunitas.
    | `jalur` adalah cara mahasiswa mengikuti bidang itu (lihat `jalur_bidang`); `tautan` untuk jalur tautan langsung;
    | `catatan_jalur` adalah keterangan tambahan khusus bidang itu (opsional). `latar_logo` adalah warna latar berkas logo
    | yang tidak putih, dipakai sebagai latar kartu logo di beranda agar logo tidak tampak berkotak (opsional).
    */
    'maskot' => [
        'aksa' => ['nama' => 'Aksa', 'gambar' => 'aksa.png', 'peran' => 'Burung hantu pembawa lampu ide'],
        'pkm' => ['nama' => 'Pika', 'gambar' => 'pika.png', 'model' => 'Pika_2D.glb', 'aspek' => 'aspect-[4/5]', 'peran' => 'Tunas yang terus tumbuh', 'logo' => 'pkm.png', 'jalur' => 'tautan', 'tautan' => env('AKSARA_TAUTAN_PKM'), 'sapaan' => 'Punya ide riset atau usaha? Tumbuhkan di sini.'],
        'pilmapres' => ['nama' => 'Pilo', 'gambar' => 'pilo.png', 'model' => 'Pilo_2D.glb', 'aspek' => 'aspect-square', 'peran' => 'Kucing bertoga bermedali', 'logo' => 'pilmapres.png', 'jalur' => 'liga', 'sapaan' => 'Saatnya prestasimu dilihat Indonesia.'],
        'satria-data' => ['nama' => 'Sata', 'gambar' => 'sata.png', 'model' => 'Sata_2D.glb', 'aspek' => 'aspect-[10/9]', 'peran' => 'Aksolotl pecinta grafik', 'logo' => 'satria-data.png', 'jalur' => 'pembinaan', 'sapaan' => 'Data bercerita, kamu yang menafsirkannya.'],
        'olivia' => ['nama' => 'Oliv', 'gambar' => 'oliv.png', 'model' => 'Oliv_2D.glb', 'aspek' => 'aspect-[4/5]', 'peran' => 'Kelinci bermahkota laurel', 'logo' => 'olivia.png', 'jalur' => 'pembinaan', 'sapaan' => 'Keterampilan vokasi, panggung olimpiade.'],
        'kmipn' => ['nama' => 'Emi', 'gambar' => 'emi.png', 'model' => 'Emi_2D.glb', 'aspek' => 'aspect-square', 'peran' => 'Rubah cerdik bertanda kode', 'logo' => 'kmipn.png', 'latar_logo' => '#FEF7E7', 'jalur' => 'pembinaan', 'catatan_jalur' => 'Informasi lomba dari dosen mitra KMIPN disampaikan melalui website AKSARA.', 'sapaan' => 'Kode, IoT, dan bisnis TIK antarpoliteknik.'],
        'gemastik' => ['nama' => 'Gema', 'gambar' => 'gema.png', 'model' => 'Gema_2D.glb', 'aspek' => 'aspect-square', 'peran' => 'Robot kecil berantena', 'logo' => 'gemastik.png', 'latar_logo' => '#F8F8F8', 'jalur' => 'pembinaan', 'sapaan' => 'Panggung nasional anak TIK, dari CTF sampai UX.'],
    ],

    /*
    | Jenis jalur keikutsertaan per bidang lomba, ditampilkan di beranda.
    */
    'jalur_bidang' => [
        'tautan' => ['label' => 'Tautan langsung', 'ikon' => 'link', 'keterangan' => 'Pendaftaran dilakukan di website resmi penyelenggara.'],
        'pembinaan' => ['label' => 'Pembinaan internal', 'ikon' => 'academic', 'keterangan' => 'Pembinaan dosen dan pengumpulan berkas internal lewat portal AKSARA.'],
        'liga' => ['label' => 'Liga Mawapres', 'ikon' => 'trophy', 'keterangan' => 'Seleksi berbasis pengumpulan berkas untuk mahasiswa angkatan 2024 sampai 2026, untuk menjaring mahasiswa berprestasi.'],
        'pendaftaran' => ['label' => 'Pendaftaran tim', 'ikon' => 'users', 'keterangan' => 'Bentuk tim dan daftar langsung lewat portal AKSARA.'],
    ],

    'rate_limit' => [
        'login_per_menit' => 5,
        'register_per_jam' => 5,
        'lupa_password_per_jam' => 5,
        'unggah_per_menit' => 20,
        'umum_per_menit' => 120,
    ],

    /*
    | Nilai bawaan yang bisa diubah Super Admin di menu Pengaturan (App\Services\PengaturanService).
    */
    'akun' => [
        'registrasi_dibuka' => true,
        'ktm_wajib' => true,
    ],

    'keamanan' => [
        'password_min' => 8,
    ],

    'privasi' => [
        'foto_profil' => true,
        'tampilkan_penulis' => true,
        'log_simpan_hari' => 365,
    ],

    /*
    | Unggahan pribadi: foto profil dan KTM saat minta akun. Disimpan di disk privat.
    */
    'foto' => [
        'ekstensi' => ['jpg', 'jpeg', 'png', 'webp'],
        'maks_kb' => 2048,
    ],

    'ktm' => [
        'ekstensi' => ['jpg', 'jpeg', 'png', 'pdf'],
        'maks_kb' => 2048,
    ],

    'demo_password' => env('SEED_DEMO_PASSWORD'),

];
