<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Services\DistanceReportService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

/**
 * @OA\Tag(
 *     name="Brands",
 *     description="Brand management"
 * )
 */
class BrandController extends Controller
{

    /**
     * @OA\Get(
     *     path="/api/brands",
     *     tags={"Brands"},
     *     summary="Get all brands",
     *     description="Retrieve all brands",
     *     @OA\Response(
     *         response=200,
     *         description="List of brands",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/Brand")
     *         )
     *     )
     * )
     */
    public function index()
    {
        return Brand::all();
    }

    /**
     * @OA\Post(
     *     path="/api/brands",
     *     tags={"Brands"},
     *     summary="Create a brand",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="brandName", type="string", example="Kopi Nusantara"),
     *             @OA\Property(property="logo", type="string"),
     *             @OA\Property(property="banner", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Brand created",
     *         @OA\JsonContent(ref="#/components/schemas/Brand")
     *     )
     * )
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'brandName'   => 'required|string',
            'logo'   => 'nullable|string',
            'banner' => 'nullable|string',
        ]);

        return Brand::create($validated);
    }

    /**
     * @OA\Get(
     *     path="/api/brands/{id}",
     *     tags={"Brands"},
     *     summary="Get brand detail",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Brand detail",
     *         @OA\JsonContent(ref="#/components/schemas/Brand")
     *     )
     * )
     */
    public function show($id)
    {
        return Brand::with(['outlets', 'products'])->findOrFail($id);
    }

    /**
     * @OA\Put(
     *     path="/api/brands/{id}",
     *     tags={"Brands"},
     *     summary="Update a brand",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="brandName", type="string"),
     *             @OA\Property(property="logo", type="string"),
     *             @OA\Property(property="banner", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Brand updated",
     *         @OA\JsonContent(ref="#/components/schemas/Brand")
     *     )
     * )
     */
    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);
        $brand->update($request->only(['brandName', 'logo', 'banner']));
        return $brand;
    }

    /**
     * @OA\Delete(
     *     path="/api/brands/{id}",
     *     tags={"Brands"},
     *     summary="Delete a brand",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=204,
     *         description="Brand deleted"
     *     )
     * )
     */
    public function destroy($id)
    {
        Brand::destroy($id);
        return response()->json(['message' => 'Brand deleted']);
    }

    /**
     * @OA\Get(
     *     path="/api/brands/report/distance/{place}",
     *     tags={"Brand Distance Report"},
     *     summary="Brand outlet distance report from a place",
     *     description="Display brand outlets with total products and distance from a reference place",
     *
     *     @OA\Parameter(
     *         name="place",
     *         in="path",
     *         required=true,
     *         description="Reference place name (e.g. Monas)",
     *         @OA\Schema(type="string", example="monas")
     *     ),
     *
     *     @OA\Parameter(
     *         name="brandId",
     *         in="query",
     *         description="Filter result by brand ID",
     *         required=false,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *
     *     @OA\Parameter(
     *         name="sort",
     *         in="query",
     *         description="Sort by distance",
     *         required=false,
     *         @OA\Schema(type="string", enum={"asc","desc"}, example="asc")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Distance report result",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 type="object",
     *                 @OA\Property(property="brandId", type="integer", example=1),
     *                 @OA\Property(property="brand_name", type="string", example="Kopi Nusantara"),
     *                 @OA\Property(property="outlet_name", type="string", example="Kopi Nusantara - Sudirman"),
     *                 @OA\Property(property="address", type="string", example="Sudirman, Jakarta"),
     *                 @OA\Property(property="latitude", type="number", example=-6.2088),
     *                 @OA\Property(property="longitude", type="number", example=106.8229),
     *                 @OA\Property(property="total_product", type="integer", example=18),
     *                 @OA\Property(property="place_name", type="string", example="Monas"),
     *                 @OA\Property(property="distance_km", type="number", example=2.52)
     *             )
     *         )
     *     )
     * )
     */
    public function distanceReportAll(string $place, Request $request, DistanceReportService $service)
    {
        return $service->getDistanceReportAll(
            placeName: $place,
            brandId: $request->query('brandId'),
            sort: $request->query('sort', 'asc')
        );
    }

    /**
     * @OA\Get(
     *     path="/api/brands/{brandId}/report/distance/{place}",
     *     tags={"Brand Distance Report"},
     *     summary="Get distance report for a single brand from a place",
     *     @OA\Parameter(
     *         name="brandId",
     *         in="path",
     *         required=true,
     *         example=1
     *     ),
     *     @OA\Parameter(
     *         name="place",
     *         in="path",
     *         required=true,
     *         example="Monas"
     *     ),
     *     @OA\Parameter(
     *         name="sort",
     *         in="query",
     *         required=false,
     *         example="desc"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Distance report for selected brand"
     *     )
     * )
     */
    public function distanceReportByBrand(Request $request, int $brandId, string $place, DistanceReportService $service)
    {

        return $service->getDistanceReportByBrand(
            brandId: $brandId,
            placeName: $place,
            sort: $request->sort ?? 'asc'
        );
    }
}
