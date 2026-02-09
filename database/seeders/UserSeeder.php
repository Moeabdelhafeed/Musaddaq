<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the user role
        $userRole = Role::where('name', 'user')->first();

        if (!$userRole) {
            $this->command->error('User role not found. Please run RoleSeeder first.');
            return;
        }

        // Create first user
        User::firstOrCreate(
            ['phone_number' => '962796200286'],
            [
                'name' => 'MOHAMMAD AHMAD MOHAMMAD ABDELHAFEED',
                'name_ar' => 'محمد أحمد محمد عبد الحفيظ',
                'national_id' => '2001691117',
                'phone_number' => '962796200286',
                'password' => Hash::make('User@123#'),
                'role_id' => $userRole->id,
                'phone_number_verified_at' => Carbon::parse('2025-10-19T13:45:52.000000Z'),
                'id_verified_at' => Carbon::parse('2025-10-19T13:47:30.000000Z'),
                'created_at' => Carbon::parse('2025-10-19T13:44:05.000000Z'),
                'updated_at' => Carbon::parse('2025-10-19T13:47:30.000000Z'),
            ]
        );

        // Create second user
        User::firstOrCreate(
            ['phone_number' => '962795025517'],
            [
                'name' => 'ROWNAQ AL EMAN ABDEL RAZZAQ AHMAD ALHYARI',
                'name_ar' => 'رونق الايمان عبد الرزاق احمد الحياري',
                'national_id' => '2001483697',
                'phone_number' => '962795025517',
                'password' => Hash::make('User@123#'),
                'role_id' => $userRole->id,
                'phone_number_verified_at' => Carbon::parse('2025-10-19T13:45:22.000000Z'),
                'id_verified_at' => Carbon::parse('2025-10-19T13:50:11.000000Z'),
                'created_at' => Carbon::parse('2025-10-19T13:43:58.000000Z'),
                'updated_at' => Carbon::parse('2025-10-19T13:50:11.000000Z'),
            ]
        );

        $this->command->info('User seeders created successfully!');
        $this->command->info('First user - Phone: 962796200286, Password: User@123#');
        $this->command->info('Second user - Phone: 962795025517, Password: User@123#');
    }
}
