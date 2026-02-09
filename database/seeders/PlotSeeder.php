<?php

namespace Database\Seeders;

use App\Models\Plot;
use App\Models\Village;
use Illuminate\Database\Seeder;

class PlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get villages to assign plots to them
        $villages = Village::all();

        if ($villages->isEmpty()) {
            $this->command->warn('No villages found. Please run VillageSeeder first.');
            return;
        }

        $plots = [
            // Al-Washash Village Plots
            [
                'name' => 'Plot A1',
                'name_ar' => 'قطعة أ1',
                'village_name' => 'Al-Washash',
                'district_name' => 'Rusafa',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],
            [
                'name' => 'Plot A2',
                'name_ar' => 'قطعة أ2',
                'village_name' => 'Al-Washash',
                'district_name' => 'Rusafa',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],
            [
                'name' => 'Plot A3',
                'name_ar' => 'قطعة أ3',
                'village_name' => 'Al-Washash',
                'district_name' => 'Rusafa',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],

            // Al-Qadisiyah Village Plots
            [
                'name' => 'Plot B1',
                'name_ar' => 'قطعة ب1',
                'village_name' => 'Al-Qadisiyah',
                'district_name' => 'Rusafa',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],
            [
                'name' => 'Plot B2',
                'name_ar' => 'قطعة ب2',
                'village_name' => 'Al-Qadisiyah',
                'district_name' => 'Rusafa',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],

            // Al-Mansur Village Plots
            [
                'name' => 'Plot C1',
                'name_ar' => 'قطعة ج1',
                'village_name' => 'Al-Mansur',
                'district_name' => 'Karkh',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],
            [
                'name' => 'Plot C2',
                'name_ar' => 'قطعة ج2',
                'village_name' => 'Al-Mansur',
                'district_name' => 'Karkh',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],

            // Al-Ma'qil Village Plots (Basra)
            [
                'name' => 'Plot D1',
                'name_ar' => 'قطعة د1',
                'village_name' => 'Al-Ma\'qil',
                'district_name' => 'Basra Center',
                'governorate_name' => 'Basra',
                'status' => 1,
            ],
            [
                'name' => 'Plot D2',
                'name_ar' => 'قطعة د2',
                'village_name' => 'Al-Ma\'qil',
                'district_name' => 'Basra Center',
                'governorate_name' => 'Basra',
                'status' => 1,
            ],

            // Al-Arabi Village Plots (Mosul)
            [
                'name' => 'Plot E1',
                'name_ar' => 'قطعة هـ1',
                'village_name' => 'Al-Arabi',
                'district_name' => 'Mosul Center',
                'governorate_name' => 'Mosul',
                'status' => 1,
            ],
            [
                'name' => 'Plot E2',
                'name_ar' => 'قطعة هـ2',
                'village_name' => 'Al-Arabi',
                'district_name' => 'Mosul Center',
                'governorate_name' => 'Mosul',
                'status' => 1,
            ],

            // Kani Masi Village Plots (Erbil)
            [
                'name' => 'Plot F1',
                'name_ar' => 'قطعة و1',
                'village_name' => 'Kani Masi',
                'district_name' => 'Erbil Center',
                'governorate_name' => 'Erbil',
                'status' => 1,
            ],
            [
                'name' => 'Plot F2',
                'name_ar' => 'قطعة و2',
                'village_name' => 'Kani Masi',
                'district_name' => 'Erbil Center',
                'governorate_name' => 'Erbil',
                'status' => 1,
            ],

            // Taza Khurmatu Village Plots (Kirkuk)
            [
                'name' => 'Plot G1',
                'name_ar' => 'قطعة ز1',
                'village_name' => 'Taza Khurmatu',
                'district_name' => 'Kirkuk Center',
                'governorate_name' => 'Kirkuk',
                'status' => 1,
            ],
            [
                'name' => 'Plot G2',
                'name_ar' => 'قطعة ز2',
                'village_name' => 'Taza Khurmatu',
                'district_name' => 'Kirkuk Center',
                'governorate_name' => 'Kirkuk',
                'status' => 1,
            ],

            // Al-Zahra Village Plots (Najaf)
            [
                'name' => 'Plot H1',
                'name_ar' => 'قطعة ح1',
                'village_name' => 'Al-Zahra',
                'district_name' => 'Najaf Center',
                'governorate_name' => 'Najaf',
                'status' => 1,
            ],
            [
                'name' => 'Plot H2',
                'name_ar' => 'قطعة ح2',
                'village_name' => 'Al-Zahra',
                'district_name' => 'Najaf Center',
                'governorate_name' => 'Najaf',
                'status' => 1,
            ],

            // Al-Hurr Village Plots (Karbala)
            [
                'name' => 'Plot I1',
                'name_ar' => 'قطعة ط1',
                'village_name' => 'Al-Hurr',
                'district_name' => 'Karbala Center',
                'governorate_name' => 'Karbala',
                'status' => 1,
            ],
            [
                'name' => 'Plot I2',
                'name_ar' => 'قطعة ط2',
                'village_name' => 'Al-Hurr',
                'district_name' => 'Karbala Center',
                'governorate_name' => 'Karbala',
                'status' => 1,
            ],

            // Al-Khalidiyah Village Plots (Anbar)
            [
                'name' => 'Plot J1',
                'name_ar' => 'قطعة ي1',
                'village_name' => 'Al-Khalidiyah',
                'district_name' => 'Ramadi',
                'governorate_name' => 'Anbar',
                'status' => 1,
            ],
            [
                'name' => 'Plot J2',
                'name_ar' => 'قطعة ي2',
                'village_name' => 'Al-Khalidiyah',
                'district_name' => 'Ramadi',
                'governorate_name' => 'Anbar',
                'status' => 1,
            ],

            // Al-Mahmudiyah Village Plots (Diyala)
            [
                'name' => 'Plot K1',
                'name_ar' => 'قطعة ك1',
                'village_name' => 'Al-Mahmudiyah',
                'district_name' => 'Baqubah',
                'governorate_name' => 'Diyala',
                'status' => 1,
            ],
            [
                'name' => 'Plot K2',
                'name_ar' => 'قطعة ك2',
                'village_name' => 'Al-Mahmudiyah',
                'district_name' => 'Baqubah',
                'governorate_name' => 'Diyala',
                'status' => 1,
            ],

            // Test Plots (Inactive)
            [
                'name' => 'Test Plot 1',
                'name_ar' => 'قطعة تجريبية 1',
                'village_name' => 'Test Village 1',
                'district_name' => 'Test District 1',
                'governorate_name' => 'Development Test 1',
                'status' => 0,
            ],
            [
                'name' => 'Test Plot 2',
                'name_ar' => 'قطعة تجريبية 2',
                'village_name' => 'Test Village 2',
                'district_name' => 'Test District 2',
                'governorate_name' => 'Development Test 2',
                'status' => 0,
            ],
        ];

        $createdCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;

        foreach ($plots as $plot) {
            // Find the village by name
            $village = $villages->where('name', $plot['village_name'])->first();

            if (!$village) {
                $this->command->warn("Village '{$plot['village_name']}' not found for plot '{$plot['name']}'. Skipping...");
                $skippedCount++;
                continue;
            }

            // Remove village_name, district_name, and governorate_name from plot data and add village_id
            unset($plot['village_name'], $plot['district_name'], $plot['governorate_name']);
            $plot['village_id'] = $village->id;

            // Check if plot already exists
            $existing = Plot::where('name', $plot['name'])
                ->where('village_id', $plot['village_id'])
                ->first();

            if ($existing) {
                $existing->update($plot);
                $updatedCount++;
            } else {
                Plot::create($plot);
                $createdCount++;
            }
        }

        $this->command->info('Plots seeded successfully!');
        $this->command->info("New plots created: {$createdCount}");
        $this->command->info("Existing plots updated: {$updatedCount}");
        $this->command->info("Plots skipped: {$skippedCount}");
        $this->command->info("Total plots processed: " . ($createdCount + $updatedCount));

        // Display some statistics
        $activeCount = Plot::where('status', 1)->count();
        $inactiveCount = Plot::where('status', 0)->count();

        $this->command->info("Active plots: {$activeCount}");
        $this->command->info("Inactive plots: {$inactiveCount}");
    }
}
