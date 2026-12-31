<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Category::class);
        $search = $request->string('search')->trim()->toString();

        return Inertia::render('dashboard/posts/categories/index', [
            'categories' => Category::query()->with(['parent:id,name'])->withCount(['posts', 'children'])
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
        $this->authorize('create', Category::class);

        return Inertia::render('dashboard/posts/categories/create', ['parents' => $this->parents()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request): RedirectResponse
    {
        $category = Category::query()->create($request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Category created.')]);

        return Redirect::route('dashboard.posts.categories.edit', $category);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category): Response
    {
        $this->authorize('view', $category);

        $category->load(['parent:id,name', 'children:id,name,slug', 'posts:id,title,slug']);

        return Inertia::render('dashboard/posts/categories/show', ['category' => $category]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): Response
    {
        $this->authorize('update', $category);

        return Inertia::render('dashboard/posts/categories/edit', [
            'category' => $category->only(['id', 'name', 'slug', 'description', 'parent_id']),
            'parents' => $this->parents($category),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Category updated.')]);

        return Redirect::route('dashboard.posts.categories.edit', $category);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        $category->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Category moved to trash.')]);

        return Redirect::route('dashboard.posts.categories.index');
    }

    /**
     * @return Collection<int, Category>
     */
    private function parents(?Category $category = null): Collection
    {
        return Category::query()->when($category, fn ($query) => $query->whereKeyNot($category->id))
            ->orderBy('name')->get(['id', 'name']);
    }
}
