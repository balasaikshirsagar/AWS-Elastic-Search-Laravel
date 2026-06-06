<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use OpenSearch\ClientBuilder;

class ElasticsearchService
{
    protected $client;
    protected string $prefix;

    public function __construct()
    {
        $this->prefix = config('elasticsearch.index_prefix', 'app');
        $this->client = $this->buildClient();
    }

    protected function buildClient()
    {
        $host    = rtrim(config('elasticsearch.host'), '/');
        $port    = config('elasticsearch.port', 9200);
        $hostUrl = $host . ':' . $port;

        $builder = ClientBuilder::create()->setHosts([$hostUrl]);

        // Basic Auth with master user (admin/password)
        if (config('elasticsearch.username') && config('elasticsearch.password')) {
            $builder->setBasicAuthentication(
                config('elasticsearch.username'),
                config('elasticsearch.password')
            );
        }

        // Disable SSL verification for dev
        $builder->setSSLVerification(false);

        return $builder->build();
    }

    public function client()
    {
        return $this->client;
    }

    public function indexName(string $alias): string
    {
        return "{$this->prefix}_{$alias}";
    }

    // ── Index Management ──────────────────────────────────────────────

    public function indexExists(string $alias): bool
    {
        return $this->client->indices()->exists([
            'index' => $this->indexName($alias)
        ]);
    }

    public function createIndex(string $alias, array $settings = [], array $mappings = []): array
    {
        $params = ['index' => $this->indexName($alias), 'body' => []];
        if ($settings) $params['body']['settings'] = $settings;
        if ($mappings) $params['body']['mappings'] = $mappings;
        return $this->client->indices()->create($params);
    }

    public function deleteIndex(string $alias): array
    {
        return $this->client->indices()->delete([
            'index' => $this->indexName($alias)
        ]);
    }

    public function getIndexStats(string $alias): array
    {
        return $this->client->indices()->stats([
            'index' => $this->indexName($alias)
        ]);
    }

    // ── Document CRUD ─────────────────────────────────────────────────

    public function indexDocument(string $alias, int|string $id, array $body): array
    {
        return $this->client->index([
            'index' => $this->indexName($alias),
            'id'    => $id,
            'body'  => $body,
        ]);
    }

    public function deleteDocument(string $alias, int|string $id): array
    {
        return $this->client->delete([
            'index' => $this->indexName($alias),
            'id'    => $id,
        ]);
    }

    public function bulkIndex(string $alias, array $documents): array
    {
        if (empty($documents)) return ['errors' => false, 'items' => []];

        $body = [];
        foreach ($documents as $doc) {
            $body[] = ['index' => [
                '_index' => $this->indexName($alias),
                '_id'    => $doc['id']
            ]];
            $body[] = $doc;
        }

        return $this->client->bulk(['body' => $body]);
    }

    // ── Search ────────────────────────────────────────────────────────

