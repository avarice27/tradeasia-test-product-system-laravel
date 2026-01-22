<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicProductController extends Controller
{
    /**
     * List active products for public API
     */
    public function index(Request $request): JsonResponse
    {
        $locale = $request->get('lang', 'en');
        
        $query = Product::active();

        // Search
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('hs_code', 'like', "%{$search}%")
                  ->orWhere('cas_number', 'like', "%{$search}%");
            });
        }

        $perPage = $request->get('per_page', 20);
        $products = $query->orderBy('created_at', 'desc')->paginate($perPage);

        $data = collect($products->items())->map(function ($product) use ($locale) {
            return $this->formatProduct($product, $locale);
        });

        return response()->json([
            'success' => true,
            'data' => $data,
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ]
        ]);
    }

    /**
     * Get single product by ID or slug
     */
    public function show(Request $request, string $identifier): JsonResponse
    {
        $locale = $request->get('lang', 'en');
        
        // Check if identifier is numeric (ID) or string (slug)
        if (is_numeric($identifier)) {
            $product = Product::active()->findOrFail($identifier);
        } else {
            $product = Product::active()->where('slug', $identifier)->firstOrFail();
        }

        return response()->json([
            'success' => true,
            'data' => $this->formatProductFull($product, $locale)
        ]);
    }

    /**
     * Format product for public API (list view)
     */
    private function formatProduct(Product $product, string $locale): array
    {
        return [
            'id' => $product->id,
            'name' => $product->getLocalizedField('name', $locale),
            'slug' => $product->slug,
            'hs_code' => $product->hs_code,
            'cas_number' => $product->cas_number,
            'image_url' => $product->image_url,
            'description' => $product->getLocalizedField('description', $locale),
        ];
    }

    /**
     * Format product with full details
     */
    private function formatProductFull(Product $product, string $locale): array
    {
        return [
            'id' => $product->id,
            'name' => $product->getLocalizedField('name', $locale),
            'slug' => $product->slug,
            'hs_code' => $product->hs_code,
            'cas_number' => $product->cas_number,
            'image_url' => $product->image_url,
            'description' => $product->getLocalizedField('description', $locale),
            'application' => $product->getLocalizedField('application', $locale),
            'meta' => [
                'meta_title' => $product->getLocalizedField('meta_title', $locale),
                'meta_keyword' => $product->getLocalizedField('meta_keyword', $locale),
                'meta_description' => $product->getLocalizedField('meta_description', $locale),
            ]
        ];
    }
}
