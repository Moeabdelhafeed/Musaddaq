<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the admin role
        $adminRole = Role::where('name', 'admin')->first();
        
        if (!$adminRole) {
            $this->command->error('Admin role not found. Please run RoleSeeder first.');
            return;
        }

        // Create admin user
        User::firstOrCreate(
            ['phone_number' => '962787140304'],
            [
                'name' => 'eyad',
                'name_ar' => 'اياد',
                'phone_number' => '962787140304',
                'password' => Hash::make('Admin@123#'),
                'role_id' => $adminRole->id,
                'phone_number_verified_at' => now(),
                'id_verified_at' => now(),
            ]
        );

        $this->command->info('Admin user created successfully!');
        $this->command->info('Phone: 962787140304');
        $this->command->info('Password: Admin@123#');
    }
}
