<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Place;

/**
 * @OA\Tag(
 *     name="Places",
 *     description="Place management"
 * )
 */
class PlaceController extends Controller
{

/**
 * @OA\Get(
 *     path="/api/places",
 *     tags={"Places"},
 *     summary="Get all places",
 *     description="Retrieve all places",
 *     @OA\Response(
 *         response=200,
 *         description="List of places",
 *         @OA\JsonContent(
 *             type="array",
 *             @OA\Items(ref="#/components/schemas/Place")
 *         )
 *     )
 * )
 */
    public function index()
    {
        return Place::all();
    }

/**
 * @OA\Post(
 *     path="/api/places",
 *     tags={"Places"},
 *     summary="Create a place",
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"placeName","latitude","longitude"},
 *             @OA\Property(property="placeName", type="string", example="Monas"),
 *             @OA\Property(property="latitude", type="number", example=-6.175392),
 *             @OA\Property(property="longitude", type="number", example=106.827153),
 *             @OA\Property(property="is_active", type="boolean", example=true)
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Place created",
 *         @OA\JsonContent(ref="#/components/schemas/Place")
 *     )
 * )
 */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'placeName'      => 'required|string',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'is_active' => 'boolean',
        ]);

        return Place::create($validated);
    }

/**
 * @OA\Get(
 *     path="/api/places/{id}",
 *     tags={"Places"},
 *     summary="Get place detail",
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Place detail",
 *         @OA\JsonContent(ref="#/components/schemas/Place")
 *     )
 * )
 */
    public function show($id)
    {
        return Place::findOrFail($id);
    }

/**
 * @OA\Put(
 *     path="/api/places/{id}",
 *     tags={"Places"},
 *     summary="Update a place",
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\RequestBody(
 *         @OA\JsonContent(
 *             @OA\Property(property="placeName", type="string"),
 *             @OA\Property(property="latitude", type="number"),
 *             @OA\Property(property="longitude", type="number"),
 *             @OA\Property(property="is_active", type="boolean")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Place updated",
 *         @OA\JsonContent(ref="#/components/schemas/Place")
 *     )
 * )
 */
    public function update(Request $request, $id)
    {
        $place = Place::findOrFail($id);
        $place->update($request->all());
        return $place;
    }

/**
 * @OA\Delete(
 *     path="/api/places/{id}",
 *     tags={"Places"},
 *     summary="Delete a place",
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\Response(
 *         response=204,
 *         description="Place deleted"
 *     )
 * )
 */
    public function destroy($id)
    {
        Place::destroy($id);
        return response()->json(['message' => 'Place deleted']);
    }
}
