<?php

namespace App\Swagger;

/**
 * @OA\Schema(
 *     schema="Brand",
 *     type="object",
 *     @OA\Property(property="brandId", type="integer"),
 *     @OA\Property(property="name", type="string"),
 *     @OA\Property(property="logo", type="string"),
 *     @OA\Property(property="banner", type="string")
 * )
 *
 * @OA\Schema(
 *     schema="Outlet",
 *     type="object",
 *     @OA\Property(property="outletId", type="integer"),
 *     @OA\Property(property="name", type="string"),
 *     @OA\Property(property="address", type="string"),
 *     @OA\Property(property="latitude", type="number"),
 *     @OA\Property(property="longitude", type="number"),
 *     @OA\Property(property="picture", type="string"),
 *     @OA\Property(property="brandId", type="integer")
 * )
 *
 * @OA\Schema(
 *     schema="Product",
 *     type="object",
 *     @OA\Property(property="productId", type="integer"),
 *     @OA\Property(property="name", type="string"),
 *     @OA\Property(property="price", type="number"),
 *     @OA\Property(property="picture", type="string"),
 *     @OA\Property(property="brandId", type="integer")
 * )
 *
 * @OA\Schema(
 *     schema="Place",
 *     type="object",
 *     @OA\Property(property="placeId", type="integer"),
 *     @OA\Property(property="placeName", type="string"),
 *     @OA\Property(property="latitude", type="number"),
 *     @OA\Property(property="longitude", type="number"),
 *     @OA\Property(property="is_active", type="boolean")
 * )
 */
class Schemas {}
