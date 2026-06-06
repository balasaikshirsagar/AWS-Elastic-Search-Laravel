<?php

namespace App\Observers;

use App\Models\Product;
use App\Services\ProductIndexService;
use Illuminate\Support\Facades\Log;

class ProductObserver
{
    public function __construct(protected ProductIndexService $indexService) {}

    public function created(Product $product): void
    {
        $this->sync($product, 'created');
    }

    public function updated(Product $product): void
    {
        $this->sync($product, 'updated');
    }

    public function deleted(Product $product): void
    {
        try {
            $this->indexService->removeProduct($product->id);
        } catch (\Throwable $e) {
            Log::warning("[ES] Failed to remove #{$product->id}: " . $e->getMessage());
        }
    }

    public function restored(Product $product): void
    {
        $this->sync($product, 'restored');
    }

    private function sync(Product $product, string $event): void
    {
        try {
            $this->indexService->indexProduct($product);
        } catch (\Throwable $e) {
            // Never break the main app because ES failed
            Log::warning("[ES] Failed to index #{$product->id} on {$event}: " . $e->getMessage());
        }
    }
}