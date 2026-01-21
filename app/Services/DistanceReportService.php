<?php

namespace App\Services;

use App\Models\Place;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class DistanceReportService
{
    public function getDistanceReportAll(
        string $placeName,
        ?int $brandId = null,
        string $sort = 'asc'
    ) {
        $sort = in_array(strtolower($sort), ['asc', 'desc']) ? strtolower($sort) : 'asc';
        $cacheKey = "brand_distance_report_{$placeName}_{$brandId}_{$sort}";

        return Cache::remember($cacheKey, 60, function () use ($placeName, $brandId, $sort) {

            $place = Place::where('is_active', true)
                ->where('placeName', 'LIKE', "%{$placeName}%")
                ->firstOrFail();

            $query = DB::table('brands')
                ->join('outlets', 'brands.brandId', '=', 'outlets.brandId')
                ->leftJoin('products', 'brands.brandId', '=', 'products.brandId')
                ->selectRaw('
                brands.brandId,
                brands.brandName AS brand_name,
                outlets.outletName AS outlet_name,
                outlets.address,
                outlets.latitude,
                outlets.longitude,
                COUNT(products.productId) AS total_product,
                ? AS placeName,
                (
                    6371 * acos(
                        cos(radians(?))
                        * cos(radians(outlets.latitude))
                        * cos(radians(outlets.longitude) - radians(?))
                        + sin(radians(?))
                        * sin(radians(outlets.latitude))
                    )
                ) AS distance_km
            ', [
                    $place->placeName,
                    $place->latitude,
                    $place->longitude,
                    $place->latitude
                ])
                ->groupBy(
                    'brands.brandId',
                    'brands.brandName',
                    'outlets.outletName',
                    'outlets.address',
                    'outlets.latitude',
                    'outlets.longitude'
                );

            if ($brandId) {
                $query->where('brands.brandId', $brandId);
            }

            return $query
                ->orderBy('distance_km', $sort === 'desc' ? 'desc' : 'asc')
                ->get();
        });
    }

    public function getDistanceReportByBrand(
        int $brandId,
        string $placeName,
        string $sort = 'asc'
    ) {
        return $this->getDistanceReportAll(
            placeName: $placeName,
            brandId: $brandId,
            sort: $sort
        );
    }
}
