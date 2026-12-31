<?php

namespace App\Http\Requests;

use App\Enums\PostStatus;
use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $post = $this->route('post');

        if ($post instanceof Post) {
            return $user?->can('update', $post) ?? false;
        }

        return $user?->can('create', Post::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $slug = Str::slug((string) ($this->input('slug') ?: $this->input('title', '')));
        $baseSlug = $slug;
        $suffix = 1;
        $routePost = $this->route('post');
        $post = $routePost instanceof Post ? $routePost : null;

        while (DB::table('posts')->where('slug', $slug)
            ->when($post instanceof Post, fn ($query) => $query->where('id', '!=', $post->id))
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
        $post = $this->route('post');
        $post = $post instanceof Post ? $post : null;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required', 'string', 'max:255',
                Rule::unique('posts', 'slug')->ignore($post),
            ],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'featured_media_id' => ['nullable', 'integer', Rule::exists('uploads', 'id')],
            'featured_image' => ['nullable', 'image', 'max:10240'],
            'status' => ['required', Rule::enum(PostStatus::class)],
            'order' => ['sometimes', 'integer', 'min:0'],
            'published_at' => [
                Rule::requiredIf($this->input('status') === PostStatus::Scheduled->value),
                'nullable',
                'date',
                Rule::when(
                    $this->input('status') === PostStatus::Scheduled->value,
                    ['after:now'],
                ),
            ],
            'category_ids' => ['sometimes', 'array'],
            'category_ids.*' => ['integer', 'distinct', Rule::exists('categories', 'id')],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'distinct', Rule::exists('tags', 'id')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $statuses = implode(', ', array_column(PostStatus::cases(), 'value'));

        return [
            'status.enum' => __('The selected status is invalid. Available options are: :statuses.', [
                'statuses' => $statuses,
            ]),
        ];
    }
}
