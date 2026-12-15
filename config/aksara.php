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

    /*
    | @fitur Kategori, skema, atau divisi resmi tiap bidang (edisi 2026), pilihan saat admin mencatat prestasi.
    | Sumber: Panduan PKM 2026 (Simbelmawa), Pilmapres Nasional 2026 (Simbelmawa), Satria Data 2026,
    | Panduan Umum OLIVIA XI 2026 (UNESA), KMIPN VIII 2026 (PNUP), dan Panduan GEMASTIK XIX 2026.
    | Kunci berupa teks menjadi judul kelompok pada pilihan.
    */
    'kategori_lomba' => [
        'pkm' => [
            'Skema pendanaan' => [
                'PKM Riset Eksakta (PKM-RE)',
                'PKM Riset Sosial Humaniora (PKM-RSH)',
                'PKM Kewirausahaan (PKM-K)',
                'PKM Pengabdian kepada Masyarakat (PKM-PM)',
                'PKM Penerapan Iptek (PKM-PI)',
                'PKM Karsa Cipta (PKM-KC)',
                'PKM Karya Inovatif (PKM-KI)',
                'PKM Video Gagasan Konstruktif (PKM-VGK)',
            ],
            'Skema insentif' => [
                'PKM Gagasan Futuristik Tertulis (PKM-GFT)',
                'PKM Artikel Ilmiah (PKM-AI)',
            ],
        ],
        'pilmapres' => [
            'Program' => ['Program Sarjana', 'Program Diploma', 'Mahasiswa Disabilitas Berprestasi'],
        ],
        'satria-data' => [
            'Kategori' => [
                'National Statistics Competition (NSC)',
                'Statistics Essay Competition (SEC)',
                'Statistics Infographic Competition (SIC)',
                'Big Data Challenge (BDC)',
            ],
        ],
        'olivia' => [
            'Applied Science' => ['Applied Health Science Innovation', 'Practical Technology Innovation', 'Fashion Technology: Circular Fashion'],
            'Engineering & Built Environment' => ['3D Mechanical CAD Design', 'Landscape Gardening Design', 'Programmable Logic Controller', 'Innovative Building Design', 'Vissim Capacity Solution', 'Draping Competition'],
            'Business, Communication & Learning Innovation' => ['Business Plan', 'English Debate', 'Interactive Presentation for Disability'],
            'Digital & Media Technology' => ['Web Technology Competition', 'Cybersecurity', 'Graphic Design', 'Digital & Creative Technology', 'Mural Design', 'Review Car Competition', 'Video Documentary'],
            'Service & Administration' => ['Policy Brief Competition', 'Cooking: Fusion ASEAN', 'Patisserie: Cake Decoration'],
            'Sport & Inclusion' => ['Sport Activities: Petanque', 'Sport Performance Analysis'],
            'Scientific Paper' => ['Scientific Paper: Social Humaniora', 'Scientific Paper: Science & Technology'],
            'OLIVIA X 2025' => ['Smart Systems (IoT)'],
        ],
        'kmipn' => [
            'Kategori' => [
                'Hackathon',
                'Keamanan Siber',
                'E-Government',
                'Perencanaan Bisnis Bidang TIK',
                'Animasi',
                'Internet of Things (IoT)',
                'Cipta Inovasi Bidang TIK',
                'Pengembangan Aplikasi Permainan',
            ],
        ],
        'gemastik' => [
            'Divisi' => [
                'Pemrograman',
                'Keamanan Siber',
                'Penambangan Data',
                'Desain Pengalaman Pengguna',
                'Animasi',
                'Kota Cerdas',
                'Karya Tulis Ilmiah TIK',
                'Pengembangan Perangkat Lunak',
                'Piranti Cerdas, Sistem Benam, dan Internet of Things (IoT)',
                'Pengembangan Aplikasi Permainan',
                'Pengembangan Bisnis TIK',
            ],
        ],
    ],

    /*
    | @fitur Dosen pembina per bidang lomba (slug), tampil di panel bidang beranda. Hanya nama, bukan akun portal.
    */
    'dosen_pembina' => [
        'kmipn' => ['David', 'Irianti', 'Dea', 'Widita', 'Yesta', 'Weny'],
        'gemastik' => ['David', 'Irianti', 'Dea', 'Widita', 'Yesta', 'Weny'],
    ],

    'beranda' => [
        'jumlah_pengumuman' => 12,
        'jumlah_prestasi' => 15,
    ],

    /*
    | Aksa 3D di hero beranda. `scene` adalah URL .splinecode dari Spline; kosong berarti hanya Aksa 2D.
    | Model sumbernya asset/aksa-3d.glb. Di bawah `lebar_minimal` (px) scene tidak dimuat.
    */
    'hero' => [
        'scene' => env('AKSARA_HERO_SCENE'),
        'lebar_minimal' => 768,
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
        'pkm' => ['nama' => 'Pika', 'gambar' => 'pika.png', 'model' => 'Pika_2D.glb', 'aspek' => 'aspect-[4/5]', 'peran' => 'Tunas yang terus tumbuh', 'logo' => 'pkm.png', 'jalur' => 'tautan', 'tautan' => env('AKSARA_TAUTAN_PKM'), 'sapaan' => 'Cocok untuk Anda yang memiliki ide riset atau usaha.'],
        'pilmapres' => ['nama' => 'Pilo', 'gambar' => 'pilo.png', 'model' => 'Pilo_2D.glb', 'aspek' => 'aspect-square', 'peran' => 'Kucing bertoga bermedali', 'logo' => 'pilmapres.png', 'jalur' => 'liga', 'sapaan' => 'Cocok untuk Anda yang memiliki prestasi dan gagasan kreatif.'],
        'satria-data' => ['nama' => 'Sata', 'gambar' => 'sata.png', 'model' => 'Sata_2D.glb', 'aspek' => 'aspect-[10/9]', 'peran' => 'Aksolotl pencinta grafik', 'logo' => 'satria-data.png', 'jalur' => 'pembinaan', 'sapaan' => 'Cocok untuk Anda yang senang mengolah data.'],
        'olivia' => ['nama' => 'Oliv', 'gambar' => 'oliv.png', 'model' => 'Oliv_2D.glb', 'aspek' => 'aspect-[4/5]', 'peran' => 'Kelinci bermahkota laurel', 'logo' => 'olivia.png', 'jalur' => 'pembinaan', 'sapaan' => 'Cocok untuk Anda yang ingin menguji keterampilan vokasi.'],
        'kmipn' => ['nama' => 'Emi', 'gambar' => 'emi.png', 'model' => 'Emi_2D.glb', 'aspek' => 'aspect-square', 'peran' => 'Rubah cerdik bertanda kode', 'logo' => 'kmipn.png', 'latar_logo' => '#FEF7E7', 'jalur' => 'pembinaan', 'catatan_jalur' => 'Informasi KMIPN dari dosen mitra diumumkan di portal AKSARA.', 'sapaan' => 'Cocok untuk Anda yang menekuni perangkat lunak, IoT, atau bisnis TIK.'],
        'gemastik' => ['nama' => 'Gema', 'gambar' => 'gema.png', 'model' => 'Gema_2D.glb', 'aspek' => 'aspect-square', 'peran' => 'Robot kecil berantena', 'logo' => 'gemastik.png', 'latar_logo' => '#F8F8F8', 'jalur' => 'pembinaan', 'sapaan' => 'Cocok untuk Anda yang menekuni pemrograman atau keamanan siber.'],
    ],

    /*
    | Jenis jalur keikutsertaan per bidang lomba, ditampilkan di beranda.
    */
    'jalur_bidang' => [
        'tautan' => ['label' => 'Daftar di situs penyelenggara', 'ikon' => 'link', 'keterangan' => 'Anda mendaftar di situs web resmi penyelenggara lomba.'],
        'pembinaan' => ['label' => 'Bimbingan di portal AKSARA', 'ikon' => 'academic', 'keterangan' => 'Anda mengikuti bimbingan dosen dan mengumpulkan berkas di portal ini.'],
        'liga' => ['label' => 'Seleksi Liga Mawapres', 'ikon' => 'trophy', 'keterangan' => 'Mahasiswa angkatan 2024 sampai dengan 2026 mengumpulkan berkas untuk diseleksi sebagai calon peserta Pilmapres.'],
        'pendaftaran' => ['label' => 'Daftar di portal AKSARA', 'ikon' => 'users', 'keterangan' => 'Anda membentuk tim dan mendaftar lomba di portal ini.'],
    ],

    'rate_limit' => [
        'login_per_menit' => 5,
        'register_per_jam' => 5,
        'lupa_password_per_jam' => 5,
        'unggah_per_menit' => 20,
        'umum_per_menit' => 120,
        'ai_per_menit' => 15,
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

    /*
    | Foto dan video Panggung Juara. Batas PHP (upload_max_filesize dan post_max_size) tetap berlaku bila lebih kecil.
    */
    'juara' => [
        'foto' => ['ekstensi' => ['jpg', 'jpeg', 'png', 'webp'], 'maks_kb' => 4096],
        'video' => ['ekstensi' => ['mp4', 'webm'], 'maks_kb' => 20480],
    ],

    'demo_password' => env('SEED_DEMO_PASSWORD'),

];
