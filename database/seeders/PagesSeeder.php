<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'about-us',
                'title' => 'About Us',
                'title_ar' => 'عن الموقع',
                'content' => 'Information about us.',
                'content_ar' => 'معلومات عنا.',
                'status' => true,
            ],
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy',
                'title_ar' => 'سياسة الخصوصية',
                'content' => 'Privacy Policy content.',
                'content_ar' => 'محتوى سياسة الخصوصية.',
                'status' => true,
            ],
            [
                'slug' => 'terms-conditions',
                'title' => 'Terms and Conditions',
                'title_ar' => 'الشروط والأحكام',
                'content' => 'Terms and Conditions content.',
                'content_ar' => 'محتوى الشروط والأحكام.',
                'status' => true,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page);
        }
    }
}
