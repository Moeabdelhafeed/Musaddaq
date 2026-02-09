<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function setLocale(Request $request)
    {
        $request->validate([
            'locale' => 'required|string|in:en,ar',
        ]);
        session(['locale' => $request->locale]);
        return redirect()->back();
    }
}
