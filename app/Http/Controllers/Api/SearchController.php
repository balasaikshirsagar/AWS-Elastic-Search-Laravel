<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ElasticsearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __construct(protected ElasticsearchService $es) {}

    // GET /api/search?q=laptop&category=Electronics&sort=price_asc&page=1
    public function search(Request $request): JsonResponse
    {
        $keyword = trim($request->input('q', ''));
        $perPage = min(50, max(1, (int) $request->input('per_page', 12)));
        $page    = max(1, (int) $request->input('page', 1));
        $filters = array_filter([
            'category'  => $request->input('category'),
            'brand'     => $request->input('brand'),
            'min_price' => $request->input('min_price'),
            'max_price' => $request->input('max_price'),
            'in_stock'  => $request->boolean('in_stock') ?: null,
            'tag'       => $request->input('tag'),
        ]);

        $results = $this->es->searchProducts($keyword, $filters, $request->input('sort', 'relevance'), $page, $perPage);

        return response()->json(['success' => true, 'data' => $results]);
    }

    // GET /api/autocomplete?q=lap
    public function autocomplete(Request $request): JsonResponse
    {
        $suggestions = $this->es->autocomplete(trim($request->input('q', '')), 8);
        return response()->json(['suggestions' => $suggestions]);
    }

    // GET /api/products/{id}
    public function show(int $id): JsonResponse
    {
        return response()->json(['success' => true, 'data' => Product::findOrFail($id)]);
    }

    // POST /api/products
    public function store(Request $request): JsonResponse
    {
        $data    = $request->validate([
            'name' => 'required|string', 'description' => 'required|string',
            'category' => 'required|string', 'brand' => 'nullable|string',
            'tags' => 'nullable|array', 'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0', 'rating' => 'nullable|numeric|min:0|max:5',
            'sku' => 'nullable|string|unique:products', 'image_url' => 'nullable|url',
        ]);
        $product = Product::create($data);
        return response()->json(['success' => true, 'data' => $product], 201);
    }

    // PUT /api/products/{id}
    public function update(Request $request, int $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $product->update($request->validate([
            'name' => 'sometimes|string', 'description' => 'sometimes|string',
            'category' => 'sometimes|string', 'brand' => 'nullable|string',
            'tags' => 'nullable|array', 'price' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|integer|min:0', 'rating' => 'nullable|numeric|min:0|max:5',
            'sku' => 'nullable|string|unique:products,sku,' . $id, 'image_url' => 'nullable|url',
        ]));
        return response()->json(['success' => true, 'data' => $product]);
    }

    // DELETE /api/products/{id}
    public function destroy(int $id): JsonResponse
    {
        Product::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Product deleted.']);
    }
}