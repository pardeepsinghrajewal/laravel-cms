<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\TagRequest;
use App\Models\Tag;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class TagController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Tag::class);
        $search = $request->string('search')->trim()->toString();

        return Inertia::render('dashboard/posts/tags/index', [
            'tags' => Tag::query()->withCount('posts')
                ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")))
                ->orderBy('name')->paginate(15)->withQueryString(),
            'filters' => ['search' => $search],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        $this->authorize('create', Tag::class);

        return Inertia::render('dashboard/posts/tags/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TagRequest $request): RedirectResponse
    {
        $tag = Tag::query()->create($request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Tag created.')]);

        return Redirect::route('dashboard.posts.tags.edit', $tag);
    }

    /**
     * Display the specified resource.
     */
    public function show(Tag $tag): Response
    {
        $this->authorize('view', $tag);

        $tag->load(['posts:id,title,slug']);

        return Inertia::render('dashboard/posts/tags/show', ['tag' => $tag]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tag $tag): Response
    {
        $this->authorize('update', $tag);

        return Inertia::render('dashboard/posts/tags/edit', [
            'tag' => $tag->only(['id', 'name', 'slug', 'description']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TagRequest $request, Tag $tag): RedirectResponse
    {
        $tag->update($request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Tag updated.')]);

        return Redirect::route('dashboard.posts.tags.edit', $tag);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tag): RedirectResponse
    {
        $this->authorize('delete', $tag);

        $tag->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Tag moved to trash.')]);

        return Redirect::route('dashboard.posts.tags.index');
    }
}
