<?php

namespace App\Services;

use App\Models\Product;

class ProductIndexService
{
    public function __construct(protected ElasticsearchService $es) {}

    public function createIndex(): array
    {
        $cfg = config('elasticsearch.indices.products');
        return $this->es->createIndex('products', $cfg['settings'] ?? [], $cfg['mappings'] ?? []);
    }

    public function dropIndex(): array
    {
        return $this->es->deleteIndex('products');
    }

    public function indexExists(): bool
    {
        return $this->es->indexExists('products');
    }

    public function indexProduct(Product $product): array
    {
        return $this->es->indexDocument('products', $product->id, $this->toDocument($product));
    }

    public function removeProduct(int|string $id): array
    {
        return $this->es->deleteDocument('products', $id);
    }

    public function syncAll(int $chunkSize = 200, ?callable $onProgress = null): array
    {
        $totalIndexed = 0;
        $totalErrors  = 0;

        Product::query()->chunk($chunkSize, function ($products) use (&$totalIndexed, &$totalErrors, $onProgress) {
            $docs   = $products->map(fn($p) => $this->toDocument($p))->toArray();
            $result = $this->es->bulkIndex('products', $docs);

            if (!empty($result['errors'])) {
                foreach ($result['items'] ?? [] as $item) {
                    if (!empty($item['index']['error'])) $totalErrors++;
                }
            }

            $totalIndexed += count($docs);
            if ($onProgress) $onProgress($totalIndexed, $totalErrors);
        });

        return ['indexed' => $totalIndexed, 'errors' => $totalErrors];
    }

    public function toDocument(Product $product): array
    {
        return [
            'id'          => $product->id,
            'name'        => $product->name,
            'description' => $product->description,
            'category'    => $product->category,
            'brand'       => $product->brand,
            'tags'        => $product->tags ?? [],
            'price'       => round((float) $product->price, 2),
            'stock'       => (int) $product->stock,
            'in_stock'    => $product->stock > 0,
            'rating'      => round((float) $product->rating, 1),
            'sku'         => $product->sku,
            'image_url'   => $product->image_url,
            'created_at'  => $product->created_at?->toIso8601String(),
            'updated_at'  => $product->updated_at?->toIso8601String(),
        ];
    }
}