    public function searchProducts(
        string $keyword = '',
        array  $filters = [],
        string $sortBy  = 'relevance',
        int    $page    = 1,
        int    $perPage = 12,
    ): array {
        $from   = ($page - 1) * $perPage;
        $must   = [];
        $filter = [];

        if (!empty(trim($keyword))) {
            $must[] = [
                'multi_match' => [
                    'query'     => $keyword,
                    'fields'    => ['name^3', 'name.autocomplete^2', 'category^2', 'description', 'tags^2', 'brand^1.5'],
                    'type'      => 'best_fields',
                    'fuzziness' => 'AUTO',
                ],
            ];
        } else {
            $must[] = ['match_all' => (object)[]];
        }

        if (!empty($filters['category'])) {
            $filter[] = ['term' => ['category.keyword' => $filters['category']]];
        }
        if (!empty($filters['brand'])) {
            $filter[] = ['term' => ['brand.keyword' => $filters['brand']]];
        }
        if (!empty($filters['in_stock'])) {
            $filter[] = ['term' => ['in_stock' => true]];
        }
        if (!empty($filters['tag'])) {
            $filter[] = ['term' => ['tags' => $filters['tag']]];
        }

        $priceRange = [];
        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $priceRange['gte'] = (float) $filters['min_price'];
        }
        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $priceRange['lte'] = (float) $filters['max_price'];
        }
        if ($priceRange) {
            $filter[] = ['range' => ['price' => $priceRange]];
        }

        $sort = match ($sortBy) {
            'price_asc'  => [['price' => 'asc'],  '_score'],
            'price_desc' => [['price' => 'desc'], '_score'],
            'name'       => [['name.keyword' => 'asc']],
            'newest'     => [['created_at' => 'desc']],
            'rating'     => [['rating' => 'desc'], '_score'],
            default      => ['_score', ['created_at' => 'desc']],
        };

        $body = [
            'from'  => $from,
            'size'  => $perPage,
            'query' => ['bool' => ['must' => $must, 'filter' => $filter]],
            'sort'  => $sort,
            'aggs'  => [
                'categories'     => ['terms' => ['field' => 'category.keyword', 'size' => 30]],
                'brands'         => ['terms' => ['field' => 'brand.keyword',    'size' => 30]],
                'price_stats'    => ['stats' => ['field' => 'price']],
                'in_stock_count' => ['filter' => ['term' => ['in_stock' => true]]],
                'tags'           => ['terms' => ['field' => 'tags', 'size' => 20]],
            ],
        ];

        if (!empty(trim($keyword))) {
            $body['highlight'] = [
                'fields'    => [
                    'name'        => ['number_of_fragments' => 0],
                    'description' => ['number_of_fragments' => 1, 'fragment_size' => 160],
                ],
                'pre_tags'  => ['<mark>'],
                'post_tags' => ['</mark>'],
            ];
        }

        try {
            $response = $this->client->search([
                'index' => $this->indexName('products'),
                'body'  => $body,
            ]);

            return $this->formatResponse($response, $page, $perPage);
        } catch (\Throwable $e) {
            Log::error('[ES] searchProducts: ' . $e->getMessage());
            return $this->emptyResponse($page, $perPage);
        }
    }

    public function autocomplete(string $query, int $size = 8): array
    {
        if (strlen(trim($query)) < 2) return [];

        try {
            $response = $this->client->search([
                'index' => $this->indexName('products'),
                'body'  => [
                    'size'    => $size,
                    '_source' => ['id', 'name', 'category', 'price', 'image_url', 'brand'],
                    'query'   => [
                        'multi_match' => [
                            'query'  => $query,
                            'fields' => ['name.autocomplete^2', 'name^1.5', 'category'],
                        ],
                    ],
                    'highlight' => [
                        'fields'    => ['name' => ['number_of_fragments' => 0]],
                        'pre_tags'  => ['<b>'],
                        'post_tags' => ['</b>'],
                    ],
                ],
            ]);

            return array_map(function (array $hit): array {
                $src = $hit['_source'];
                $src['highlighted_name'] = $hit['highlight']['name'][0] ?? $src['name'];
                return $src;
            }, $response['hits']['hits'] ?? []);
        } catch (\Throwable $e) {
            Log::warning('[ES] autocomplete: ' . $e->getMessage());
            return [];
        }
    }

    protected function formatResponse(array $response, int $page, int $perPage): array
    {
        $hits  = $response['hits']['hits'] ?? [];
        $total = $response['hits']['total']['value'] ?? 0;
        $aggs  = $response['aggregations'] ?? [];

        $products = array_map(function (array $hit): array {
            $doc = $hit['_source'];
            $doc['_score']     = $hit['_score'];
            $doc['_highlight'] = $hit['highlight'] ?? [];
            return $doc;
        }, $hits);

        return [
            'products'    => $products,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => (int) ceil($total / max(1, $perPage)),
            'facets'      => [
                'categories'  => $aggs['categories']['buckets'] ?? [],
                'brands'      => $aggs['brands']['buckets'] ?? [],
                'price_stats' => $aggs['price_stats'] ?? [],
                'in_stock'    => $aggs['in_stock_count']['doc_count'] ?? 0,
                'tags'        => $aggs['tags']['buckets'] ?? [],
            ],
        ];
    }

    protected function emptyResponse(int $page, int $perPage): array
    {
        return [
            'products' => [], 'total' => 0, 'page' => $page,
            'per_page' => $perPage, 'total_pages' => 0,
            'facets'   => ['categories' => [], 'brands' => [], 'price_stats' => [], 'in_stock' => 0, 'tags' => []],
        ];
    }
}