<?php

namespace App\Http\Controllers\User;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Type;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    public function getTypes(Request $request)
    {
        $types = Type::getTypesLocale();

        return ApiResponse::success($types);
    }
}
