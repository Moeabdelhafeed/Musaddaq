<?php

namespace App\Http\Controllers\Admin\Translations;

use App\Http\Controllers\Controller;
use App\Models\TranslationKey;
use App\Models\TranslationValue;
use Illuminate\Http\Request;

class TranslationsController extends Controller
{
    
    public function index(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'paginate' => 'nullable|integer|min:1',
            'locale' => 'nullable|string|in:en,ar',
        ]);

        $translationsValues = TranslationValue::with('translationKey')
            ->where('locale', $request->locale ?? 'ar');

        if ($request->title) {
            $translationsValues = $translationsValues->where(function ($query) use ($request) {
                $query->whereHas('translationKey', function ($q) use ($request) {
                    $q->where('key', 'like', '%' . $request->title . '%');
                })->orWhere('value', 'like', '%' . $request->title . '%');
            });
        }

        $translationsValues = $translationsValues->paginate($request->input('paginate', 10))
            ->appends($request->all());

        
        return view('admin.translations.index', compact('translationsValues', 'request'));
    }

   
     
    public function update(Request $request, string $id)
    {
        $request->validate([
            'value' => 'required|string|max:255',
        ]);

        $translationValue = TranslationValue::findOrFail($id);

        // Validate that the number of attributes in the value matches the expected count
        $colonCount = substr_count($request->value, ':') / 4;
        if($colonCount !== $translationValue->number_of_attributes){
            return redirect()->route('admin.translations.index', $request->all())
                ->with('error', __('admin.translation_attributes_mismatch') . " Expected: {$translationValue->number_of_attributes}, Found: {$colonCount}");
        }

        $translationValue->update([
            'value' => $request->value,
        ]);

        return redirect()->route('admin.translations.index', $request->all())
            ->with('success', __('admin.translation_updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $translationKey = TranslationKey::findOrFail($id);
            $keyName = $translationKey->key;

            // Delete all translation values for this key (both locales)
            $translationKey->translationValues()->delete();

            // Delete the key itself
            $translationKey->delete();

            return redirect()->route('admin.translations.index')
                ->with('success', __('admin.translation_deleted_successfully') . " ({$keyName})");

        } catch (\Exception $e) {
            return redirect()->route('admin.translations.index')
                ->with('error', __('admin.translation_not_found_or_could_not_be_deleted'));
        }
    }
}
