<?php

namespace App\Http\Controllers\User\Contract;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\AssetType;
use Illuminate\Http\Request;

class AssetsTypeController extends Controller
{
    public function getAssetTypes(Request $request){
        $assettypes = AssetType::getAssetTypesLocale()->where('status', true);
        return ApiResponse::success($assettypes);
    }
}
