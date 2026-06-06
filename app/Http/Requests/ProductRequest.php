<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('product') ?? $this->route('id');

        return [
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'required|string|max:100',
            'brand'       => 'nullable|string|max:100',
            'tags'        => 'nullable|array',
            'tags.*'      => 'string|max:50',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'rating'      => 'nullable|numeric|min:0|max:5',
            'sku'         => 'nullable|string|max:100|unique:products,sku,' . ($id ?? 'NULL'),
            'image_url'   => 'nullable|url',
        ];
    }
}