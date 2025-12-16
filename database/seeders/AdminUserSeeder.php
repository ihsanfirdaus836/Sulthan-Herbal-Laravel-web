<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah admin sudah ada
        $adminExists = User::where('email', 'admin@sulthanherbal.com')->exists();

        if (!$adminExists) {
            User::create([
                'username' => 'Admin Sulthan Herbal',
                'email' => 'admin@sulthanherbal.com',
                'password' => Hash::make('otan1234'), 
                'is_admin' => true,
                'email_verified_at' => now(),
            ]);

            $this->command->info('Admin user created successfully!');
            $this->command->info('Email: admin@sulthanherbal.com');
            $this->command->info(' Password: admin123');
        } else {
            $this->command->warn(' Admin user already exists, skipping...');
        }
    }
}
