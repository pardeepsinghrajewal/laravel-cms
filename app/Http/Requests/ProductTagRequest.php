<?php

namespace App\Http\Requests;

use App\Models\ProductTag;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $tag = $this->route('tag');

        if ($tag instanceof ProductTag) {
            return $user?->can('update', $tag) ?? false;
        }

        return $user?->can('create', ProductTag::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $routeTag = $this->route('tag');
        $tag = $routeTag instanceof ProductTag ? $routeTag : null;
        $slug = Str::slug((string) ($this->input('slug') ?: $this->input('name', '')));
        $baseSlug = $slug;
        $suffix = 1;
        while (DB::table('product_tags')->where('slug', $slug)
            ->when($tag instanceof ProductTag, fn ($query) => $query->where('id', '!=', $tag->id))
            ->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }
        $this->merge(['slug' => $slug]);
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $routeTag = $this->route('tag');
        $tag = $routeTag instanceof ProductTag ? $routeTag : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('product_tags', 'slug')->ignore($tag)],
            'description' => ['nullable', 'string'],
        ];
    }
}
