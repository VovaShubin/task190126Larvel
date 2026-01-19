<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ProductIndexRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(ProductIndexRequest $request)
    {
        $validated = $request->validated();

        $query = Product::query();

        if (!empty($validated['q'])) {
            $q = (string) $validated['q'];
            $query->where('name', 'like', '%'.$q.'%');
        }

        if (array_key_exists('price_from', $validated)) {
            $query->where('price', '>=', $validated['price_from']);
        }

        if (array_key_exists('price_to', $validated)) {
            $query->where('price', '<=', $validated['price_to']);
        }

        if (array_key_exists('category_id', $validated)) {
            $query->where('category_id', $validated['category_id']);
        }

        if (array_key_exists('in_stock', $validated)) {
            $query->where('in_stock', $request->boolean('in_stock'));
        }

        if (array_key_exists('rating_from', $validated)) {
            $query->where('rating', '>=', $validated['rating_from']);
        }

        $sort = $validated['sort'] ?? 'newest';

        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating_desc' => $query->orderBy('rating', 'desc'),
            default => $query->orderBy('created_at', 'desc'),
        };

        $perPage = (int) ($validated['per_page'] ?? 15);

        $paginator = $query->paginate($perPage)->appends($request->query());

        return ProductResource::collection($paginator);
    }
}
