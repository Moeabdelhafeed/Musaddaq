<?php

namespace App\Http\Controllers\Admin\Prices;

use App\Http\Controllers\Controller;
use App\Models\Price;
use Illuminate\Http\Request;

class PriceController extends Controller
{
    public function index(Request $request)
    {
        $prices = Price::all();

        return view('admin.prices.index', compact('prices', 'request'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'value' => 'required|numeric|min:0|max:9999999999.999',
        ]);

        $price = Price::findOrFail($id);

        $price->update([
            'value' => $request->value,
        ]);

        // Check if this is an AJAX request
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('admin.price_updated_successfully'),
                'price' => $price
            ]);
        }

        return redirect()->route('admin.prices.index')
            ->with('success', __('admin.price_updated_successfully'));
    }
}
