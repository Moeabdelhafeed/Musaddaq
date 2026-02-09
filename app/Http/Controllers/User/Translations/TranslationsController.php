<?php

namespace App\Http\Controllers\User\Translations;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\TranslationKey;
use Illuminate\Http\Request;

class TranslationsController extends Controller
{
    public function getTranslations(Request $request)
    {
        // Make key optional in validation
        $request->validate([
            'key' => 'nullable|string|max:255|exists:translation_keys,key',
            'locale' => 'required|string|in:en,ar',
        ]);

        $locale = $request->locale;

        if ($request->has('key') && $request->key) {
            if ($locale == 'ar') {
                $translation = TranslationKey::with('translationArValue')->where('key', $request->key)->first();
                $data = [
                    $translation->key => $translation->translationArValue->value,
                ];
                return ApiResponse::success($data);
            }

            if ($locale == 'en') {
                $translation = TranslationKey::with('translationEnValue')->where('key', $request->key)->first();
                $data = [
                    $translation->key => $translation->translationEnValue->value, // ✅ Fixed
                ];
                return ApiResponse::success($data);
            }
        }

        if ($locale == 'ar') {
            $translations = TranslationKey::with('translationArValue')->get();
            $data = $translations
                ->filter(function ($item) {
                    return $item->translationArValue !== null;
                })
                ->mapWithKeys(function ($item) {
                    return [$item->key => $item->translationArValue->value];
                });
            return ApiResponse::success($data);
        }

        if ($locale == 'en') {
            $translations = TranslationKey::with('translationEnValue')->get();
            $data = $translations
                ->filter(function ($item) {
                    return $item->translationEnValue !== null;
                })
                ->mapWithKeys(function ($item) {
                    return [$item->key => $item->translationEnValue->value];
                });
            return ApiResponse::success($data);
        }

        return ApiResponse::error(__('api.something_went_wrong'), null, 500);
    }


    public function createTranslation(Request $request)
    {
        $request->validate([
            'key' => 'required|string|max:255',
            'value' => 'required|string|max:255',
            'locale' => 'required|string|in:en,ar',
        ]);

        $locale = $request->locale;

        $translationKey = TranslationKey::where('key', $request->key)->first();

        if ($translationKey) {

            if ($locale == 'ar') {
                $translationKey->translationArValue()->update([
                    'value' => $request->value,
                    'locale' => 'ar',
                    'number_of_attributes' => (substr_count($request->value, ':') / 4)
                ]);
                return ApiResponse::success(__('api.translation_updated'));
            }

            if ($locale == 'en') {
                $translationKey->translationEnValue()->update([
                    'value' => $request->value,
                    'locale' => 'en',
                    'number_of_attributes' => (substr_count($request->value, ':') / 4)
                ]);
                return ApiResponse::success(__('api.translation_updated'));
            }


        }


        $translationKey = TranslationKey::create([
            'key' => $request->key,
        ]);
        $translationKey->translationArValue()->create([
            'value' => $request->value,
            'locale' => 'ar',
            'number_of_attributes' => (substr_count($request->value, ':') / 4)
        ]);

        $translationKey->translationEnValue()->create([
            'value' => $request->value,
            'locale' => 'en',
            'number_of_attributes' => (substr_count($request->value, ':') / 4)
        ]);

        return ApiResponse::success(__('api.translation_created'));
    }

    public function bulkCreateTranslations(Request $request)
    {
        $request->validate([
            'locale' => 'required|string|in:en,ar',
            'keys' => 'required|array',
            'keys.*.key' => 'required|string|max:255',
            'keys.*.default' => 'required|string|max:255',
        ]);

        $locale = $request->locale;
        $keys = $request->keys;

        $created = 0;
        $updated = 0;
        $errors = [];

        foreach ($keys as $item) {
            try {
                $translationKey = TranslationKey::where('key', $item['key'])->first();

                if ($translationKey) {
                    // Case 3 & 4: Update existing translation for the specified locale
                    if ($locale == 'ar') {
                        $translationKey->translationArValue()->updateOrCreate(
                            ['translation_key_id' => $translationKey->id],
                            [
                                'value' => $item['default'],
                                'locale' => 'ar',
                                'number_of_attributes' => (substr_count($item['default'], ':') / 4)
                            ]
                        );
                    } elseif ($locale == 'en') {
                        $translationKey->translationEnValue()->updateOrCreate(
                            ['translation_key_id' => $translationKey->id],
                            [
                                'value' => $item['default'],
                                'locale' => 'en',
                                'number_of_attributes' => (substr_count($item['default'], ':') / 4)
                            ]
                        );
                    }
                    $updated++;
                } else {
                    // Case 1 & 2: Create new translation key and value for the specified locale only
                    $translationKey = TranslationKey::create([
                        'key' => $item['key'],
                    ]);

                    if ($locale == 'ar') {
                        $translationKey->translationArValue()->create([
                            'value' => $item['default'],
                            'locale' => 'ar',
                            'number_of_attributes' => (substr_count($item['default'], ':') / 4)
                        ]);
                    } else {
                        $translationKey->translationEnValue()->create([
                            'value' => $item['default'],
                            'locale' => 'en',
                            'number_of_attributes' => (substr_count($item['default'], ':') / 4)
                        ]);
                    }

                    $created++;
                }
            } catch (\Exception $e) {
                $errors[] = [
                    'key' => $item['key'],
                    'error' => $e->getMessage()
                ];
            }
        }

        $message = __('api.bulk_translations_processed', [
            'created' => $created,
            'updated' => $updated
        ]);

        if (!empty($errors)) {
            return ApiResponse::error($message, ['errors' => $errors], 422);
        }

        return ApiResponse::success([
            'message' => $message,
            'created' => $created,
            'updated' => $updated
        ]);
    }
}