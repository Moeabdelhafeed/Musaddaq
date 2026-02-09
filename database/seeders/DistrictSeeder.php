<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Governorate;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get governorates to assign districts to them
        $governorates = Governorate::all();
        
        if ($governorates->isEmpty()) {
            $this->command->warn('No governorates found. Please run GovernorateSeeder first.');
            return;
        }

        $districts = [
            // Baghdad Districts
            [
                'name' => 'Rusafa',
                'name_ar' => 'الرصافة',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],
            [
                'name' => 'Karkh',
                'name_ar' => 'الكرخ',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],
            [
                'name' => 'Adhamiyah',
                'name_ar' => 'الأعظمية',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],
            [
                'name' => 'Kadhimiyah',
                'name_ar' => 'الكاظمية',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],
            [
                'name' => 'Sadr City',
                'name_ar' => 'مدينة الصدر',
                'governorate_name' => 'Baghdad',
                'status' => 1,
            ],

            // Basra Districts
            [
                'name' => 'Basra Center',
                'name_ar' => 'مركز البصرة',
                'governorate_name' => 'Basra',
                'status' => 1,
            ],
            [
                'name' => 'Abu al-Khasib',
                'name_ar' => 'أبو الخصيب',
                'governorate_name' => 'Basra',
                'status' => 1,
            ],
            [
                'name' => 'Zubair',
                'name_ar' => 'الزبير',
                'governorate_name' => 'Basra',
                'status' => 1,
            ],
            [
                'name' => 'Shatt al-Arab',
                'name_ar' => 'شط العرب',
                'governorate_name' => 'Basra',
                'status' => 1,
            ],
            [
                'name' => 'Faw',
                'name_ar' => 'الفاو',
                'governorate_name' => 'Basra',
                'status' => 1,
            ],

            // Mosul Districts
            [
                'name' => 'Mosul Center',
                'name_ar' => 'مركز الموصل',
                'governorate_name' => 'Mosul',
                'status' => 1,
            ],
            [
                'name' => 'Al-Hamdaniya',
                'name_ar' => 'الحمدانية',
                'governorate_name' => 'Mosul',
                'status' => 1,
            ],
            [
                'name' => 'Tel Afar',
                'name_ar' => 'تلعفر',
                'governorate_name' => 'Mosul',
                'status' => 1,
            ],
            [
                'name' => 'Sinjar',
                'name_ar' => 'سنجار',
                'governorate_name' => 'Mosul',
                'status' => 1,
            ],

            // Erbil Districts
            [
                'name' => 'Erbil Center',
                'name_ar' => 'مركز أربيل',
                'governorate_name' => 'Erbil',
                'status' => 1,
            ],
            [
                'name' => 'Shaqlawa',
                'name_ar' => 'شقلاوة',
                'governorate_name' => 'Erbil',
                'status' => 1,
            ],
            [
                'name' => 'Koisanjaq',
                'name_ar' => 'كويسنجق',
                'governorate_name' => 'Erbil',
                'status' => 1,
            ],
            [
                'name' => 'Makhmur',
                'name_ar' => 'مخمور',
                'governorate_name' => 'Erbil',
                'status' => 1,
            ],

            // Sulaymaniyah Districts
            [
                'name' => 'Sulaymaniyah Center',
                'name_ar' => 'مركز السليمانية',
                'governorate_name' => 'Sulaymaniyah',
                'status' => 1,
            ],
            [
                'name' => 'Halabja',
                'name_ar' => 'حلبجة',
                'governorate_name' => 'Sulaymaniyah',
                'status' => 1,
            ],
            [
                'name' => 'Kalar',
                'name_ar' => 'كلار',
                'governorate_name' => 'Sulaymaniyah',
                'status' => 1,
            ],
            [
                'name' => 'Penjwin',
                'name_ar' => 'بنجوين',
                'governorate_name' => 'Sulaymaniyah',
                'status' => 1,
            ],

            // Kirkuk Districts
            [
                'name' => 'Kirkuk Center',
                'name_ar' => 'مركز كركوك',
                'governorate_name' => 'Kirkuk',
                'status' => 1,
            ],
            [
                'name' => 'Dibis',
                'name_ar' => 'دبس',
                'governorate_name' => 'Kirkuk',
                'status' => 1,
            ],
            [
                'name' => 'Hawija',
                'name_ar' => 'الحويجة',
                'governorate_name' => 'Kirkuk',
                'status' => 1,
            ],
            [
                'name' => 'Daquq',
                'name_ar' => 'داقوق',
                'governorate_name' => 'Kirkuk',
                'status' => 1,
            ],

            // Najaf Districts
            [
                'name' => 'Najaf Center',
                'name_ar' => 'مركز النجف',
                'governorate_name' => 'Najaf',
                'status' => 1,
            ],
            [
                'name' => 'Kufa',
                'name_ar' => 'الكوفة',
                'governorate_name' => 'Najaf',
                'status' => 1,
            ],
            [
                'name' => 'Manathera',
                'name_ar' => 'المناذرة',
                'governorate_name' => 'Najaf',
                'status' => 1,
            ],

            // Karbala Districts
            [
                'name' => 'Karbala Center',
                'name_ar' => 'مركز كربلاء',
                'governorate_name' => 'Karbala',
                'status' => 1,
            ],
            [
                'name' => 'Ain al-Tamr',
                'name_ar' => 'عين التمر',
                'governorate_name' => 'Karbala',
                'status' => 1,
            ],
            [
                'name' => 'Al-Hindiya',
                'name_ar' => 'الهندية',
                'governorate_name' => 'Karbala',
                'status' => 1,
            ],

            // Anbar Districts
            [
                'name' => 'Ramadi',
                'name_ar' => 'الرمادي',
                'governorate_name' => 'Anbar',
                'status' => 1,
            ],
            [
                'name' => 'Fallujah',
                'name_ar' => 'الفلوجة',
                'governorate_name' => 'Anbar',
                'status' => 1,
            ],
            [
                'name' => 'Hit',
                'name_ar' => 'هيت',
                'governorate_name' => 'Anbar',
                'status' => 1,
            ],
            [
                'name' => 'Rutba',
                'name_ar' => 'الرطبة',
                'governorate_name' => 'Anbar',
                'status' => 1,
            ],

            // Diyala Districts
            [
                'name' => 'Baqubah',
                'name_ar' => 'بعقوبة',
                'governorate_name' => 'Diyala',
                'status' => 1,
            ],
            [
                'name' => 'Khanaqin',
                'name_ar' => 'خانقين',
                'governorate_name' => 'Diyala',
                'status' => 1,
            ],
            [
                'name' => 'Muqdadiyah',
                'name_ar' => 'المقدادية',
                'governorate_name' => 'Diyala',
                'status' => 1,
            ],
            [
                'name' => 'Balad Ruz',
                'name_ar' => 'بلد روز',
                'governorate_name' => 'Diyala',
                'status' => 1,
            ],

            // Wasit Districts
            [
                'name' => 'Kut',
                'name_ar' => 'الكوت',
                'governorate_name' => 'Wasit',
                'status' => 1,
            ],
            [
                'name' => 'Badra',
                'name_ar' => 'بدرة',
                'governorate_name' => 'Wasit',
                'status' => 1,
            ],
            [
                'name' => 'Jassan',
                'name_ar' => 'جصان',
                'governorate_name' => 'Wasit',
                'status' => 1,
            ],

            // Babil Districts
            [
                'name' => 'Hillah',
                'name_ar' => 'الحلة',
                'governorate_name' => 'Babil',
                'status' => 1,
            ],
            [
                'name' => 'Mahmudiyah',
                'name_ar' => 'المحمودية',
                'governorate_name' => 'Babil',
                'status' => 1,
            ],
            [
                'name' => 'Musayyib',
                'name_ar' => 'المسيب',
                'governorate_name' => 'Babil',
                'status' => 1,
            ],

            // Qadisiyyah Districts
            [
                'name' => 'Diwaniyah',
                'name_ar' => 'الديوانية',
                'governorate_name' => 'Qadisiyyah',
                'status' => 1,
            ],
            [
                'name' => 'Hamza',
                'name_ar' => 'حمزة',
                'governorate_name' => 'Qadisiyyah',
                'status' => 1,
            ],
            [
                'name' => 'Afak',
                'name_ar' => 'عفك',
                'governorate_name' => 'Qadisiyyah',
                'status' => 1,
            ],

            // Maysan Districts
            [
                'name' => 'Amarah',
                'name_ar' => 'العمارة',
                'governorate_name' => 'Maysan',
                'status' => 1,
            ],
            [
                'name' => 'Ali al-Gharbi',
                'name_ar' => 'علي الغربي',
                'governorate_name' => 'Maysan',
                'status' => 1,
            ],
            [
                'name' => 'Kumait',
                'name_ar' => 'كميت',
                'governorate_name' => 'Maysan',
                'status' => 1,
            ],

            // Dhi Qar Districts
            [
                'name' => 'Nasiriyah',
                'name_ar' => 'الناصرية',
                'governorate_name' => 'Dhi Qar',
                'status' => 1,
            ],
            [
                'name' => 'Shatra',
                'name_ar' => 'الشطرة',
                'governorate_name' => 'Dhi Qar',
                'status' => 1,
            ],
            [
                'name' => 'Suq al-Shuyukh',
                'name_ar' => 'سوق الشيوخ',
                'governorate_name' => 'Dhi Qar',
                'status' => 1,
            ],
            [
                'name' => 'Rifai',
                'name_ar' => 'الرفاعي',
                'governorate_name' => 'Dhi Qar',
                'status' => 1,
            ],

            // Muthanna Districts
            [
                'name' => 'Samawah',
                'name_ar' => 'السماوة',
                'governorate_name' => 'Muthanna',
                'status' => 1,
            ],
            [
                'name' => 'Rumaitha',
                'name_ar' => 'الرميثة',
                'governorate_name' => 'Muthanna',
                'status' => 1,
            ],
            [
                'name' => 'Salman',
                'name_ar' => 'سلمان',
                'governorate_name' => 'Muthanna',
                'status' => 1,
            ],

            // Salah al-Din Districts
            [
                'name' => 'Tikrit',
                'name_ar' => 'تكريت',
                'governorate_name' => 'Salah al-Din',
                'status' => 1,
            ],
            [
                'name' => 'Samarra',
                'name_ar' => 'سامراء',
                'governorate_name' => 'Salah al-Din',
                'status' => 1,
            ],
            [
                'name' => 'Balad',
                'name_ar' => 'بلد',
                'governorate_name' => 'Salah al-Din',
                'status' => 1,
            ],
            [
                'name' => 'Dujail',
                'name_ar' => 'الدجيل',
                'governorate_name' => 'Salah al-Din',
                'status' => 1,
            ],

            // Nineveh Districts
            [
                'name' => 'Mosul',
                'name_ar' => 'الموصل',
                'governorate_name' => 'Nineveh',
                'status' => 1,
            ],
            [
                'name' => 'Tal Afar',
                'name_ar' => 'تلعفر',
                'governorate_name' => 'Nineveh',
                'status' => 1,
            ],
            [
                'name' => 'Sinjar',
                'name_ar' => 'سنجار',
                'governorate_name' => 'Nineveh',
                'status' => 1,
            ],
            [
                'name' => 'Al-Hamdaniya',
                'name_ar' => 'الحمدانية',
                'governorate_name' => 'Nineveh',
                'status' => 1,
            ],

            // Dohuk Districts
            [
                'name' => 'Dohuk Center',
                'name_ar' => 'مركز دهوك',
                'governorate_name' => 'Dohuk',
                'status' => 1,
            ],
            [
                'name' => 'Zakho',
                'name_ar' => 'زاخو',
                'governorate_name' => 'Dohuk',
                'status' => 1,
            ],
            [
                'name' => 'Amedi',
                'name_ar' => 'عمادية',
                'governorate_name' => 'Dohuk',
                'status' => 1,
            ],
            [
                'name' => 'Sumel',
                'name_ar' => 'سميل',
                'governorate_name' => 'Dohuk',
                'status' => 1,
            ],

            // Test Districts (Inactive)
            [
                'name' => 'Test District 1',
                'name_ar' => 'منطقة تجريبية 1',
                'governorate_name' => 'Development Test 1',
                'status' => 0,
            ],
            [
                'name' => 'Test District 2',
                'name_ar' => 'منطقة تجريبية 2',
                'governorate_name' => 'Development Test 2',
                'status' => 0,
            ],
        ];

        $createdCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;

        foreach ($districts as $district) {
            // Find the governorate by name
            $governorate = $governorates->where('name', $district['governorate_name'])->first();
            
            if (!$governorate) {
                $this->command->warn("Governorate '{$district['governorate_name']}' not found for district '{$district['name']}'. Skipping...");
                $skippedCount++;
                continue;
            }

            // Remove governorate_name from district data and add governorate_id
            unset($district['governorate_name']);
            $district['governorate_id'] = $governorate->id;

            // Check if district already exists
            $existing = District::where('name', $district['name'])
                ->where('governorate_id', $district['governorate_id'])
                ->first();
            
            if ($existing) {
                $existing->update($district);
                $updatedCount++;
            } else {
                District::create($district);
                $createdCount++;
            }
        }

        $this->command->info('Districts seeded successfully!');
        $this->command->info("New districts created: {$createdCount}");
        $this->command->info("Existing districts updated: {$updatedCount}");
        $this->command->info("Districts skipped: {$skippedCount}");
        $this->command->info("Total districts processed: " . ($createdCount + $updatedCount));
        
        // Display some statistics
        $activeCount = District::where('status', 1)->count();
        $inactiveCount = District::where('status', 0)->count();
        
        $this->command->info("Active districts: {$activeCount}");
        $this->command->info("Inactive districts: {$inactiveCount}");
        
        // Show districts per governorate
        $districtsByGovernorate = District::with('governorate')
            ->selectRaw('governorate_id, COUNT(*) as district_count')
            ->groupBy('governorate_id')
            ->get();
            
        $this->command->info("\nDistricts per Governorate:");
        foreach ($districtsByGovernorate as $item) {
            $governorateName = $governorates->where('id', $item->governorate_id)->first()->name ?? 'Unknown';
            $this->command->info("- {$governorateName}: {$item->district_count} districts");
        }
    }
}
