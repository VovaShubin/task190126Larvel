<?php

namespace App\OpenApi\Paths;

use OpenApi\Annotations as OA;

/**
 * @OA\PathItem(
 *   path="/api/products",
 *   @OA\Get(
 *     operationId="getProducts",
 *     tags={"Products"},
 *     summary="Список товаров",
 *     description="Возвращает список товаров с фильтрами, сортировкой и пагинацией.",
 *     @OA\Parameter(name="q", in="query", required=false, description="Поиск по подстроке в name", @OA\Schema(type="string")),
 *     @OA\Parameter(name="price_from", in="query", required=false, @OA\Schema(type="number", format="float", minimum=0)),
 *     @OA\Parameter(name="price_to", in="query", required=false, @OA\Schema(type="number", format="float", minimum=0)),
 *     @OA\Parameter(name="category_id", in="query", required=false, @OA\Schema(type="integer")),
 *     @OA\Parameter(name="in_stock", in="query", required=false, description="true/false", @OA\Schema(type="boolean")),
 *     @OA\Parameter(name="rating_from", in="query", required=false, @OA\Schema(type="number", format="float", minimum=0, maximum=5)),
 *     @OA\Parameter(
 *       name="sort",
 *       in="query",
 *       required=false,
 *       description="Допустимые значения: price_asc, price_desc, rating_desc, newest",
 *       @OA\Schema(type="string", enum={"price_asc","price_desc","rating_desc","newest"})
 *     ),
 *     @OA\Parameter(name="page", in="query", required=false, @OA\Schema(type="integer", minimum=1)),
 *     @OA\Parameter(name="per_page", in="query", required=false, @OA\Schema(type="integer", minimum=1, maximum=100, default=15)),
 *     @OA\Response(
 *       response=200,
 *       description="OK",
 *       @OA\JsonContent(
 *         @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Product")),
 *         @OA\Property(
 *           property="links",
 *           type="object",
 *           @OA\Property(property="first", type="string", nullable=true),
 *           @OA\Property(property="last", type="string", nullable=true),
 *           @OA\Property(property="prev", type="string", nullable=true),
 *           @OA\Property(property="next", type="string", nullable=true)
 *         ),
 *         @OA\Property(
 *           property="meta",
 *           type="object",
 *           @OA\Property(property="current_page", type="integer"),
 *           @OA\Property(property="from", type="integer", nullable=true),
 *           @OA\Property(property="last_page", type="integer"),
 *           @OA\Property(property="path", type="string"),
 *           @OA\Property(property="per_page", type="integer"),
 *           @OA\Property(property="to", type="integer", nullable=true),
 *           @OA\Property(property="total", type="integer")
 *         )
 *       )
 *     ),
 *     @OA\Response(response=422, description="Validation error")
 *   )
 * )
 */
final class ProductsPath
{
    // Intentionally empty: annotations only.
}

