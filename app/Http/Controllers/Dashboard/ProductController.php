<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductTag;
use App\Models\Upload;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        $this->authorize('viewAny', Product::class);
        $search = $request->string('search')->trim()->toString();

        return Inertia::render('dashboard/products/index', [
            'products' => Product::query()->with(['categories:id,name', 'featuredMedia:id,name,file_path'])
                ->when(! $user->hasPermission('products.view'), fn ($query) => $query
                    ->where('user_id', $user->getKey()))
                ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")))
                ->orderByDesc('created_at')->paginate(15)->withQueryString(),
            'filters' => ['search' => $search],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        $this->authorize('create', Product::class);

        return Inertia::render('dashboard/products/create', $this->formOptions());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $categoryIds = $validated['category_ids'] ?? [];
        $tagIds = $validated['tag_ids'] ?? [];
        $image = $request->file('featured_image');
        unset($validated['category_ids'], $validated['tag_ids'], $validated['featured_image']);
        $validated['user_id'] = $request->user()->getKey();
        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;

        $product = DB::transaction(function () use ($validated, $categoryIds, $tagIds, $image, $request): Product {
            if ($image) {
                $validated['featured_media_id'] = $this->storeImage($image, $request->user()->getKey())->id;
            }
            $product = Product::query()->create($validated);
            $product->categories()->sync($categoryIds);
            $product->tags()->sync($tagIds);

            return $product;
        });
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Product created.')]);

        return Redirect::route('dashboard.products.edit', $product);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): Response
    {
        $this->authorize('view', $product);

        $product->load(['user:id,name', 'categories:id,name', 'tags:id,name', 'featuredMedia:id,name,file_path']);

        return Inertia::render('dashboard/products/show', ['product' => [
            ...$product->toArray(),
            'featured_media_url' => $product->featuredMedia?->file_path
                ? Storage::disk('public')->url($product->featuredMedia->file_path) : null,
        ]]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): Response
    {
        $this->authorize('update', $product);

        $product->load(['categories:id', 'tags:id', 'featuredMedia:id,file_path']);

        return Inertia::render('dashboard/products/edit', [
            ...$this->formOptions(),
            'product' => [...$product->only([
                'id', 'title', 'slug', 'sku', 'short_description', 'description', 'product_type', 'price',
                'sale_price', 'stock_quantity', 'stock_status', 'featured_media_id', 'status', 'published_at',
            ]), 'category_ids' => $product->categories->pluck('id'), 'tag_ids' => $product->tags->pluck('id'),
                'featured_media_url' => $product->featuredMedia?->file_path
                    ? Storage::disk('public')->url($product->featuredMedia->file_path) : null],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();
        $categoryIds = $validated['category_ids'] ?? [];
        $tagIds = $validated['tag_ids'] ?? [];
        $image = $request->file('featured_image');
        unset($validated['category_ids'], $validated['tag_ids'], $validated['featured_image']);
        $validated['published_at'] = $validated['status'] === 'published'
            ? ($product->published_at ?? now()) : null;
        DB::transaction(function () use ($product, $validated, $categoryIds, $tagIds, $image, $request): void {
            if ($image) {
                $validated['featured_media_id'] = $this->storeImage($image, $request->user()->getKey())->id;
            }
            $product->update($validated);
            $product->categories()->sync($categoryIds);
            $product->tags()->sync($tagIds);
        });
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Product updated.')]);

        return Redirect::route('dashboard.products.edit', $product);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);

        $product->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Product moved to trash.')]);

        return Redirect::route('dashboard.products.index');
    }

    /** @return array<string, mixed> */
    private function formOptions(): array
    {
        return [
            'categories' => ProductCategory::query()->orderBy('name')->get(['id', 'name']),
            'tags' => ProductTag::query()->orderBy('name')->get(['id', 'name']),
            'uploads' => Upload::query()->orderByDesc('created_at')->get(['id', 'name', 'file_name', 'file_path'])
                ->map(fn (Upload $upload) => ['id' => $upload->id, 'name' => $upload->name,
                    'file_name' => $upload->file_name, 'url' => Storage::disk('public')->url($upload->file_path)]),
            'productTypes' => ['simple', 'variable'],
            'stockStatuses' => ['in_stock', 'out_of_stock', 'backorder'],
            'statuses' => ['draft', 'published'],
        ];
    }

    private function storeImage(UploadedFile $image, int $userId): Upload
    {
        $path = $image->store('uploads', 'public');

        return Upload::query()->create([
            'user_id' => $userId,
            'name' => pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME),
            'file_name' => $image->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $image->getMimeType(),
            'file_size' => $image->getSize(),
        ]);
    }
}
