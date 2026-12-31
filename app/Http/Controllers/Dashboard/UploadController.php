<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Upload;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class UploadController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Upload::class);
        $search = $request->string('search')->trim()->toString();

        return Inertia::render('dashboard/uploads/index', [
            'uploads' => Upload::query()
                ->with('user:id,name')
                ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('file_name', 'like', "%{$search}%")))
                ->orderByDesc('created_at')->paginate(20)->withQueryString()
                ->through(fn (Upload $upload) => [...$upload->only([
                    'id', 'name', 'file_name', 'mime_type', 'file_size', 'alt_text', 'created_at',
                ]), 'url' => Storage::disk('public')->url($upload->file_path), 'user' => $upload->user]),
            'filters' => ['search' => $search],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        $this->authorize('create', Upload::class);

        return Inertia::render('dashboard/uploads/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Upload::class);

        $validated = $request->validate([
            'file' => ['required', 'image', 'max:10240'],
            'name' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);
        $file = $validated['file'];
        $path = $file->store('uploads', 'public');
        $upload = Upload::query()->create([
            'user_id' => $request->user()->getKey(),
            'name' => $validated['name'] ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'alt_text' => $validated['alt_text'] ?? null,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Upload created.')]);

        return Redirect::route('dashboard.uploads.edit', $upload);
    }

    /**
     * Display the specified resource.
     */
    public function show(Upload $upload): Response
    {
        $this->authorize('view', $upload);

        $upload->load('user:id,name');

        return Inertia::render('dashboard/uploads/show', [
            'upload' => [...$upload->only(['id', 'name', 'file_name', 'file_path', 'mime_type', 'file_size', 'alt_text', 'created_at']),
                'url' => Storage::disk('public')->url($upload->file_path), 'user' => $upload->user],
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Upload $upload): Response
    {
        $this->authorize('update', $upload);

        return Inertia::render('dashboard/uploads/edit', [
            'upload' => [...$upload->only(['id', 'name', 'file_name', 'mime_type', 'file_size', 'alt_text']),
                'url' => Storage::disk('public')->url($upload->file_path)],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Upload $upload): RedirectResponse
    {
        $this->authorize('update', $upload);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'file' => ['nullable', 'image', 'max:10240'],
        ]);
        if (isset($validated['file'])) {
            $file = $validated['file'];
            $path = $file->store('uploads', 'public');
            Storage::disk('public')->delete($upload->file_path);
            $upload->file_path = $path;
            $upload->file_name = $file->getClientOriginalName();
            $upload->mime_type = $file->getMimeType();
            $upload->file_size = $file->getSize();
        }
        $upload->fill(collect($validated)->except('file')->all())->save();
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Upload updated.')]);

        return Redirect::route('dashboard.uploads.edit', $upload);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Upload $upload): RedirectResponse
    {
        $this->authorize('delete', $upload);

        Post::query()->where('featured_media_id', $upload->id)->update(['featured_media_id' => null]);
        Storage::disk('public')->delete($upload->file_path);
        $upload->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Upload deleted.')]);

        return Redirect::route('dashboard.uploads.index');
    }
}
