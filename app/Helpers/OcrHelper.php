<?php

namespace App\Helpers;

use Codesmiths\LaravelOcrSpace\Enums\Language;
use Codesmiths\LaravelOcrSpace\Enums\OcrSpaceEngine;
use Codesmiths\LaravelOcrSpace\Facades\OcrSpace;
use Codesmiths\LaravelOcrSpace\OcrSpaceOptions;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class OcrHelper
{
    public static function getText($image)
    {
        try {
            $manager = new ImageManager(new Driver());
            $img = $manager->read($image);

            // ✅ Resize the image to a max width of 1024px (maintaining aspect ratio)
            $img = $img->resize(1024, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            // ✅ Enhance image for OCR (Brightness & Contrast)
            $img = $img->brightness(25);
            $img = $img->contrast(15);

            // ✅ Temporary path for compressed image
            $tempPath = storage_path('app/temp_ocr_image.jpg');

            // ✅ Compress image until it's under 1024 KB (1 MB)
            $quality = 90;
            do {
                $img->toJpeg($quality)->save($tempPath);
                $fileSizeKB = filesize($tempPath) / 1024;
                $quality -= 10;
            } while ($fileSizeKB > 1024 && $quality > 10);

            // ✅ Read the optimized image
            $base64Image = base64_encode(file_get_contents($tempPath));

            // ✅ OCR options
            $options = OcrSpaceOptions::make()
                ->language(Language::Auto)
                ->fileType($image->getMimeType())
                ->scale(true)
                ->detectOrientation(true)
                ->overlayRequired(false)
                ->OCREngine(OcrSpaceEngine::Engine2);

            // ✅ Parse image using OcrSpace
            $result = OcrSpace::parseBase64Image($base64Image, $options);
            $parsedText = $result->getParsedResults()->first()->getParsedText();

            if (!$parsedText) {
                return [
                    'success' => false,
                    'error' => 'No text detected in image.',
                ];
            }

            // ✅ Clean up and process text
            $text = trim(preg_replace('/[ \t]+/', ' ', $parsedText));
            $text = str_replace(["\r\n", "\r"], "\n", $text);

            // Convert Arabic-Indic digits → Western digits
            $arabicIndic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
            $western = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
            $text = str_replace($arabicIndic, $western, $text);

            // ✅ Extract key info
            $nationalNumber = null;
            $nameAr = null;
            $nameEn = null;
            $birthDate = null;
            $isAdult = null;
            $lines = array_map('trim', preg_split("/\n+/", $text));

            $previousLine = null;
            foreach ($lines as $line) {
                // Arabic name detection
                if ($nameAr === null && preg_match('/^(?:الإس?م|الاسم)\s*[:\-]?\s*(.+)$/u', $line, $m)) {
                    $nameAr = trim(preg_replace('/[^اأإء-ي\s]+/u', '', $m[1]));
                }

                // English name detection - capture everything after "name:" on same line
                if ($nameEn === null && preg_match('/name\s*:\s*(.+)$/i', $line, $m)) {
                    $candidate = trim($m[1]);
                    // Clean up the text and exclude non-name content
                    $candidate = trim(preg_replace('/[^A-Za-z\s]+/', '', $candidate));
                    // Exclude common ID card terms
                    if (
                        !preg_match('/^(kingdom|jordan|hashemite|state|republic|government|authority|ministry|department|palestinian|national|card|id)$/i', $candidate) &&
                        strlen($candidate) > 3 && preg_match('/[A-Za-z]/', $candidate)
                    ) {
                        $nameEn = $candidate;
                    }
                }

                // English name detection - check if previous line was "Name:" and current line is the actual name
                if ($nameEn === null && $previousLine !== null && preg_match('/^name\s*:?\s*$/i', $previousLine)) {
                    $candidate = trim($line);
                    $candidate = trim(preg_replace('/[^A-Za-z\s]+/', '', $candidate));
                    if (
                        !preg_match('/^(kingdom|jordan|hashemite|state|republic|government|authority|ministry|department|palestinian|national|card|id)$/i', $candidate) &&
                        strlen($candidate) > 3 && preg_match('/[A-Za-z]/', $candidate)
                    ) {
                        $nameEn = $candidate;
                    }
                }

                // National number detection
                if ($nationalNumber === null) {
                    if (preg_match('/الرقم\s*الوطن(?:ي)?\s*[:\-]?\s*([0-9]{6,12})/u', $line, $m)) {
                        $nationalNumber = $m[1];
                    } elseif (preg_match('/\b([0-9]{10})\b\s*(?:م|M)?$/u', $line, $m)) {
                        $nationalNumber = $m[1];
                    }
                }

                // Birth date detection
                if ($birthDate === null && preg_match('/تاريخ\s*الولادة\s*[:\-]?\s*([0-9]{1,2}[\/\-][0-9]{1,2}[\/\-][0-9]{4})/u', $line, $m)) {
                    $birthDate = $m[1];
                    // Calculate age and check if 18 or older
                    try {
                        $dateParts = explode('/', str_replace('-', '/', $birthDate));
                        if (count($dateParts) === 3) {
                            $birthDateTime = new \DateTime($dateParts[2] . '-' . $dateParts[1] . '-' . $dateParts[0]);
                            $today = new \DateTime();
                            $age = $today->diff($birthDateTime)->y;
                            $isAdult = $age >= 18;
                        }
                    } catch (\Exception $e) {
                        $isAdult = false;
                    }
                }

                // Store current line for next iteration
                $previousLine = $line;

                // Break early if all fields are found
                if ($nationalNumber && $nameAr && $nameEn && $birthDate !== null) {
                    break;
                }
            }

            return [
                'parsed_text' => $parsedText,
                'name_ar' => $nameAr,
                'name_en' => $nameEn,
                'national_number' => $nationalNumber,
                'birth_date' => $birthDate,
                'is_adult' => $isAdult,
            ];

        } catch (\Throwable $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}