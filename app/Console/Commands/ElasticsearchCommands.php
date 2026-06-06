<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\ElasticsearchService;
use App\Services\ProductIndexService;
use Illuminate\Console\Command;

// ── es:create-index ───────────────────────────────────────────────────────────
class CreateIndexCommand extends Command
{
    protected $signature   = 'es:create-index';
    protected $description = 'Create the products Elasticsearch index';

    public function handle(ProductIndexService $service): int
    {
        if ($service->indexExists()) {
            $this->warn('Index already exists. Use es:reindex to rebuild it.');
            return self::FAILURE;
        }
        $this->info('Creating index...');
        $service->createIndex();
        $this->info('✓ Index created successfully.');
        return self::SUCCESS;
    }
}

// ── es:drop-index ─────────────────────────────────────────────────────────────
class DropIndexCommand extends Command
{
    protected $signature   = 'es:drop-index';
    protected $description = 'Drop the products Elasticsearch index';

    public function handle(ProductIndexService $service): int
    {
        if (!$service->indexExists()) {
            $this->warn('Index does not exist.');
            return self::FAILURE;
        }
        if (!$this->confirm('This deletes ALL indexed data. Continue?')) {
            return self::SUCCESS;
        }
        $service->dropIndex();
        $this->info('✓ Index dropped.');
        return self::SUCCESS;
    }
}

// ── es:sync-products ──────────────────────────────────────────────────────────
class SyncProductsCommand extends Command
{
    protected $signature   = 'es:sync-products {--chunk=200}';
    protected $description = 'Bulk sync all MySQL products into Elasticsearch';

    public function handle(ProductIndexService $service): int
    {
        if (!$service->indexExists()) {
            $this->error('Index not found. Run: php artisan es:create-index');
            return self::FAILURE;
        }

        $total = Product::count();
        $this->info("Syncing {$total} products...");
        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $result = $service->syncAll((int) $this->option('chunk'), function (int $done) use ($bar) {
            $bar->setProgress($done);
        });

        $bar->finish();
        $this->newLine(2);
        $this->info("✓ Indexed: {$result['indexed']}  |  Errors: {$result['errors']}");
        return self::SUCCESS;
    }
}

// ── es:reindex ────────────────────────────────────────────────────────────────
class ReIndexCommand extends Command
{
    protected $signature   = 'es:reindex';
    protected $description = 'Drop, recreate and fully resync the products index';

    public function handle(ProductIndexService $service): int
    {
        if ($service->indexExists()) {
            $this->line('Dropping old index...');
            $service->dropIndex();
        }
        $this->line('Creating fresh index...');
        $service->createIndex();

        $total = Product::count();
        $bar   = $this->output->createProgressBar($total);
        $bar->start();

        $result = $service->syncAll(200, fn($done) => $bar->setProgress($done));

        $bar->finish();
        $this->newLine(2);
        $this->info("✓ Re-index complete. Indexed: {$result['indexed']}, Errors: {$result['errors']}");
        return self::SUCCESS;
    }
}

// ── es:stats ──────────────────────────────────────────────────────────────────
class IndexStatsCommand extends Command
{
    protected $signature   = 'es:stats';
    protected $description = 'Show Elasticsearch index statistics';

    public function handle(ElasticsearchService $es, ProductIndexService $service): int
    {
        if (!$service->indexExists()) {
            $this->warn('Index does not exist.');
            return self::FAILURE;
        }

        $stats  = $es->getIndexStats('products');
        $index  = $stats['indices'][$es->indexName('products')] ?? [];
        $docs   = $index['primaries']['docs']['count'] ?? 'N/A';
        $bytes  = $index['primaries']['store']['size_in_bytes'] ?? 0;
        $size   = $bytes > 0 ? round($bytes / 1024 / 1024, 2) . ' MB' : 'N/A';

        $this->table(['Metric', 'Value'], [
            ['Index Name',   $es->indexName('products')],
            ['ES Documents', $docs],
            ['Index Size',   $size],
            ['MySQL Count',  Product::count()],
        ]);

        return self::SUCCESS;
    }
}