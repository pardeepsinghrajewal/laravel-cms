<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductCategoryRequest;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProductCategoryController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', ProductCategory::class);
        $search = $request->string('search')->trim()->toString();

        return Inertia::render('dashboard/products/categories/index', [
            'categories' => ProductCategory::query()->with(['parent:id,name'])->withCount(['products', 'children'])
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
        $this->authorize('create', ProductCategory::class);

        return Inertia::render('dashboard/products/categories/create', ['parents' => $this->parents()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductCategoryRequest $request): RedirectResponse
    {
        $category = ProductCategory::query()->create($request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Product category created.')]);

        return Redirect::route('dashboard.products.categories.edit', $category);
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductCategory $category): Response
    {
        $this->authorize('view', $category);

        $category->load([
            'parent:id,name', 'children:id,name,slug', 'products:id,title,slug',
        ]);

        return Inertia::render('dashboard/products/categories/show', ['category' => $category]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductCategory $category): Response
    {
        $this->authorize('update', $category);

        return Inertia::render('dashboard/products/categories/edit', [
            'category' => $category->only(['id', 'name', 'slug', 'description', 'parent_id']),
            'parents' => $this->parents($category),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductCategoryRequest $request, ProductCategory $category): RedirectResponse
    {
        $category->update($request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Product category updated.')]);

        return Redirect::route('dashboard.products.categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductCategory $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        $category->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Product category moved to trash.')]);

        return Redirect::route('dashboard.products.categories.index');
    }

    /**
     * @return Collection<int, ProductCategory>
     */
    private function parents(?ProductCategory $category = null): Collection
    {
        return ProductCategory::query()->when($category, fn ($query) => $query->whereKeyNot($category->id))
            ->orderBy('name')->get(['id', 'name']);
    }
}
