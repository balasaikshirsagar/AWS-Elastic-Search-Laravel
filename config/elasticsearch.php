<?php

return [

    'host'        => env('OPENSEARCH_HOST', 'http://localhost'),
    'port'        => env('OPENSEARCH_PORT', 9200),
    'scheme'      => env('OPENSEARCH_SCHEME', 'http'),
    'aws_signing' => (bool) env('OPENSEARCH_AWS_SIGNING', false),
    'aws_region'  => env('AWS_DEFAULT_REGION', 'us-east-1'),
    'index_prefix' => env('OPENSEARCH_INDEX_PREFIX', 'app'),

    'username'    => env('OPENSEARCH_USERNAME', ''),
'password'    => env('OPENSEARCH_PASSWORD', ''),

    'indices' => [
        'products' => [
            'name' => 'products',

            'settings' => [
                'number_of_shards'   => 1,
                'number_of_replicas' => 2,
                'analysis' => [
                    'filter' => [
                        'autocomplete_filter' => [
                            'type'     => 'edge_ngram',
                            'min_gram' => 2,
                            'max_gram' => 20,
                        ],
                        'english_stemmer' => [
                            'type'     => 'stemmer',
                            'language' => 'english',
                        ],
                    ],
                    'analyzer' => [
                        'autocomplete_analyzer' => [
                            'type'      => 'custom',
                            'tokenizer' => 'standard',
                            'filter'    => ['lowercase', 'autocomplete_filter'],
                        ],
                        'search_analyzer' => [
                            'type'      => 'custom',
                            'tokenizer' => 'standard',
                            'filter'    => ['lowercase'],
                        ],
                        'english_analyzer' => [
                            'type'      => 'custom',
                            'tokenizer' => 'standard',
                            'filter'    => ['lowercase', 'english_stemmer'],
                        ],
                    ],
                ],
            ],

            'mappings' => [
                'properties' => [
                    'id'          => ['type' => 'integer'],
                    'name'        => [
                        'type'     => 'text',
                        'analyzer' => 'english_analyzer',
                        'fields'   => [
                            'keyword'      => ['type' => 'keyword', 'ignore_above' => 256],
                            'autocomplete' => [
                                'type'            => 'text',
                                'analyzer'        => 'autocomplete_analyzer',
                                'search_analyzer' => 'search_analyzer',
                            ],
                        ],
                    ],
                    'description' => ['type' => 'text', 'analyzer' => 'english_analyzer'],
                    'category'    => [
                        'type'   => 'text',
                        'fields' => ['keyword' => ['type' => 'keyword']],
                    ],
                    'brand'       => [
                        'type'   => 'text',
                        'fields' => ['keyword' => ['type' => 'keyword']],
                    ],
                    'tags'        => ['type' => 'keyword'],
                    'price'       => ['type' => 'float'],
                    'stock'       => ['type' => 'integer'],
                    'in_stock'    => ['type' => 'boolean'],
                    'rating'      => ['type' => 'float'],
                    'sku'         => ['type' => 'keyword'],
                    'image_url'   => ['type' => 'keyword', 'index' => false],
                    'created_at'  => ['type' => 'date'],
                    'updated_at'  => ['type' => 'date'],
                ],
            ],
        ],
    ],
];