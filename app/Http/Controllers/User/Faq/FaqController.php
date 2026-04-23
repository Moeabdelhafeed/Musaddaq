<?php

namespace App\Http\Controllers\User\Faq;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\FaqCategory;

class FaqController extends Controller
{
    public function getFaqs()
    {
        $categories = FaqCategory::where('status', true)
            ->with(['faqs' => function ($q) {
                $q->where('status', true)->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        return ApiResponse::success($categories, __('api.faqs_fetched'));
    }
}
