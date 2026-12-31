<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $status = $this->input('status');
        $product = $this->route('product');

        if ($product instanceof Product) {
            if (! $user->can('update', $product)) {
                return false;
            }

            if ($status === 'published' && $product->status !== 'published') {
                return $user->can('publish', Product::class);
            }

            if ($status === 'draft' && $product->status === 'published') {
                return $user->can('unpublish', Product::class);
            }

            return true;
        }

        return $user->can('create', Product::class)
            && ($status !== 'published' || $user->can('publish', Product::class));
    }

    protected function prepareForValidation(): void
    {
        $routeProduct = $this->route('product');
        $product = $routeProduct instanceof Product ? $routeProduct : null;
        $slug = Str::slug((string) ($this->input('slug') ?: $this->input('title', '')));
        $baseSlug = $slug;
        $suffix = 1;
        while (DB::table('products')->where('slug', $slug)
            ->when($product instanceof Product, fn ($query) => $query->where('id', '!=', $product->id))
            ->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }
        $this->merge(['slug' => $slug]);
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $routeProduct = $this->route('product');
        $product = $routeProduct instanceof Product ? $routeProduct : null;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($product)],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($product)],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'product_type' => ['required', Rule::in(['simple', 'variable'])],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lte:price'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'stock_status' => ['required', Rule::in(['in_stock', 'out_of_stock', 'backorder'])],
            'featured_media_id' => ['nullable', 'integer', Rule::exists('uploads', 'id')],
            'featured_image' => ['nullable', 'image', 'max:10240'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'category_ids' => ['sometimes', 'array'],
            'category_ids.*' => ['integer', 'distinct', Rule::exists('product_categories', 'id')->whereNull('deleted_at')],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'distinct', Rule::exists('product_tags', 'id')->whereNull('deleted_at')],
        ];
    }
}
