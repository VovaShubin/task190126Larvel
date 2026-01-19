<?php

namespace App\OpenApi\Schemas;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *   schema="Product",
 *   type="object",
 *   required={"id","name","price","category_id","in_stock","rating","created_at","updated_at"},
 *   @OA\Property(property="id", type="integer", example=1),
 *   @OA\Property(property="name", type="string", example="Apple iPhone 15"),
 *   @OA\Property(property="price", type="string", example="999.99", description="Decimal (string)"),
 *   @OA\Property(property="category_id", type="integer", example=3),
 *   @OA\Property(property="in_stock", type="boolean", example=true),
 *   @OA\Property(property="rating", type="number", format="float", minimum=0, maximum=5, example=4.7),
 *   @OA\Property(property="created_at", type="string", format="date-time", example="2026-01-19T12:00:00Z"),
 *   @OA\Property(property="updated_at", type="string", format="date-time", example="2026-01-19T12:00:00Z")
 * )
 */
final class ProductSchema
{
    // Intentionally empty: annotations only.
}

