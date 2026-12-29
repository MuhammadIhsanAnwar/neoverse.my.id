<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Contact;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectTechStack;
use App\Models\Skill;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (Profile::query()->exists()) {
            return;
        }

        $profile = Profile::create([
            'name' => 'Muhammad Ihsan Anwar',
            'job' => 'Mahasiswa & Pengembang Web',
            'email' => 'administrator@neoverse.my.id',
            'phone' => '',
            'location' => 'Kabupaten Asahan, Sumatera Utara',
            'bio' => 'Mahasiswa dan pengembang web yang tertarik pada teknologi, literasi digital, dan pengalaman pengguna yang modern.',
            'about' => 'Saya adalah pengembang web yang terbiasa membangun aplikasi responsif, aman, dan mudah digunakan. Saya menyukai Laravel, basis data terstruktur, dan pengembangan produk digital.',
            'avatar' => 'storage/portfolio/fotoprofil.png',
            'photo' => 'storage/portfolio/fotoprofil2.jpg',
        ]);

        foreach ([['S1', 'Universitas Sumatera Utara', '2023 - Sekarang'], ['SMA', 'SMA Negeri Asahan', 'Selesai']] as $index => [$level, $institution, $period]) {
            Education::create(['profile_id' => $profile->id, 'level' => $level, 'institution' => $institution, 'period' => $period, 'sort_order' => $index]);
        }
        foreach (['Laravel', 'PHP', 'JavaScript', 'HTML', 'CSS', 'MySQL', 'Bootstrap', 'Git'] as $index => $name) {
            Skill::create(['profile_id' => $profile->id, 'name' => $name, 'sort_order' => $index]);
        }
        foreach ([['Pengembangan Web', 'Neoverse', '2024 - Sekarang', 'Membangun dan memelihara aplikasi web.']] as $index => [$title, $organization, $period, $description]) {
            Experience::create(['profile_id' => $profile->id, 'title' => $title, 'organization' => $organization, 'period' => $period, 'description' => $description, 'sort_order' => $index]);
        }
        foreach ([['Profil Digital', 'Neoverse', '2025']] as $index => [$title, $issuer, $period]) {
            Achievement::create(['profile_id' => $profile->id, 'title' => $title, 'issuer' => $issuer, 'period' => $period, 'sort_order' => $index]);
        }

        Contact::create([
            'profile_id' => $profile->id,
            'email' => 'administrator@neoverse.my.id',
            'website' => 'https://neoverse.my.id',
            'address' => 'Kabupaten Asahan',
        ]);

        $projects = [
            ['KalKulator', 'Aplikasi kalkulator berbasis web', '', '', 'storage/portfolio/proyek2.png', ['HTML', 'CSS', 'JavaScript']],
            ['Lapak Gaming', 'Marketplace top up game', '', '', 'storage/portfolio/proyek6.png', ['PHP', 'Bootstrap', 'MySQL']],
            ['Visualisasi Rute Dijkstra', 'Visualisasi pencarian rute terpendek', '', '', 'storage/portfolio/foto_proyek_1780601530_6a21d2ba4b648.png', ['JavaScript', 'HTML', 'CSS']],
            ['Urbanhype', 'Toko fashion modern', '', '', 'storage/portfolio/foto_proyek_1770641360.png', ['PHP', 'CSS', 'MySQL']],
            ['Survei Kepuasan Masyarakat', 'Survei loket layanan publik', '', '', 'storage/portfolio/proyek1.png', ['PHP', 'JavaScript', 'MySQL']],
        ];

        foreach ($projects as $index => [$title, $description, $demoUrl, $githubUrl, $image, $techStacks]) {
            $project = Project::create([
                'title' => $title,
                'description' => $description,
                'demo_url' => $demoUrl ?: null,
                'github_url' => $githubUrl ?: null,
                'image' => $image,
                'sort_order' => $index,
                'is_featured' => $index === 0,
            ]);
            foreach ($techStacks as $techStack) {
                ProjectTechStack::create(['project_id' => $project->id, 'name' => $techStack]);
            }
        }
    }
}
