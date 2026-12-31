<?php

namespace App\Http\Requests;

use App\Models\Tag;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TagRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $tag = $this->route('tag');

        if ($tag instanceof Tag) {
            return $user?->can('update', $tag) ?? false;
        }

        return $user?->can('create', Tag::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $routeTag = $this->route('tag');
        $tag = $routeTag instanceof Tag ? $routeTag : null;
        $slug = Str::slug((string) ($this->input('slug') ?: $this->input('name', '')));
        $baseSlug = $slug;
        $suffix = 1;

        while (DB::table('tags')->where('slug', $slug)
            ->when($tag instanceof Tag, fn ($query) => $query->where('id', '!=', $tag->id))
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
        $tag = $routeTag instanceof Tag ? $routeTag : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('tags', 'slug')->ignore($tag)],
            'description' => ['nullable', 'string'],
        ];
    }
}
