<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@smasaddaraen.sch.id'],
            [
                'name' => 'Kepala Sekolah / Ketua Yayasan',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'operator@smasaddaraen.sch.id'],
            [
                'name' => 'Staf TU / Panitia PPDB',
                'password' => Hash::make('password123'),
                'role' => 'operator',
            ]
        );
    }
}
