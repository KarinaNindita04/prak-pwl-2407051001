<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\UserModel;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $kelasA = Kelas::where('nama_kelas', 'A')->first()->id;
        $kelasB = Kelas::where('nama_kelas', 'B')->first()->id;

        // 👨‍🏫 DOSEN
        $dosen = UserModel::firstOrCreate([
            'email' => 'dosen@gmail.com'
        ], [
            'name' => 'DosenIlkomp',
            'npm' => '1234567890',
            'kelas_id' => $kelasB,
            'password' => Hash::make('password123'),
        ]);

        $dosen->assignRole('dosen');

        // 👨‍🎓 MAHASISWA
        $mahasiswa = UserModel::firstOrCreate([
            'email' => 'mahasiswa@gmail.com'
        ], [
            'name' => 'MahasiswaIlkomp',
            'npm' => '1234567891',
            'kelas_id' => $kelasA,
            'password' => Hash::make('password123'),
        ]);

        // 👥 USER TAMBAHAN
        $users = [
            ['name' => 'Fikri',  'npm' => '2317051061', 'kelas_id' => $kelasA],
            ['name' => 'Ilham',  'npm' => '2317051071', 'kelas_id' => $kelasA],
            ['name' => 'David',  'npm' => '2217051120', 'kelas_id' => $kelasB],
            ['name' => 'Rofiq',  'npm' => '2217051098', 'kelas_id' => $kelasB],
            ['name' => 'Rosida', 'npm' => '2407051011', 'kelas_id' => $kelasA],
            ['name' => 'Qorina', 'npm' => '2407051028', 'kelas_id' => $kelasB],
            ['name' => 'Zulfa',  'npm' => '2407051010', 'kelas_id' => $kelasA],
            ['name' => 'Adelia', 'npm' => '2407051024', 'kelas_id' => $kelasB],
        ];

        foreach ($users as $user) {
            UserModel::create([
                ...$user,
                'email' => strtolower($user['name']) . '@gmail.com',
                'password' => Hash::make('password123'),
            ]);
        }
    }
}