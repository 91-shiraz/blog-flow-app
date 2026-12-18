<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Sarah Johnson', 'email' => 'sarah@blogflow.com', 'avatar' => 'https://ui-avatars.com/api/?name=Sarah+Johnson&background=06b6d4&color=fff&size=128'],
            ['name' => 'Mike Chen', 'email' => 'mike@blogflow.com', 'avatar' => 'https://ui-avatars.com/api/?name=Mike+Chen&background=f59e0b&color=fff&size=128'],
            ['name' => 'Demo User', 'email' => 'user@blogflow.com', 'avatar' => 'https://ui-avatars.com/api/?name=Demo+User&background=10b981&color=fff&size=128'],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'avatar' => $data['avatar'],
                    'password' => Hash::make('user123'),
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles(['user']);
        }
    }
}
