<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = Role::pluck('id', 'slug');

        $users = [
            [
                'role_id' => $roles['admin'],
                'name' => 'Admin',
                'username' => 'admin_ipk',
                'email' => 'admin@ipk.test',
                'phone' => '628123456789',
                'password' => Hash::make('IPK123'),
            ],
            [
                'role_id' => $roles['kasir'],
                'name' => 'Muhammad Aulia Tsaqif',
                'username' => 'kasir_aul',
                'email' => 'aultsaqif@ipk.test',
                'phone' => '628123456789',
                'password' => Hash::make('IPK123'),
            ],
            [
                'role_id' => $roles['dapur'],
                'name' => 'Aqlmal',
                'username' => 'dapur_aqmal',
                'email' => 'aqmal@ipk.test',
                'phone' => '628123456789',
                'password' => Hash::make('IPK123'),
            ],
            [
                'role_id' => $roles['pembeli'],
                'name' => 'Raihan Nur Insan',
                'username' => 'pembeli_Raihan',
                'email' => 'raihannisn@ipk.test',
                'phone' => '628123456789',
                'password' => Hash::make('IPK123'),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                array_merge($user, [
                    'email_verified_at' => now(),
                    'is_active' => true,
                ])
            );
        }
    }
}
