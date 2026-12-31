<?php

namespace App\Http\Resources\Api\V1;

use App\Enums\PostStatus;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin Post
 */
class PostResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'status' => PostStatus::from($this->getRawOriginal('status'))->value,
            'order' => $this->order,
            'published_at' => $this->published_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user' => $this->whenLoaded('user'),
            'categories' => $this->whenLoaded('categories'),
            'tags' => $this->whenLoaded('tags'),
            'featured_media' => $this->whenLoaded('featuredMedia', fn () => $this->featuredMedia ? [
                'id' => $this->featuredMedia->id,
                'name' => $this->featuredMedia->name,
                'url' => Storage::disk('public')->url($this->featuredMedia->file_path),
            ] : null),
        ];
    }
}
