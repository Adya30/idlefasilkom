<?php

namespace Database\Seeders;

use App\Ormawa;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            ['himasif', 'himasif@ilkom.com', 'Himasif', 'himasif123', 'assets/admin/img/profile/himasif.png'],
            ['himatif', 'himatif@ilkom.com', 'Himatif', 'himatif321', 'assets/admin/img/profile/himatif.png'],
            ['laos', 'laos@ilkom.com', 'Laos', 'laos123', 'assets/admin/img/profile/laos.png'],
            ['HMIF', 'hmif@ilkom.com', 'HMIF', 'hmif1234', 'assets/admin/img/profile/hmif.png'],
        ];

        foreach ($users as [$name, $email, $ormawa, $password, $profilePict]) {
            $idOrmawa = Ormawa::where('nama_ormawa', $ormawa)->value('id');

            if (!$idOrmawa) {
                continue;
            }

            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'id_ormawa' => $idOrmawa,
                    'password' => Hash::make($password),
                    'profile_pict' => $profilePict,
                ]
            );
        }
    }
}
