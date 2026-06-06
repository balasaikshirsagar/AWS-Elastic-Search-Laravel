<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Services\ElasticsearchService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(protected ElasticsearchService $es) {}

    public function index(Request $request)
    {
        $keyword = trim($request->input('q', ''));
        $page    = max(1, (int) $request->input('page', 1));
        $sort    = $request->input('sort', 'relevance');
        $filters = array_filter([
            'category'  => $request->input('category'),
            'brand'     => $request->input('brand'),
            'min_price' => $request->input('min_price'),
            'max_price' => $request->input('max_price'),
            'in_stock'  => $request->boolean('in_stock') ?: null,
            'tag'       => $request->input('tag'),
        ]);

        $results = $this->es->searchProducts($keyword, $filters, $sort, $page, 12);

        return view('products.index', array_merge($results, [
            'keyword' => $keyword,
            'filters' => $filters,
            'sort'    => $sort,
        ]));
    }

    public function show(int $id)
    {
        return view('products.show', ['product' => Product::findOrFail($id)]);
    }

    public function create()
    {
        return view('products.create');
    }

    // Observer auto-indexes to ES after MySQL insert
    public function store(ProductRequest $request)
    {
        $product = Product::create($request->validated());
        return redirect()->route('products.show', $product->id)
            ->with('success', "Product created and indexed in Elasticsearch.");
    }

    public function edit(int $id)
    {
        return view('products.edit', ['product' => Product::findOrFail($id)]);
    }

    // Observer auto-updates ES after MySQL update
    public function update(ProductRequest $request, int $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->validated());
        return redirect()->route('products.show', $product->id)
            ->with('success', 'Product updated and re-indexed.');
    }

    // Observer auto-removes from ES after MySQL delete
    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $name    = $product->name;
        $product->delete();
        return redirect()->route('products.index')
            ->with('success', "\"{$name}\" deleted and removed from search index.");
    }
}