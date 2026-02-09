<?php

namespace App\Http\Controllers\User\Contract;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Governorate;
use App\Models\Neighborhood;
use App\Models\Plot;
use App\Models\Village;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function getGovernorates(){
        $governorates = Governorate::getGovernoratesLocale()->where('status', true);
        return ApiResponse::success($governorates);
    }

    public function getDistricts(Request $request){
        $request->validate([
            'governorate_id' => 'required|integer|exists:governorates,id',
        ]);

        // First check if the governorate is active
        $governorate = Governorate::where('id', $request->governorate_id)->where('status', true)->first();
        if (!$governorate) {
            return ApiResponse::error('Governorate not found or inactive', 404);
        }

        $districts = District::getDistrictsLocale()
            ->where('governorate_id', $request->governorate_id)
            ->where('status', true);
        return ApiResponse::success($districts);
    }

    public function getVillages(Request $request){
        $request->validate([
            'district_id' => 'required|integer|exists:districts,id',
        ]);

        // Check if the district and its governorate are active
        $district = District::with('governorate')
            ->where('id', $request->district_id)
            ->where('status', true)
            ->whereHas('governorate', function($query) {
                $query->where('status', true);
            })
            ->first();

        if (!$district) {
            return ApiResponse::error('District not found or inactive, or its governorate is inactive', 404);
        }

        $villages = Village::getVillagesLocale()
            ->where('district_id', $request->district_id)
            ->where('status', true);
        return ApiResponse::success($villages);
    }

    public function getPlots(Request $request){
        $request->validate([
            'village_id' => 'required|integer|exists:villages,id',
        ]);

        // Check if the village, its district, and governorate are active
        $village = Village::with(['district.governorate'])
            ->where('id', $request->village_id)
            ->where('status', true)
            ->whereHas('district', function($query) {
                $query->where('status', true)
                      ->whereHas('governorate', function($subQuery) {
                          $subQuery->where('status', true);
                      });
            })
            ->first();

        if (!$village) {
            return ApiResponse::error('Village not found or inactive, or its district/governorate is inactive', 404);
        }

        $plots = Plot::getPlotsLocale()
            ->where('village_id', $request->village_id)
            ->where('status', true);
        return ApiResponse::success($plots);
    }

    public function getNeighborhoods(Request $request){
        $request->validate([
            'plot_id' => 'required|integer|exists:plots,id',
        ]);

        // Check if the plot, its village, district, and governorate are active
        $plot = Plot::with(['village.district.governorate'])
            ->where('id', $request->plot_id)
            ->where('status', true)
            ->whereHas('village', function($query) {
                $query->where('status', true)
                      ->whereHas('district', function($subQuery) {
                          $subQuery->where('status', true)
                                   ->whereHas('governorate', function($subSubQuery) {
                                       $subSubQuery->where('status', true);
                                   });
                      });
            })
            ->first();

        if (!$plot) {
            return ApiResponse::error('Plot not found or inactive, or its village/district/governorate is inactive', 404);
        }

        $neighborhoods = Neighborhood::getNeighborhoodsLocale()
            ->where('plot_id', $request->plot_id)
            ->where('status', true);
        return ApiResponse::success($neighborhoods);
    }
}
