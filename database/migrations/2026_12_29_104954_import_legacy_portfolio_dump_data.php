<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('profiles')->exists()) {
            return;
        }

        $profileId = DB::table('profiles')->insertGetId([
            'name' => 'Muhammad Ihsan Anwar 251402044',
            'job' => 'Mahasiswa S1 Teknologi Informasi USU',
            'email' => 'muhammadihsananwar3@gmail.com',
            'phone' => '+6285279788815',
            'location' => 'Medan, Sumatera Utara, Indonesia',
            'bio' => 'Saya adalah seorang pengembang web yang tertarik pada UI modern, teknologi terkini, literasi digital, dan pengalaman pengguna yang luar biasa.',
            'about' => 'Saya adalah seorang pengembang web yang tertarik pada UI futuristik, teknologi modern, dan pengalaman pengguna. Saya memiliki passion untuk menciptakan website yang tidak hanya berfungsi dengan baik tetapi juga menarik secara visual serta pengalaman pengguna yang luar biasa.',
            'avatar' => 'storage/portfolio/foto1_1770641416.png',
            'photo' => 'storage/portfolio/foto2_1770641416.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $createdAt = now();
        $education = [
            ['S1 Teknologi Informasi', 'Universitas Sumatera Utara', '2025 - Sekarang'],
            ['MAN', 'MAN Asahan', '2022 - 2025'],
        ];
        foreach ($education as $index => [$level, $institution, $period]) {
            DB::table('education')->insert([
                'profile_id' => $profileId,
                'level' => $level,
                'institution' => $institution,
                'period' => $period,
                'sort_order' => $index,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        $skills = ['HTML', 'CSS', 'JavaScript', 'Database', 'Git & GitHub', 'Responsive Design', 'Laravel', 'C', 'C++', 'Canva', 'PhotoShop', 'Admin Media Sosial', 'Fotografi'];
        foreach ($skills as $index => $skill) {
            DB::table('skills')->insert([
                'profile_id' => $profileId,
                'name' => $skill,
                'sort_order' => $index,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        $experiences = [
            ['Staff Kementerian Media dan Informasi', 'Badan Eksekutif Mahasiswa Universitas Sumatera Utara', '2026 - Sekarang'],
            ['Anggota Satuan Karya Pramuka Wanabakti', 'Tingkat Daerah Sumatera Utara', '2026 - Sekarang'],
            ['Sekretaris Dewan Ambalan Pramuka', 'Universitas Sumatera Utara', '2026 - Sekarang'],
            ['Ketua Komisi F - Jurnalistik', 'OSIM MAN Asahan', '2024 - 2025'],
            ['Sekretaris Dewan Ambalan Pramuka', 'MAN Asahan', '2023 - 2024'],
        ];
        foreach ($experiences as $index => [$title, $organization, $period]) {
            DB::table('experiences')->insert([
                'profile_id' => $profileId,
                'title' => $title,
                'organization' => $organization,
                'period' => $period,
                'sort_order' => $index,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        $achievements = [
            ['Juara 3 Fotografi', 'Pekan Seni Mahasiswa Tingkat Universitas Sumatera Utara', '2026'],
            ['Peserta Lomba Call for Paper', 'Enchantax 2.0 PKN STAN', '2025'],
            ['Peserta Lomba Inovasi dan Digital Mahasiswa', null, '2025'],
            ['Peserta Didik Kreatif Digital', 'MAN Asahan', '2024'],
            ['Juara 1 Lomba Teknologi Tepat Guna', null, '2023'],
        ];
        foreach ($achievements as $index => [$title, $issuer, $period]) {
            DB::table('achievements')->insert([
                'profile_id' => $profileId,
                'title' => $title,
                'issuer' => $issuer,
                'period' => $period,
                'sort_order' => $index,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        DB::table('contacts')->insert([
            'profile_id' => $profileId,
            'website' => 'https://neoverse.my.id',
            'address' => 'Medan',
            'city' => 'Sumatera Utara',
            'whatsapp' => '+62 852 7978 8815',
            'linkedin' => null,
            'github' => 'https://github.com/MuhammadIhsanAnwar',
            'twitter' => null,
            'instagram' => 'https://instagram.com/muhammad_ihsan_anwar',
            'facebook' => 'https://facebook.com/muhammad.ihsan.anwar.3',
            'tiktok' => null,
            'youtube' => null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        foreach ([
            ['foto1_1770641416.png', 'Foto profil formal'],
            ['foto2_1770641416.jpg', 'Foto kegiatan Pramuka'],
            ['foto3_1770641416.jpg', 'Foto kegiatan organisasi'],
        ] as $index => [$filename, $altText]) {
            DB::table('profile_photos')->insert([
                'profile_id' => $profileId,
                'path' => 'storage/portfolio/'.$filename,
                'alt_text' => $altText,
                'sort_order' => $index,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        $projects = [
            [1, 'Website Sekolah', 'Website Sekolah sederhana dengan menampilkan profil sekolah dan galeri foto kegiatan.', 'https://sekolah.neoverse.my.id', 'https://github.com/MuhammadIhsanAnwar/sekolah', 'foto_proyek_1770641335.png', ['HTML', 'CSS', 'JavaScript'], 1],
            [2, 'Kalkulator Digital', 'Aplikasi kalkulator yang dapat melakukan perhitungan sederhana.', 'https://calculator.neoverse.my.id', 'https://github.com/MuhammadIhsanAnwar/kalkulator', 'foto_proyek_1770641342.png', ['HTML', 'CSS', 'JavaScript'], 2],
            [3, 'Website Toko Sederhana', 'Website toko online sederhana dengan katalog produk, keranjang belanja, dan checkout yang user-friendly untuk pengalaman belanja yang nyaman dan efisien.', 'https://tokocici.neoverse.my.id', 'https://github.com/MuhammadIhsanAnwar/tokocici', 'foto_proyek_1770641349.png', ['HTML', 'CSS', 'JavaScript'], 3],
            [4, 'Website Online Store', 'Platform e-commerce lengkap dengan katalog produk, shopping cart, integrasi pembayaran, dan dashboard admin untuk manajemen inventory real-time.', 'https://urbanhype.neoverse.my.id', 'https://github.com/MuhammadIhsanAnwar/TB-K4-Online-Store', 'foto_proyek_1770641360.png', ['HTML', 'CSS', 'JavaScript', 'Bootstrap', 'PHP', 'PHPMailer', 'Library'], 4],
            [5, 'Sistem Manajemen Kasir', 'Aplikasi desktop untuk manajemen penjualan dengan sistem kasir, laporan penjualan, dan manajemen inventory yang efisien dan mudah digunakan.', null, 'https://github.com/MuhammadIhsanAnwar/TB-K4-Sistem-Manajemen-Kasir', 'foto_proyek_1770641367.png', ['C'], 5],
            [6, 'Website Survey Pemerintah', 'Platform survey online untuk mengumpulkan feedback publik dengan fitur validasi data, analytics dashboard, dan laporan komprehensif untuk evaluasi kebijakan.', 'https://ikmmppasahan.neoverse.my.id', 'https://github.com/MuhammadIhsanAnwar/IKM-MPP-Asahan', 'foto_proyek_1770641376.png', ['HTML', 'CSS', 'JavaScript'], 6],
            [7, 'Portofolio Personal', 'Website portofolio profesional dengan showcase projects, skills, experience, dan live case studies yang dirancang responsif dengan modern UI/UX design.', 'https://neoverse.my.id', 'https://github.com/MuhammadIhsanAnwar/CV', 'foto_proyek_1770641384.png', ['HTML', 'CSS', 'JavaScript', 'Bootstrap', 'API', 'GitHub', 'PHP', 'Library'], 7],
            [10, 'Website E-Commerce Duplikasi itemku.com', 'Website dengan basis Laravel yang menduplikasi website.itemku.com', 'https://lapakgaming.neoverse.my.id', 'https://github.com/MuhammadIhsanAnwar/TB-K1-Database', 'foto_proyek_1780601520_6a21d2b032554.png', ['HTML', 'CSS', 'JavaScript', 'Laravel', 'PHP', 'LibraryPDF', 'Filament', 'Fortify', 'Jetstream'], 8],
            [11, 'Sistem Algoritma Dijkstra dalam Optimasi Pengantaran Paket', 'Sistem yang mengelola optimasi pengantaran paket antar wilayah berbasis C++', null, 'https://github.com/MuhammadIhsanAnwar/TB-K8-SDA_Dijkstra', 'foto_proyek_1780601530_6a21d2ba4b648.png', ['C++', 'HTML'], 10],
            [12, 'Sistem Manajemen Bank', 'Sistem berbasis C++ yang menyimpan dan mengelola nasabah Bank', null, 'https://github.com/MuhammadIhsanAnwar/TB-K1-Ocean-Bank', 'foto_proyek_1780601537_6a21d2c1a7d3e.png', ['C++'], 9],
            [14, 'Website Pramuka USU', 'Website yang menampung aktivitas-aktivitas UKM dan sistem administrasi di Pramuka USU', 'https://pramukausu.neoverse.my.id', 'https://github.com/Pramuka-USU', 'foto_proyek_1784094639_6a571faf46ec6.png', ['Laravel', 'PHP', 'HTML', 'CSS', 'JavaScript', 'Filament', 'Fortify'], 11],
            [15, 'Website Pariwisata Berbasis RDF/XML', 'Website Pariwisata sederhana yang menggunakan RDF/XML sebagai sumber utama.', 'https://wisatayogyakarta.neoverse.my.id/', 'https://github.com/MuhammadIhsanAnwar/UTS-WS_PariwisataKotaYogyakarta', 'foto_proyek_1791955612_6acf129c7a4ec.png', ['RDF/XML', 'PHP', 'CSS'], 12],
            [16, 'Website Berbasis Semantik', 'Website yang dibangun dengan SPARQL, PostgreSQL dan Peer to Peer', 'https://medanvisit.neoverse.my.id', 'https://github.com/MuhammadIhsanAnwar/TB-K1-WebSemantik', 'foto_proyek_1794847428_6afb32c4553a7.png', ['PHP', 'HTML', 'CSS', 'JavaScript', 'PostgreSQL', 'SPARQL', 'RDF'], 13],
        ];

        foreach ($projects as [$id, $title, $description, $demoUrl, $githubUrl, $image, $techStack, $displayOrder]) {
            DB::table('projects')->insert([
                'id' => $id,
                'title' => $title,
                'description' => $description,
                'demo_url' => $demoUrl,
                'github_url' => $githubUrl,
                'image' => 'storage/portfolio/'.$image,
                'sort_order' => $displayOrder,
                'is_featured' => $displayOrder === 1,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            foreach ($techStack as $name) {
                DB::table('project_tech_stacks')->insert([
                    'project_id' => $id,
                    'name' => $name,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }
        }

        Schema::dropIfExists('profile');
        Schema::dropIfExists('kontak');
        Schema::dropIfExists('legacy_projects');
    }

    public function down(): void
    {
        // Imported portfolio content is intentionally retained when rolling back schema.
    }
};
