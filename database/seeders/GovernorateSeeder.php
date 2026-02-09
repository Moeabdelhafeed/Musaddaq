<?php

namespace Database\Seeders;

use App\Models\Governorate;
use Illuminate\Database\Seeder;

class GovernorateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $governorates = [
            // Major Iraqi Governorates
            [
                'name' => 'Baghdad',
                'name_ar' => 'بغداد',
                'status' => 1,
            ],
            [
                'name' => 'Basra',
                'name_ar' => 'البصرة',
                'status' => 1,
            ],
            [
                'name' => 'Mosul',
                'name_ar' => 'الموصل',
                'status' => 1,
            ],
            [
                'name' => 'Erbil',
                'name_ar' => 'أربيل',
                'status' => 1,
            ],
            [
                'name' => 'Sulaymaniyah',
                'name_ar' => 'السليمانية',
                'status' => 1,
            ],
            [
                'name' => 'Kirkuk',
                'name_ar' => 'كركوك',
                'status' => 1,
            ],
            [
                'name' => 'Najaf',
                'name_ar' => 'النجف',
                'status' => 1,
            ],
            [
                'name' => 'Karbala',
                'name_ar' => 'كربلاء',
                'status' => 1,
            ],
            [
                'name' => 'Anbar',
                'name_ar' => 'الأنبار',
                'status' => 1,
            ],
            [
                'name' => 'Diyala',
                'name_ar' => 'ديالى',
                'status' => 1,
            ],
            [
                'name' => 'Wasit',
                'name_ar' => 'واسط',
                'status' => 1,
            ],
            [
                'name' => 'Babil',
                'name_ar' => 'بابل',
                'status' => 1,
            ],
            [
                'name' => 'Qadisiyyah',
                'name_ar' => 'القادسية',
                'status' => 1,
            ],
            [
                'name' => 'Maysan',
                'name_ar' => 'ميسان',
                'status' => 1,
            ],
            [
                'name' => 'Dhi Qar',
                'name_ar' => 'ذي قار',
                'status' => 1,
            ],
            [
                'name' => 'Muthanna',
                'name_ar' => 'المثنى',
                'status' => 1,
            ],
            [
                'name' => 'Salah al-Din',
                'name_ar' => 'صلاح الدين',
                'status' => 1,
            ],
            [
                'name' => 'Nineveh',
                'name_ar' => 'نينوى',
                'status' => 1,
            ],
            [
                'name' => 'Dohuk',
                'name_ar' => 'دهوك',
                'status' => 1,
            ],
            // Additional Major Cities/Regions
            [
                'name' => 'Ramadi',
                'name_ar' => 'الرمادي',
                'status' => 1,
            ],
            [
                'name' => 'Fallujah',
                'name_ar' => 'الفلوجة',
                'status' => 1,
            ],
            [
                'name' => 'Tikrit',
                'name_ar' => 'تكريت',
                'status' => 1,
            ],
            [
                'name' => 'Samarra',
                'name_ar' => 'سامراء',
                'status' => 1,
            ],
            [
                'name' => 'Baqubah',
                'name_ar' => 'بعقوبة',
                'status' => 1,
            ],
            [
                'name' => 'Kut',
                'name_ar' => 'الكوت',
                'status' => 1,
            ],
            [
                'name' => 'Hillah',
                'name_ar' => 'الحلة',
                'status' => 1,
            ],
            [
                'name' => 'Diwaniyah',
                'name_ar' => 'الديوانية',
                'status' => 1,
            ],
            [
                'name' => 'Amarah',
                'name_ar' => 'العمارة',
                'status' => 1,
            ],
            [
                'name' => 'Nasiriyah',
                'name_ar' => 'الناصرية',
                'status' => 1,
            ],
            [
                'name' => 'Samawah',
                'name_ar' => 'السماوة',
                'status' => 1,
            ],
            // Additional Regions
            [
                'name' => 'Zakho',
                'name_ar' => 'زاخو',
                'status' => 1,
            ],
            [
                'name' => 'Halabja',
                'name_ar' => 'حلبجة',
                'status' => 1,
            ],
            [
                'name' => 'Kalar',
                'name_ar' => 'كلار',
                'status' => 1,
            ],
            [
                'name' => 'Kifri',
                'name_ar' => 'كفري',
                'status' => 1,
            ],
            [
                'name' => 'Khanaqin',
                'name_ar' => 'خانقين',
                'status' => 1,
            ],
            [
                'name' => 'Mandali',
                'name_ar' => 'مندلي',
                'status' => 1,
            ],
            [
                'name' => 'Badra',
                'name_ar' => 'بدرة',
                'status' => 1,
            ],
            [
                'name' => 'Jassan',
                'name_ar' => 'جصان',
                'status' => 1,
            ],
            [
                'name' => 'Rumaitha',
                'name_ar' => 'الرميثة',
                'status' => 1,
            ],
            [
                'name' => 'Shatra',
                'name_ar' => 'الشطرة',
                'status' => 1,
            ],
            [
                'name' => 'Suq al-Shuyukh',
                'name_ar' => 'سوق الشيوخ',
                'status' => 1,
            ],
            [
                'name' => 'Rifai',
                'name_ar' => 'الرفاعي',
                'status' => 1,
            ],
            [
                'name' => 'Qalat Saleh',
                'name_ar' => 'قلعة صالح',
                'status' => 1,
            ],
            [
                'name' => 'Majnoon',
                'name_ar' => 'مجنون',
                'status' => 1,
            ],
            [
                'name' => 'Abu al-Khasib',
                'name_ar' => 'أبو الخصيب',
                'status' => 1,
            ],
            [
                'name' => 'Zubair',
                'name_ar' => 'الزبير',
                'status' => 1,
            ],
            [
                'name' => 'Shatt al-Arab',
                'name_ar' => 'شط العرب',
                'status' => 1,
            ],
            [
                'name' => 'Faw',
                'name_ar' => 'الفاو',
                'status' => 1,
            ],
            [
                'name' => 'Umm Qasr',
                'name_ar' => 'أم قصر',
                'status' => 1,
            ],
            [
                'name' => 'Al-Qurna',
                'name_ar' => 'القرنة',
                'status' => 1,
            ],
            [
                'name' => 'Al-Madina',
                'name_ar' => 'المدينة',
                'status' => 1,
            ],
            [
                'name' => 'Al-Hartha',
                'name_ar' => 'الهرثة',
                'status' => 1,
            ],
            [
                'name' => 'Al-Zubair',
                'name_ar' => 'الزبير',
                'status' => 1,
            ],
            [
                'name' => 'Al-Fuhud',
                'name_ar' => 'الفحود',
                'status' => 1,
            ],
            [
                'name' => 'Al-Shatra',
                'name_ar' => 'الشطرة',
                'status' => 1,
            ],
            [
                'name' => 'Al-Rifai',
                'name_ar' => 'الرفاعي',
                'status' => 1,
            ],
            [
                'name' => 'Al-Qalat Saleh',
                'name_ar' => 'قلعة صالح',
                'status' => 1,
            ],
            [
                'name' => 'Al-Majnoon',
                'name_ar' => 'مجنون',
                'status' => 1,
            ],
            // Test/Development Governorates (Inactive)
            [
                'name' => 'Development Test 1',
                'name_ar' => 'محافظة تطوير تجريبية 1',
                'status' => 0,
            ],
            [
                'name' => 'Development Test 2',
                'name_ar' => 'محافظة تطوير تجريبية 2',
                'status' => 0,
            ],
            [
                'name' => 'Archived Region',
                'name_ar' => 'منطقة مؤرشفة',
                'status' => 0,
            ],
        ];

        $createdCount = 0;
        $updatedCount = 0;

        foreach ($governorates as $governorate) {
            $existing = Governorate::where('name', $governorate['name'])->first();
            
            if ($existing) {
                $existing->update($governorate);
                $updatedCount++;
            } else {
                Governorate::create($governorate);
                $createdCount++;
            }
        }

        $this->command->info('Governorates seeded successfully!');
        $this->command->info("New governorates created: {$createdCount}");
        $this->command->info("Existing governorates updated: {$updatedCount}");
        $this->command->info("Total governorates processed: " . ($createdCount + $updatedCount));
        
        // Display some statistics
        $activeCount = Governorate::where('status', 1)->count();
        $inactiveCount = Governorate::where('status', 0)->count();
        
        $this->command->info("Active governorates: {$activeCount}");
        $this->command->info("Inactive governorates: {$inactiveCount}");
    }
}