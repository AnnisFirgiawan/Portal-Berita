<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Berita;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Roles
        $adminRole = Role::create([
            'role_name' => 'Admin',
            'description' => 'Administrator dengan akses penuh'
        ]);

        $editorRole = Role::create([
            'role_name' => 'Editor',
            'description' => 'Editor berita'
        ]);

        $validatorRole = Role::create([
            'role_name' => 'Validator',
            'description' => 'Validator berita'
        ]);

        // Create Users
        $admin = User::create([
            'name' => 'Admin Portal',
            'email' => 'admin@portal.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $admin->roles()->attach($adminRole->id);

        $editor = User::create([
            'name' => 'Editor Berita',
            'email' => 'editor@portal.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $editor->roles()->attach($editorRole->id);

        $validator = User::create([
            'name' => 'Validator Berita',
            'email' => 'validator@portal.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $validator->roles()->attach($validatorRole->id);

        // Create Sample News
        Berita::create([
            'user_id' => $editor->id,
            'validator_id' => $validator->id,
            'judul_berita' => 'Berita Pertama di Portal',
            'isi_berita' => 'Ini adalah isi berita pertama yang dipublikasikan di portal berita kami.',
            'kategori' => 'Teknologi',
            'hashtags' => '#teknologi #portal #berita',
            'viewed' => 150,
            'tanggal_publikasi' => now(),
            'status' => 2,
        ]);

        Berita::create([
            'user_id' => $editor->id,
            'judul_berita' => 'Berita Menunggu Validasi',
            'isi_berita' => 'Berita ini masih menunggu untuk divalidasi oleh validator.',
            'kategori' => 'Olahraga',
            'hashtags' => '#olahraga #berita',
            'viewed' => 0,
            'status' => 1,
        ]);

        for ($i = 1; $i <= 10; $i++) {
            Berita::create([
                'user_id' => $editor->id,
                'validator_id' => $validator->id,
                'judul_berita' => "Berita Sample {$i}",
                'isi_berita' => "Ini adalah isi berita sample nomor {$i}. Lorem ipsum dolor sit amet, consectetur adipiscing elit.",
                'kategori' => ['Teknologi', 'Olahraga', 'Politik', 'Ekonomi', 'Hiburan'][array_rand(['Teknologi', 'Olahraga', 'Politik', 'Ekonomi', 'Hiburan'])],
                'hashtags' => '#sample #berita #test',
                'viewed' => rand(10, 500),
                'tanggal_publikasi' => now()->subDays(rand(1, 30)),
                'status' => 2,
            ]);
        }
    }
}