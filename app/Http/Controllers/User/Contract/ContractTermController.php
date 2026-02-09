<?php

namespace App\Http\Controllers\User\Contract;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\AssetType;
use App\Models\ContractTerm;
use Illuminate\Http\Request;

class ContractTermController extends Controller
{
    public function getContractTerms(Request $request){
        $request->validate([
            'asset_type_id' => 'required|integer|exists:asset_types,id',
        ]);

        // First check if the asset type is active
        $assetType = AssetType::where('id', $request->asset_type_id)->where('status', true)->first();
        if (!$assetType) {
            return ApiResponse::error('Asset type not found or inactive', 404);
        }

        $contractterms = ContractTerm::getContractTermsLocale()
            ->where('status', true)
            ->where('asset_type_id', $request->asset_type_id);
        return ApiResponse::success($contractterms);
    }
}
