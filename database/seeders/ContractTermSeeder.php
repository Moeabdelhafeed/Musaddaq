<?php

namespace Database\Seeders;

use App\Models\AssetType;
use App\Models\ContractTerm;
use Illuminate\Database\Seeder;

class ContractTermSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get asset type IDs for association
        $assetTypeIds = [
            'Residential House' => AssetType::where('name', 'Residential House')->first()?->id,
            'Apartment' => AssetType::where('name', 'Apartment')->first()?->id,
            'Villa' => AssetType::where('name', 'Villa')->first()?->id,
            'Commercial Building' => AssetType::where('name', 'Commercial Building')->first()?->id,
            'Office Space' => AssetType::where('name', 'Office Space')->first()?->id,
            'Warehouse' => AssetType::where('name', 'Warehouse')->first()?->id,
            'Shop' => AssetType::where('name', 'Shop')->first()?->id,
            'Agricultural Land' => AssetType::where('name', 'Agricultural Land')->first()?->id,
            'Industrial Building' => AssetType::where('name', 'Industrial Building')->first()?->id,
            'Hotel' => AssetType::where('name', 'Hotel')->first()?->id,
            'Parking Lot' => AssetType::where('name', 'Parking Lot')->first()?->id,
            'Government Building' => AssetType::where('name', 'Government Building')->first()?->id,
        ];

        $contractTerms = [
            [
                'name' => 'Standard Rental Agreement',
                'name_ar' => 'عقد إيجار قياسي',
                'description' => 'Standard rental agreement for residential and commercial properties',
                'description_ar' => 'عقد إيجار قياسي للعقارات السكنية والتجارية',
                'asset_type_id' => $assetTypeIds['Residential House'],
                'status' => 1,
            ],
            [
                'name' => 'Commercial Lease Agreement',
                'name_ar' => 'عقد إيجار تجاري',
                'description' => 'Lease agreement specifically for commercial properties and businesses',
                'description_ar' => 'عقد إيجار مخصص للعقارات التجارية والأعمال التجارية',
                'asset_type_id' => $assetTypeIds['Commercial Building'],
                'status' => 1,
            ],
            [
                'name' => 'Residential Lease Agreement',
                'name_ar' => 'عقد إيجار سكني',
                'description' => 'Lease agreement for residential properties and housing',
                'description_ar' => 'عقد إيجار للعقارات السكنية والمساكن',
                'asset_type_id' => $assetTypeIds['Apartment'],
                'status' => 1,
            ],
            [
                'name' => 'Short-term Rental Agreement',
                'name_ar' => 'عقد إيجار قصير الأجل',
                'description' => 'Rental agreement for short-term leases (less than 1 year)',
                'description_ar' => 'عقد إيجار للإيجارات قصيرة الأجل (أقل من سنة)',
                'asset_type_id' => $assetTypeIds['Residential House'],
                'status' => 1,
            ],
            [
                'name' => 'Long-term Lease Agreement',
                'name_ar' => 'عقد إيجار طويل الأجل',
                'description' => 'Lease agreement for long-term commitments (more than 5 years)',
                'description_ar' => 'عقد إيجار للالتزامات طويلة الأجل (أكثر من 5 سنوات)',
                'asset_type_id' => $assetTypeIds['Villa'],
                'status' => 1,
            ],
            [
                'name' => 'Agricultural Land Lease',
                'name_ar' => 'عقد إيجار أرض زراعية',
                'description' => 'Lease agreement specifically for agricultural land and farming',
                'description_ar' => 'عقد إيجار مخصص للأراضي الزراعية والزراعة',
                'asset_type_id' => $assetTypeIds['Agricultural Land'],
                'status' => 1,
            ],
            [
                'name' => 'Industrial Property Lease',
                'name_ar' => 'عقد إيجار عقار صناعي',
                'description' => 'Lease agreement for industrial properties and manufacturing facilities',
                'description_ar' => 'عقد إيجار للعقارات الصناعية ومنشآت التصنيع',
                'asset_type_id' => $assetTypeIds['Industrial Building'],
                'status' => 1,
            ],
            [
                'name' => 'Office Space Lease',
                'name_ar' => 'عقد إيجار مكاتب',
                'description' => 'Lease agreement for office spaces and administrative buildings',
                'description_ar' => 'عقد إيجار للمكاتب والمباني الإدارية',
                'asset_type_id' => $assetTypeIds['Office Space'],
                'status' => 1,
            ],
            [
                'name' => 'Retail Shop Lease',
                'name_ar' => 'عقد إيجار محل تجاري',
                'description' => 'Lease agreement for retail shops and commercial storefronts',
                'description_ar' => 'عقد إيجار للمحلات التجارية والواجهات التجارية',
                'asset_type_id' => $assetTypeIds['Shop'],
                'status' => 1,
            ],
            [
                'name' => 'Warehouse Lease Agreement',
                'name_ar' => 'عقد إيجار مستودع',
                'description' => 'Lease agreement for warehouses and storage facilities',
                'description_ar' => 'عقد إيجار للمستودعات ومنشآت التخزين',
                'asset_type_id' => $assetTypeIds['Warehouse'],
                'status' => 1,
            ],
            [
                'name' => 'Hotel Management Agreement',
                'name_ar' => 'عقد إدارة فندق',
                'description' => 'Management agreement for hotel properties and hospitality services',
                'description_ar' => 'عقد إدارة للعقارات الفندقية وخدمات الضيافة',
                'asset_type_id' => $assetTypeIds['Hotel'],
                'status' => 1,
            ],
            [
                'name' => 'Parking Lot Lease',
                'name_ar' => 'عقد إيجار موقف سيارات',
                'description' => 'Lease agreement for parking lots and vehicle storage',
                'description_ar' => 'عقد إيجار لمواقف السيارات وتخزين المركبات',
                'asset_type_id' => $assetTypeIds['Parking Lot'],
                'status' => 1,
            ],
            [
                'name' => 'Seasonal Rental Agreement',
                'name_ar' => 'عقد إيجار موسمي',
                'description' => 'Rental agreement for seasonal or temporary use of properties',
                'description_ar' => 'عقد إيجار للاستخدام الموسمي أو المؤقت للعقارات',
                'asset_type_id' => $assetTypeIds['Residential House'],
                'status' => 1,
            ],
            [
                'name' => 'Sublease Agreement',
                'name_ar' => 'عقد إيجار فرعي',
                'description' => 'Agreement for subleasing property that is already leased',
                'description_ar' => 'عقد لإعادة تأجير عقار تم تأجيره بالفعل',
                'asset_type_id' => $assetTypeIds['Commercial Building'],
                'status' => 1,
            ],
            [
                'name' => 'Government Property Lease',
                'name_ar' => 'عقد إيجار عقار حكومي',
                'description' => 'Lease agreement for government-owned properties',
                'description_ar' => 'عقد إيجار للعقارات المملوكة للحكومة',
                'asset_type_id' => $assetTypeIds['Government Building'],
                'status' => 1,
            ],
            // Inactive/Test Contract Terms
            [
                'name' => 'Test Contract Term',
                'name_ar' => 'شروط عقد تجريبية',
                'description' => 'Test contract term for development purposes',
                'description_ar' => 'شروط عقد تجريبية لأغراض التطوير',
                'asset_type_id' => null,
                'status' => 0,
            ],
            [
                'name' => 'Custom Agreement',
                'name_ar' => 'عقد مخصص',
                'description' => 'Custom agreement template for special cases',
                'description_ar' => 'قالب عقد مخصص للحالات الخاصة',
                'asset_type_id' => null,
                'status' => 0,
            ],
        ];

        $createdCount = 0;
        $updatedCount = 0;

        foreach ($contractTerms as $contractTerm) {
            // Check if contract term already exists
            $existing = ContractTerm::where('term', $contractTerm['name'])->first();

            if ($existing) {
                $existing->update([
                    'term' => $contractTerm['name'],
                    'term_ar' => $contractTerm['name_ar'],
                    'asset_type_id' => $contractTerm['asset_type_id'],
                    'status' => $contractTerm['status']
                ]);
                $updatedCount++;
            } else {
                ContractTerm::create([
                    'term' => $contractTerm['name'],
                    'term_ar' => $contractTerm['name_ar'],
                    'asset_type_id' => $contractTerm['asset_type_id'],
                    'status' => $contractTerm['status']
                ]);
                $createdCount++;
            }
        }

        $this->command->info('Contract terms seeded successfully!');
        $this->command->info("New contract terms created: {$createdCount}");
        $this->command->info("Existing contract terms updated: {$updatedCount}");
        $this->command->info("Total contract terms processed: " . ($createdCount + $updatedCount));

        // Display some statistics
        $activeCount = ContractTerm::where('status', 1)->count();
        $inactiveCount = ContractTerm::where('status', 0)->count();

        $this->command->info("Active contract terms: {$activeCount}");
        $this->command->info("Inactive contract terms: {$inactiveCount}");
    }
}
