<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\About;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Contact;
use App\Models\Project;
use Illuminate\Support\Facades\Hash;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // Buat User
        $user = User::create([
            'name' => 'Safa Novitasari',
            'username' => 'sfanovitasari',
            'email' => 'SafaNovitasari2009@gmail.com',
            'password' => Hash::make('password123'),
            'photo_profile' => 'https://ui-avatars.com/api/?name=Safa+Novitasari&background=4F46E5&color=fff&size=150',
            'short_bio' => 'Web Developer | SMKN 4 Tasikmalaya'
        ]);

        // Buat About
        About::create([
            'user_id' => $user->id,
            'description' => 'Saya adalah siswa jurusan PPLG SMKN 4 Tasikmalaya yang bersemangat dalam pengembangan web.',
            'professional_vision' => 'Menjadi full-stack developer profesional.',
            'mission' => "1. Terus belajar\n2. Membangun aplikasi\n3. Berkolaborasi",
            'location' => 'Tasikmalaya, Indonesia',
            'date_of_birth' => '2009-01-15'
        ]);

        // Buat Skills
        $skills = [
            ['HTML5', 90, 'Frontend'],
            ['CSS3', 85, 'Frontend'],
            ['JavaScript', 75, 'Frontend'],
            ['PHP', 70, 'Backend'],
            ['Laravel', 65, 'Backend'],
            ['MySQL', 80, 'Database'],
        ];

        foreach ($skills as $skill) {
            Skill::create([
                'user_id' => $user->id,
                'skill_name' => $skill[0],
                'proficiency_level' => $skill[1],
                'category' => $skill[2]
            ]);
        }

        // Buat Experiences
        Experience::create([
            'user_id' => $user->id,
            'position_title' => 'Web Developer',
            'organization_name' => 'PT Teknologi Digital',
            'start_date' => '2023-01-01',
            'end_date' => null,
            'is_current' => true,
            'description' => 'Mengembangkan aplikasi web perusahaan menggunakan Laravel.'
        ]);

        Experience::create([
            'user_id' => $user->id,
            'position_title' => 'Intern Developer',
            'organization_name' => 'Startup Inovasi',
            'start_date' => '2021-06-01',
            'end_date' => '2022-12-31',
            'is_current' => false,
            'description' => 'Membantu pengembangan frontend menggunakan React.js.'
        ]);

        // Buat Contacts
        $contacts = [
            ['email', 'SafaNovitasari2009@gmail.com', true],
            ['phone', '08315996318', true],
            ['instagram', '@sfanvitasari', true],
        ];

        foreach ($contacts as $contact) {
            Contact::create([
                'user_id' => $user->id,
                'contact_type' => $contact[0],
                'contact_value' => $contact[1],
                'is_public' => $contact[2]
            ]);
        }

        // Buat Projects
        Project::create([
            'user_id' => $user->id,
            'project_title' => 'Aplikasi Kasir',
            'project_type' => 'Web Application',
            'client_name' => 'Toko Maju Jaya',
            'role' => 'Full Stack Developer',
            'start_date' => '2024-01-01',
            'end_date' => '2024-03-31',
            'is_ongoing' => false,
            'description' => 'Aplikasi kasir berbasis web dengan fitur manajemen produk dan transaksi.',
            'technologies' => 'PHP, Laravel, MySQL, Bootstrap',
            'project_url' => '#',
            'github_url' => '#',
            'thumbnail' => 'https://placehold.co/600x400/4F46E5/white?text=Aplikasi+Kasir'
        ]);

        $this->command->info('Data portfolio berhasil ditambahkan!');
    }
}