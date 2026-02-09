<?php

namespace Database\Seeders;

use App\Models\AssetType;
use Illuminate\Database\Seeder;

class AssetTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $assetTypes = [
            [
                'name' => 'Residential House',
                'name_ar' => 'منزل سكني',
                'status' => 1,
            ],
            [
                'name' => 'Apartment',
                'name_ar' => 'شقة',
                'status' => 1,
            ],
            [
                'name' => 'Villa',
                'name_ar' => 'فيلا',
                'status' => 1,
            ],
            [
                'name' => 'Commercial Building',
                'name_ar' => 'مبنى تجاري',
                'status' => 1,
            ],
            [
                'name' => 'Office Space',
                'name_ar' => 'مكتب',
                'status' => 1,
            ],
            [
                'name' => 'Warehouse',
                'name_ar' => 'مستودع',
                'status' => 1,
            ],
            [
                'name' => 'Shop',
                'name_ar' => 'محل',
                'status' => 1,
            ],
            [
                'name' => 'Land',
                'name_ar' => 'أرض',
                'status' => 1,
            ],
            [
                'name' => 'Agricultural Land',
                'name_ar' => 'أرض زراعية',
                'status' => 1,
            ],
            [
                'name' => 'Industrial Building',
                'name_ar' => 'مبنى صناعي',
                'status' => 1,
            ],
            [
                'name' => 'Hotel',
                'name_ar' => 'فندق',
                'status' => 1,
            ],
            [
                'name' => 'Restaurant',
                'name_ar' => 'مطعم',
                'status' => 1,
            ],
            [
                'name' => 'School',
                'name_ar' => 'مدرسة',
                'status' => 1,
            ],
            [
                'name' => 'Hospital',
                'name_ar' => 'مستشفى',
                'status' => 1,
            ],
            [
                'name' => 'Mosque',
                'name_ar' => 'مسجد',
                'status' => 1,
            ],
            [
                'name' => 'Government Building',
                'name_ar' => 'مبنى حكومي',
                'status' => 1,
            ],
            [
                'name' => 'Parking Lot',
                'name_ar' => 'موقف سيارات',
                'status' => 1,
            ],
            [
                'name' => 'Farm',
                'name_ar' => 'مزرعة',
                'status' => 1,
            ],
            [
                'name' => 'Gas Station',
                'name_ar' => 'محطة وقود',
                'status' => 1,
            ],
            [
                'name' => 'Shopping Mall',
                'name_ar' => 'مركز تجاري',
                'status' => 1,
            ],
            // Inactive/Test Asset Types
            [
                'name' => 'Test Asset Type',
                'name_ar' => 'نوع أصل تجريبي',
                'status' => 0,
            ],
            [
                'name' => 'Development Property',
                'name_ar' => 'عقار تحت التطوير',
                'status' => 0,
            ],
        ];

        $createdCount = 0;
        $updatedCount = 0;

        foreach ($assetTypes as $assetType) {
            // Check if asset type already exists
            $existing = AssetType::where('name', $assetType['name'])->first();

            if ($existing) {
                $existing->update($assetType);
                $updatedCount++;
            } else {
                AssetType::create($assetType);
                $createdCount++;
            }
        }

        $this->command->info('Asset types seeded successfully!');
        $this->command->info("New asset types created: {$createdCount}");
        $this->command->info("Existing asset types updated: {$updatedCount}");
        $this->command->info("Total asset types processed: " . ($createdCount + $updatedCount));

        // Display some statistics
        $activeCount = AssetType::where('status', 1)->count();
        $inactiveCount = AssetType::where('status', 0)->count();

        $this->command->info("Active asset types: {$activeCount}");
        $this->command->info("Inactive asset types: {$inactiveCount}");
    }
}
