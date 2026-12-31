<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductTagRequest;
use App\Models\ProductTag;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProductTagController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', ProductTag::class);
        $search = $request->string('search')->trim()->toString();

        return Inertia::render('dashboard/products/tags/index', [
            'tags' => ProductTag::query()->withCount('products')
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
        $this->authorize('create', ProductTag::class);

        return Inertia::render('dashboard/products/tags/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductTagRequest $request): RedirectResponse
    {
        $tag = ProductTag::query()->create($request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Product tag created.')]);

        return Redirect::route('dashboard.products.tags.edit', $tag);
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductTag $tag): Response
    {
        $this->authorize('view', $tag);

        $tag->load(['products:id,title,slug']);

        return Inertia::render('dashboard/products/tags/show', ['tag' => $tag]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductTag $tag): Response
    {
        $this->authorize('update', $tag);

        return Inertia::render('dashboard/products/tags/edit', [
            'tag' => $tag->only(['id', 'name', 'slug', 'description']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductTagRequest $request, ProductTag $tag): RedirectResponse
    {
        $tag->update($request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Product tag updated.')]);

        return Redirect::route('dashboard.products.tags.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductTag $tag): RedirectResponse
    {
        $this->authorize('delete', $tag);

        $tag->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Product tag moved to trash.')]);

        return Redirect::route('dashboard.products.tags.index');
    }
}
