<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Http\Resources\Api\V1\PostResource;
use App\Models\Post;
use App\Models\Upload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Post::class);
        $user = $request->user();
        $search = $request->string('search')->trim()->toString();

        $posts = Post::query()
            ->with(['user:id,name', 'categories:id,name', 'tags:id,name', 'featuredMedia:id,name,file_path'])
            ->when(! $user->hasPermission('posts.view'), fn (Builder $query) => $query
                ->where('user_id', $user->getKey()))
            ->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $query) => $query
                ->where('title', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%")))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return PostResource::collection($posts);
    }

    public function store(PostRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['order'] ??= 0;
        $image = $request->file('featured_image');
        unset($validated['featured_image']);
        $categoryIds = $validated['category_ids'] ?? [];
        $tagIds = $validated['tag_ids'] ?? [];
        unset($validated['category_ids'], $validated['tag_ids']);

        $validated['user_id'] = $request->user()->getKey();
        if ($validated['status'] === PostStatus::Published->value && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        } elseif ($validated['status'] !== PostStatus::Scheduled->value) {
            $validated['published_at'] = null;
        }

        $post = DB::transaction(function () use ($validated, $categoryIds, $tagIds, $image, $request): Post {
            if ($image) {
                $path = $image->store('uploads', 'public');
                $upload = Upload::query()->create([
                    'user_id' => $request->user()->getKey(),
                    'name' => pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME),
                    'file_name' => $image->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $image->getMimeType(),
                    'file_size' => $image->getSize(),
                ]);
                $validated['featured_media_id'] = $upload->id;
            }

            $post = Post::query()->create($validated);
            $post->categories()->sync($categoryIds);
            $post->tags()->sync($tagIds);

            return $post;
        });

        return (new PostResource($post->load([
            'user:id,name', 'categories:id,name', 'tags:id,name', 'featuredMedia:id,name,file_path',
        ])))->response()->setStatusCode(201);
    }

    public function show(Post $post): PostResource
    {
        $this->authorize('view', $post);

        return new PostResource($post->load([
            'user:id,name', 'categories:id,name', 'tags:id,name', 'featuredMedia:id,name,file_path',
        ]));
    }

    public function update(PostRequest $request, Post $post): PostResource
    {
        $validated = $request->validated();
        $image = $request->file('featured_image');
        unset($validated['featured_image']);
        $categoryIds = $validated['category_ids'] ?? [];
        $tagIds = $validated['tag_ids'] ?? [];
        unset($validated['category_ids'], $validated['tag_ids']);

        if ($validated['status'] === PostStatus::Published->value && empty($validated['published_at'])) {
            $validated['published_at'] = $post->getRawOriginal('status') === PostStatus::Published->value
                ? ($post->published_at ?? now())
                : now();
        } elseif ($validated['status'] !== PostStatus::Scheduled->value) {
            $validated['published_at'] = null;
        }

        DB::transaction(function () use ($post, $validated, $categoryIds, $tagIds, $image, $request): void {
            if ($image) {
                $path = $image->store('uploads', 'public');
                $upload = Upload::query()->create([
                    'user_id' => $request->user()->getKey(),
                    'name' => pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME),
                    'file_name' => $image->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $image->getMimeType(),
                    'file_size' => $image->getSize(),
                ]);
                $validated['featured_media_id'] = $upload->id;
            }

            $post->update($validated);
            $post->categories()->sync($categoryIds);
            $post->tags()->sync($tagIds);
        });

        return new PostResource($post->refresh()->load([
            'user:id,name', 'categories:id,name', 'tags:id,name', 'featuredMedia:id,name,file_path',
        ]));
    }

    public function destroy(Post $post): Response
    {
        $this->authorize('delete', $post);
        $post->delete();

        return response()->noContent();
    }
}
