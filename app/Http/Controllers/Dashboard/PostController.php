<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\Upload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->toString();
        $user = $request->user();
        $this->authorize('viewAny', Post::class);
        $canViewAllPosts = $user->hasPermission('posts.view');

        return Inertia::render('dashboard/posts/index', [
            'posts' => Post::query()
                ->with(['user:id,name', 'categories:id,name'])
                ->when(! $canViewAllPosts, fn (Builder $query) => $query->where('user_id', $user->getKey()))
                ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                }))
                ->orderByDesc('created_at')
                ->paginate(15)
                ->withQueryString(),
            'filters' => ['search' => $search],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        $this->authorize('create', Post::class);

        return Inertia::render('dashboard/posts/create', $this->formOptions());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostRequest $request): RedirectResponse
    {
        $validated = $request->validated();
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

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Post created.'),
        ]);

        return Redirect::route('dashboard.posts.edit', $post);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post): Response
    {
        $this->authorize('view', $post);

        $post->load(['user:id,name', 'categories:id,name', 'tags:id,name', 'featuredMedia:id,name,file_path']);

        return Inertia::render('dashboard/posts/show', [
            'post' => $post,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post): Response
    {
        $this->authorize('update', $post);

        $post->load(['categories:id', 'tags:id', 'featuredMedia:id,name,file_path']);

        return Inertia::render('dashboard/posts/edit', [
            ...$this->formOptions(),
            'post' => [
                ...$post->only([
                    'id', 'title', 'slug', 'excerpt', 'content', 'featured_media_id',
                    'status', 'order', 'published_at', 'created_at',
                ]),
                'category_ids' => $post->categories->pluck('id'),
                'tag_ids' => $post->tags->pluck('id'),
                'featured_media_url' => $post->featuredMedia?->file_path
                    ? Storage::disk('public')->url($post->featuredMedia->file_path)
                    : null,
            ],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $validated = $request->validated();
        $image = $request->file('featured_image');
        unset($validated['featured_image']);
        $categoryIds = $validated['category_ids'] ?? [];
        $tagIds = $validated['tag_ids'] ?? [];
        unset($validated['category_ids'], $validated['tag_ids']);

        if ($validated['status'] === PostStatus::Published->value && empty($validated['published_at'])) {
            $validated['published_at'] = $post->status === PostStatus::Published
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

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Post updated.'),
        ]);

        return Redirect::route('dashboard.posts.edit', $post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        $post->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Post moved to trash.'),
        ]);

        return Redirect::route('dashboard.posts.index');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'tags' => Tag::query()->orderBy('name')->get(['id', 'name']),
            'uploads' => Upload::query()->orderByDesc('created_at')->get(['id', 'name', 'file_name', 'file_path'])
                ->map(fn (Upload $upload) => [
                    'id' => $upload->id,
                    'name' => $upload->name,
                    'file_name' => $upload->file_name,
                    'url' => Storage::disk('public')->url($upload->file_path),
                ]),
            'statuses' => array_column(PostStatus::cases(), 'value'),
            'defaultStatus' => PostStatus::Draft->value,
            'scheduledStatus' => PostStatus::Scheduled->value,
        ];
    }
}
