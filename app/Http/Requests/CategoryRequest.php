<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $routeCategory = $this->route('category');
        $category = $routeCategory instanceof Category ? $routeCategory : null;

        if ($category instanceof Category) {
            return $user?->can('update', $category) ?? false;
        }

        return $user?->can('create', Category::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $slug = Str::slug((string) ($this->input('slug') ?: $this->input('name', '')));
        $baseSlug = $slug;
        $suffix = 1;
        $routeCategory = $this->route('category');
        $category = $routeCategory instanceof Category ? $routeCategory : null;

        while (DB::table('categories')->where('slug', $slug)
            ->when($category instanceof Category, fn ($query) => $query->where('id', '!=', $category->id))
            ->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        $this->merge(['slug' => $slug]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $routeCategory = $this->route('category');
        $category = $routeCategory instanceof Category ? $routeCategory : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($category?->id)],
            'description' => ['nullable', 'string'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                Rule::notIn([$category?->id]),
            ],
        ];
    }
}
