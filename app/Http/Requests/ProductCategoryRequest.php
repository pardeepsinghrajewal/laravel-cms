<?php

namespace App\Http\Requests;

use App\Models\ProductCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $category = $this->route('category');

        if ($category instanceof ProductCategory) {
            return $user?->can('update', $category) ?? false;
        }

        return $user?->can('create', ProductCategory::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $routeCategory = $this->route('category');
        $category = $routeCategory instanceof ProductCategory ? $routeCategory : null;
        $slug = Str::slug((string) ($this->input('slug') ?: $this->input('name', '')));
        $baseSlug = $slug;
        $suffix = 1;
        while (DB::table('product_categories')->where('slug', $slug)
            ->when($category instanceof ProductCategory, fn ($query) => $query->where('id', '!=', $category->id))
            ->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }
        $this->merge(['slug' => $slug]);
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $routeCategory = $this->route('category');
        $category = $routeCategory instanceof ProductCategory ? $routeCategory : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('product_categories', 'slug')->ignore($category)],
            'description' => ['nullable', 'string'],
            'parent_id' => [
                'nullable', 'integer',
                Rule::exists('product_categories', 'id')->whereNull('deleted_at'),
                Rule::notIn([$category?->id]),
            ],
        ];
    }
}
