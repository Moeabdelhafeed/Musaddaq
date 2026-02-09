<?php

namespace Database\Seeders;

use App\Models\Neighborhood;
use App\Models\Plot;
use Illuminate\Database\Seeder;

class NeighborhoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get plots to assign neighborhoods to them
        $plots = Plot::all();

        if ($plots->isEmpty()) {
            $this->command->warn('No plots found. Please run PlotSeeder first.');
            return;
        }

        $neighborhoods = [
            // Plot A1 Neighborhoods
            [
                'name' => 'Al-Rashid',
                'name_ar' => 'الرشيد',
                'plot_name' => 'Plot A1',
                'village_name' => 'Al-Washash',
                'district_name' => 'Rusafa',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],
            [
                'name' => 'Al-Qahira',
                'name_ar' => 'القاهرة',
                'plot_name' => 'Plot A1',
                'village_name' => 'Al-Washash',
                'district_name' => 'Rusafa',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],

            // Plot A2 Neighborhoods
            [
                'name' => 'Al-Nidal',
                'name_ar' => 'النضال',
                'plot_name' => 'Plot A2',
                'village_name' => 'Al-Washash',
                'district_name' => 'Rusafa',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],

            // Plot B1 Neighborhoods
            [
                'name' => 'Al-Zawraa',
                'name_ar' => 'الزوراء',
                'plot_name' => 'Plot B1',
                'village_name' => 'Al-Qadisiyah',
                'district_name' => 'Rusafa',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],
            [
                'name' => 'Al-Kifah',
                'name_ar' => 'الكفاح',
                'plot_name' => 'Plot B1',
                'village_name' => 'Al-Qadisiyah',
                'district_name' => 'Rusafa',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],

            // Plot C1 Neighborhoods (Karkh)
            [
                'name' => 'Al-Adel',
                'name_ar' => 'العادل',
                'plot_name' => 'Plot C1',
                'village_name' => 'Al-Mansur',
                'district_name' => 'Karkh',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],
            [
                'name' => 'Al-Salam',
                'name_ar' => 'السلام',
                'plot_name' => 'Plot C1',
                'village_name' => 'Al-Mansur',
                'district_name' => 'Karkh',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],

            // Plot D1 Neighborhoods (Basra)
            [
                'name' => 'Al-Basrah Al-Qadimah',
                'name_ar' => 'البصرة القديمة',
                'plot_name' => 'Plot D1',
                'village_name' => 'Al-Ma\'qil',
                'district_name' => 'Basra Center',
                'governorate_name' => 'Basra',
                'status' => 1,
            ],
            [
                'name' => 'Al-Tanuma',
                'name_ar' => 'التنومة',
                'plot_name' => 'Plot D1',
                'village_name' => 'Al-Ma\'qil',
                'district_name' => 'Basra Center',
                'governorate_name' => 'Basra',
                'status' => 1,
            ],

            // Plot E1 Neighborhoods (Mosul)
            [
                'name' => 'Al-Sahwa',
                'name_ar' => 'الصحوة',
                'plot_name' => 'Plot E1',
                'village_name' => 'Al-Arabi',
                'district_name' => 'Mosul Center',
                'governorate_name' => 'Mosul',
                'status' => 1,
            ],
            [
                'name' => 'Al-Quds',
                'name_ar' => 'القدس',
                'plot_name' => 'Plot E1',
                'village_name' => 'Al-Arabi',
                'district_name' => 'Mosul Center',
                'governorate_name' => 'Mosul',
                'status' => 1,
            ],

            // Plot F1 Neighborhoods (Erbil)
            [
                'name' => 'Erbil Heights',
                'name_ar' => 'مرتفعات أربيل',
                'plot_name' => 'Plot F1',
                'village_name' => 'Kani Masi',
                'district_name' => 'Erbil Center',
                'governorate_name' => 'Erbil',
                'status' => 1,
            ],
            [
                'name' => 'Dream City',
                'name_ar' => 'مدينة الأحلام',
                'plot_name' => 'Plot F1',
                'village_name' => 'Kani Masi',
                'district_name' => 'Erbil Center',
                'governorate_name' => 'Erbil',
                'status' => 1,
            ],

            // Plot G1 Neighborhoods (Kirkuk)
            [
                'name' => 'Al-Taza',
                'name_ar' => 'التازة',
                'plot_name' => 'Plot G1',
                'village_name' => 'Taza Khurmatu',
                'district_name' => 'Kirkuk Center',
                'governorate_name' => 'Kirkuk',
                'status' => 1,
            ],
            [
                'name' => 'Al-Qadissiyah',
                'name_ar' => 'القادسية',
                'plot_name' => 'Plot G1',
                'village_name' => 'Taza Khurmatu',
                'district_name' => 'Kirkuk Center',
                'governorate_name' => 'Kirkuk',
                'status' => 1,
            ],

            // Plot H1 Neighborhoods (Najaf)
            [
                'name' => 'Al-Imam Ali',
                'name_ar' => 'الإمام علي',
                'plot_name' => 'Plot H1',
                'village_name' => 'Al-Zahra',
                'district_name' => 'Najaf Center',
                'governorate_name' => 'Najaf',
                'status' => 1,
            ],
            [
                'name' => 'Al-Haidariyah',
                'name_ar' => 'الهيدرية',
                'plot_name' => 'Plot H1',
                'village_name' => 'Al-Zahra',
                'district_name' => 'Najaf Center',
                'governorate_name' => 'Najaf',
                'status' => 1,
            ],

            // Plot I1 Neighborhoods (Karbala)
            [
                'name' => 'Al-Hussein',
                'name_ar' => 'الحسين',
                'plot_name' => 'Plot I1',
                'village_name' => 'Al-Hurr',
                'district_name' => 'Karbala Center',
                'governorate_name' => 'Karbala',
                'status' => 1,
            ],
            [
                'name' => 'Al-Abbas',
                'name_ar' => 'العباس',
                'plot_name' => 'Plot I1',
                'village_name' => 'Al-Hurr',
                'district_name' => 'Karbala Center',
                'governorate_name' => 'Karbala',
                'status' => 1,
            ],

            // Plot J1 Neighborhoods (Anbar)
            [
                'name' => 'Al-Anbar',
                'name_ar' => 'الأنبار',
                'plot_name' => 'Plot J1',
                'village_name' => 'Al-Khalidiyah',
                'district_name' => 'Ramadi',
                'governorate_name' => 'Anbar',
                'status' => 1,
            ],
            [
                'name' => 'Al-Jazeera',
                'name_ar' => 'الجزيرة',
                'plot_name' => 'Plot J1',
                'village_name' => 'Al-Khalidiyah',
                'district_name' => 'Ramadi',
                'governorate_name' => 'Anbar',
                'status' => 1,
            ],

            // Plot K1 Neighborhoods (Diyala)
            [
                'name' => 'Al-Baath',
                'name_ar' => 'البعث',
                'plot_name' => 'Plot K1',
                'village_name' => 'Al-Mahmudiyah',
                'district_name' => 'Baqubah',
                'governorate_name' => 'Diyala',
                'status' => 1,
            ],
            [
                'name' => 'Al-Nasr',
                'name_ar' => 'النصر',
                'plot_name' => 'Plot K1',
                'village_name' => 'Al-Mahmudiyah',
                'district_name' => 'Baqubah',
                'governorate_name' => 'Diyala',
                'status' => 1,
            ],

            // Test Neighborhoods (Inactive)
            [
                'name' => 'Test Neighborhood 1',
                'name_ar' => 'حي تجريبي 1',
                'plot_name' => 'Test Plot 1',
                'village_name' => 'Test Village 1',
                'district_name' => 'Test District 1',
                'governorate_name' => 'Development Test 1',
                'status' => 0,
            ],
            [
                'name' => 'Test Neighborhood 2',
                'name_ar' => 'حي تجريبي 2',
                'plot_name' => 'Test Plot 2',
                'village_name' => 'Test Village 2',
                'district_name' => 'Test District 2',
                'governorate_name' => 'Development Test 2',
                'status' => 0,
            ],
        ];

        $createdCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;

        foreach ($neighborhoods as $neighborhood) {
            // Find the plot by name
            $plot = $plots->where('name', $neighborhood['plot_name'])->first();

            if (!$plot) {
                $this->command->warn("Plot '{$neighborhood['plot_name']}' not found for neighborhood '{$neighborhood['name']}'. Skipping...");
                $skippedCount++;
                continue;
            }

            // Remove plot_name, village_name, district_name, and governorate_name from neighborhood data and add plot_id
            unset($neighborhood['plot_name'], $neighborhood['village_name'], $neighborhood['district_name'], $neighborhood['governorate_name']);
            $neighborhood['plot_id'] = $plot->id;

            // Check if neighborhood already exists
            $existing = Neighborhood::where('name', $neighborhood['name'])
                ->where('plot_id', $neighborhood['plot_id'])
                ->first();

            if ($existing) {
                $existing->update($neighborhood);
                $updatedCount++;
            } else {
                Neighborhood::create($neighborhood);
                $createdCount++;
            }
        }

        $this->command->info('Neighborhoods seeded successfully!');
        $this->command->info("New neighborhoods created: {$createdCount}");
        $this->command->info("Existing neighborhoods updated: {$updatedCount}");
        $this->command->info("Neighborhoods skipped: {$skippedCount}");
        $this->command->info("Total neighborhoods processed: " . ($createdCount + $updatedCount));

        // Display some statistics
        $activeCount = Neighborhood::where('status', 1)->count();
        $inactiveCount = Neighborhood::where('status', 0)->count();

        $this->command->info("Active neighborhoods: {$activeCount}");
        $this->command->info("Inactive neighborhoods: {$inactiveCount}");
    }
}
