<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Village;
use Illuminate\Database\Seeder;

class VillageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get districts to assign villages to them
        $districts = District::all();

        if ($districts->isEmpty()) {
            $this->command->warn('No districts found. Please run DistrictSeeder first.');
            return;
        }

        $villages = [
            // Baghdad - Rusafa District Villages
            [
                'name' => 'Al-Washash',
                'name_ar' => 'الوشاش',
                'district_name' => 'Rusafa',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],
            [
                'name' => 'Al-Qadisiyah',
                'name_ar' => 'القادسية',
                'district_name' => 'Rusafa',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],
            [
                'name' => 'Al-Jadriyah',
                'name_ar' => 'الجادرية',
                'district_name' => 'Rusafa',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],

            // Baghdad - Karkh District Villages
            [
                'name' => 'Al-Mansur',
                'name_ar' => 'المنصور',
                'district_name' => 'Karkh',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],
            [
                'name' => 'Al-Yarmouk',
                'name_ar' => 'اليرموك',
                'district_name' => 'Karkh',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],

            // Basra - Basra Center Villages
            [
                'name' => 'Al-Ma\'qil',
                'name_ar' => 'المعقل',
                'district_name' => 'Basra Center',
                'governorate_name' => 'Basra',
                'status' => 1,
            ],
            [
                'name' => 'Al-Jubaila',
                'name_ar' => 'الجبيلة',
                'district_name' => 'Basra Center',
                'governorate_name' => 'Basra',
                'status' => 1,
            ],

            // Mosul - Mosul Center Villages
            [
                'name' => 'Al-Arabi',
                'name_ar' => 'العربي',
                'district_name' => 'Mosul Center',
                'governorate_name' => 'Mosul',
                'status' => 1,
            ],
            [
                'name' => 'Al-Shura',
                'name_ar' => 'الشورى',
                'district_name' => 'Mosul Center',
                'governorate_name' => 'Mosul',
                'status' => 1,
            ],

            // Erbil - Erbil Center Villages
            [
                'name' => 'Kani Masi',
                'name_ar' => 'كاني ماسي',
                'district_name' => 'Erbil Center',
                'governorate_name' => 'Erbil',
                'status' => 1,
            ],
            [
                'name' => 'Zanko',
                'name_ar' => 'زانكو',
                'district_name' => 'Erbil Center',
                'governorate_name' => 'Erbil',
                'status' => 1,
            ],

            // Kirkuk - Kirkuk Center Villages
            [
                'name' => 'Taza Khurmatu',
                'name_ar' => 'تازة خورماتو',
                'district_name' => 'Kirkuk Center',
                'governorate_name' => 'Kirkuk',
                'status' => 1,
            ],
            [
                'name' => 'Laylan',
                'name_ar' => 'ليلان',
                'district_name' => 'Kirkuk Center',
                'governorate_name' => 'Kirkuk',
                'status' => 1,
            ],

            // Najaf - Najaf Center Villages
            [
                'name' => 'Al-Zahra',
                'name_ar' => 'الزهراء',
                'district_name' => 'Najaf Center',
                'governorate_name' => 'Najaf',
                'status' => 1,
            ],
            [
                'name' => 'Al-Ghafar',
                'name_ar' => 'الغفار',
                'district_name' => 'Najaf Center',
                'governorate_name' => 'Najaf',
                'status' => 1,
            ],

            // Karbala - Karbala Center Villages
            [
                'name' => 'Al-Hurr',
                'name_ar' => 'الحر',
                'district_name' => 'Karbala Center',
                'governorate_name' => 'Karbala',
                'status' => 1,
            ],
            [
                'name' => 'Al-Najaf al-Ashraf',
                'name_ar' => 'النجف الأشرف',
                'district_name' => 'Karbala Center',
                'governorate_name' => 'Karbala',
                'status' => 1,
            ],

            // Anbar - Ramadi Villages
            [
                'name' => 'Al-Khalidiyah',
                'name_ar' => 'الخالدية',
                'district_name' => 'Ramadi',
                'governorate_name' => 'Anbar',
                'status' => 1,
            ],
            [
                'name' => 'Al-Saqlawiyah',
                'name_ar' => 'السقلاوية',
                'district_name' => 'Ramadi',
                'governorate_name' => 'Anbar',
                'status' => 1,
            ],

            // Diyala - Baqubah Villages
            [
                'name' => 'Al-Mahmudiyah',
                'name_ar' => 'المحمودية',
                'district_name' => 'Baqubah',
                'governorate_name' => 'Diyala',
                'status' => 1,
            ],
            [
                'name' => 'Al-Musayyib',
                'name_ar' => 'المسيب',
                'district_name' => 'Baqubah',
                'governorate_name' => 'Diyala',
                'status' => 1,
            ],

            // Test Villages (Inactive)
            [
                'name' => 'Test Village 1',
                'name_ar' => 'قرية تجريبية 1',
                'district_name' => 'Test District 1',
                'governorate_name' => 'Development Test 1',
                'status' => 0,
            ],
            [
                'name' => 'Test Village 2',
                'name_ar' => 'قرية تجريبية 2',
                'district_name' => 'Test District 2',
                'governorate_name' => 'Development Test 2',
                'status' => 0,
            ],
        ];

        $createdCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;

        foreach ($villages as $village) {
            // Find the district by name and governorate
            $district = $districts->where('name', $village['district_name'])->first();

            if (!$district) {
                $this->command->warn("District '{$village['district_name']}' not found for village '{$village['name']}'. Skipping...");
                $skippedCount++;
                continue;
            }

            // Remove district_name and governorate_name from village data and add district_id
            unset($village['district_name'], $village['governorate_name']);
            $village['district_id'] = $district->id;

            // Check if village already exists
            $existing = Village::where('name', $village['name'])
                ->where('district_id', $village['district_id'])
                ->first();

            if ($existing) {
                $existing->update($village);
                $updatedCount++;
            } else {
                Village::create($village);
                $createdCount++;
            }
        }

        $this->command->info('Villages seeded successfully!');
        $this->command->info("New villages created: {$createdCount}");
        $this->command->info("Existing villages updated: {$updatedCount}");
        $this->command->info("Villages skipped: {$skippedCount}");
        $this->command->info("Total villages processed: " . ($createdCount + $updatedCount));

        // Display some statistics
        $activeCount = Village::where('status', 1)->count();
        $inactiveCount = Village::where('status', 0)->count();

        $this->command->info("Active villages: {$activeCount}");
        $this->command->info("Inactive villages: {$inactiveCount}");
    }
}
