<?php

namespace App\Http\Controllers\User\Pages;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function getAllPages( Request $request ){
        $pages = Page::getActivePagesLocale()->select('id', 'title', 'slug');
        return ApiResponse::success($pages);
    }

    public function getPageBySlug( Request $request ){
        $request->validate([
            'slug' => 'required|string|max:255',
        ]);

        $page = Page::getActivePagesLocale()->where('slug', $request->slug)->first();
        if(!$page){
            return ApiResponse::error('Page not found', 404);
        }
        return ApiResponse::success($page);
    }
}
