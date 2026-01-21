<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Outlet;

/**
 * @OA\Tag(
 *     name="Outlets",
 *     description="Outlet management"
 * )
 */
class OutletController extends Controller
{

    /**
     * @OA\Get(
     *     path="/api/outlets",
     *     tags={"Outlets"},
     *     summary="Get all outlets",
     *     @OA\Response(
     *         response=200,
     *         description="List of outlets",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Outlet"))
     *     )
     * )
     */

    public function index()
    {
        return Outlet::all();
    }

    /**
     * @OA\Post(
     *     path="/api/outlets",
     *     tags={"Outlets"},
     *     summary="Create a new outlet",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"brandId","name","address","latitude","longitude"},
     *             @OA\Property(property="brandId", type="integer", example=1),
     *             @OA\Property(property="outletName", type="string", example="Outlet A"),
     *             @OA\Property(property="picture", type="string", example="outlet.jpg"),
     *             @OA\Property(property="address", type="string", example="123 Main St"),
     *             @OA\Property(property="latitude", type="number", format="float", example=-6.1751),
     *             @OA\Property(property="longitude", type="number", format="float", example=106.8650)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Outlet created",
     *         @OA\JsonContent(ref="#/components/schemas/Outlet")
     *     )
     * )
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brandId'   => 'required|exists:brands,brandId',
            'outletName'      => 'required|string',
            'picture'   => 'nullable|string',
            'address'   => 'required|string',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        return Outlet::create($validated);
    }


    /**
     * @OA\Get(
     *     path="/api/outlets/{id}",
     *     tags={"Outlets"},
     *     summary="Get a specific outlet",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Outlet details",
     *         @OA\JsonContent(ref="#/components/schemas/Outlet")
     *     ),
     *     @OA\Response(response=404, description="Outlet not found")
     * )
     */
    public function show($id)
    {
        return Outlet::findOrFail($id);
    }

    /**
     * @OA\Put(
     *     path="/api/outlets/{id}",
     *     tags={"Outlets"},
     *     summary="Update an outlet",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="brandId", type="integer", example=1),
     *             @OA\Property(property="outletName", type="string", example="Updated Outlet"),
     *             @OA\Property(property="picture", type="string", example="updated.jpg"),
     *             @OA\Property(property="address", type="string", example="456 New St"),
     *             @OA\Property(property="latitude", type="number", format="float", example=-6.2000),
     *             @OA\Property(property="longitude", type="number", format="float", example=106.8000)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Outlet updated",
     *         @OA\JsonContent(ref="#/components/schemas/Outlet")
     *     ),
     *     @OA\Response(response=404, description="Outlet not found")
     * )
     */
    public function update(Request $request, $id)
    {
        $outlet = Outlet::findOrFail($id);
        $outlet->update($request->all());
        return $outlet;
    }

/**
     * @OA\Delete(
     *     path="/api/outlets/{id}",
     *     tags={"Outlets"},
     *     summary="Delete an outlet",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(response=200, description="Outlet deleted"),
     *     @OA\Response(response=404, description="Outlet not found")
     * )
     */
    public function destroy($id)
    {
        Outlet::destroy($id);
        return response()->json(['message' => 'Outlet deleted']);
    }
}
