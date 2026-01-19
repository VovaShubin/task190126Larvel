<?php

namespace App\OpenApi;

use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="Products API",
 *     version="1.0.0",
 *     description="API для поиска и фильтрации товаров."
 * )
 *
 * @OA\Server(
 *     url="/",
 *     description="Default server"
 * )
 */
final class OpenApiSpec
{
    // Intentionally empty: annotations only.
}

