<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LmsSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mit.id'],
            [
                'name' => 'Admin Instruktur MIT',
                'username' => 'admin',
                'role' => 'admin',
                'phone' => '081234567890',
                'institution' => 'PT. Teknologi Multi Sistem',
                'interest' => 'AI, Fullstack Engineering & Kurikulum',
                'bio' => 'Instruktur dan pengelola kurikulum pelatihan bimbingan teknologi MIT.',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'pembimbing@mit.id'],
            [
                'name' => 'Pembimbing Pelatihan MIT',
                'username' => 'pembimbing',
                'role' => 'pembimbing',
                'phone' => '081355556666',
                'institution' => 'PT. Teknologi Multi Sistem',
                'interest' => 'Web Engineering, AI & Bimbingan Teknologi',
                'bio' => 'Pembimbing program pelatihan dan bootcamp MIT.',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'peserta@mit.id'],
            [
                'name' => 'Peserta Pelatihan MIT',
                'username' => 'peserta',
                'role' => 'peserta',
                'phone' => '089876543210',
                'institution' => 'SMKN 1 Ciamis',
                'interest' => 'Artificial Intelligence & Web Development',
                'bio' => 'Peserta program bimbingan teknologi dan bootcamp MIT.',
                'password' => Hash::make('password'),
            ]
        );
    }
}
