<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Role::findOrCreate('admin', 'web');
        Role::findOrCreate('user', 'web');

        $admin = User::updateOrCreate(
            ['email' => 'admin@blogflow.com'],
            [
                'name' => 'BlogFlow Admin',
                'password' => Hash::make('admin123'),
                'avatar' => 'https://ui-avatars.com/api/?name=Admin+User&background=7c3aed&color=fff&size=128',
                'email_verified_at' => now(),
            ]
        );

        $admin->syncRoles(['admin']);
    }
}
