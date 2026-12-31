<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\CommentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class CommentController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of comments for posts or products.
     */
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Comment::class);
        $context = $this->context($request);
        $modelClass = $this->modelClass($context);
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();
        $statuses = array_column(CommentStatus::cases(), 'value');

        return Inertia::render('dashboard/posts/comments/index', [
            'comments' => Comment::query()->where('model_type', $modelClass)
                ->with(['model', 'user'])
                ->when(! $request->user()->hasPermission('comments.view'), fn (Builder $query) => $query
                    ->where('user_id', $request->user()->getKey()))
                ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                    ->where('body', 'like', "%{$search}%")
                    ->orWhereHasMorph('model', [$modelClass], fn (Builder $query) => $query
                        ->where('title', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn ($query) => $query->where('name', 'like', "%{$search}%"))))
                ->when(in_array($status, $statuses, true), fn ($query) => $query->where('status', $status))
                ->latest()->paginate(20)->withQueryString(),
            'filters' => ['search' => $search, 'status' => $status],
            'statuses' => $statuses,
            'context' => $context,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): Response
    {
        $this->authorize('create', Comment::class);
        $context = $this->context($request);
        $modelClass = $this->modelClass($context);
        $statuses = array_column(CommentStatus::cases(), 'value');

        return Inertia::render('dashboard/posts/comments/create', [
            'models' => $modelClass::query()->orderBy('title')->get(['id', 'title']),
            'statuses' => $statuses,
            'defaultStatus' => CommentStatus::Pending->value,
            'context' => $context,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CommentRequest $request): RedirectResponse
    {
        $context = $this->context($request);
        $modelClass = $this->modelClass($context);
        $comment = Comment::query()->create([
            ...$request->validated(),
            'model_type' => $modelClass,
        ]);
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Comment created.')]);

        return Redirect::route("dashboard.{$context}.comments.edit", $comment);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Comment $comment): Response
    {
        $context = $this->context($request);
        $this->ensureCommentContext($comment, $this->modelClass($context));
        $this->authorize('view', $comment);
        $comment->load(['model', 'user', 'parent']);

        return Inertia::render('dashboard/posts/comments/show', [
            'comment' => $comment,
            'context' => $context,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Comment $comment): Response
    {
        $context = $this->context($request);
        $modelClass = $this->modelClass($context);
        $this->ensureCommentContext($comment, $modelClass);
        $this->authorize('update', $comment);

        return Inertia::render('dashboard/posts/comments/edit', [
            'comment' => $comment->only(['id', 'model_id', 'body', 'status']),
            'models' => $modelClass::query()->orderBy('title')->get(['id', 'title']),
            'statuses' => array_column(CommentStatus::cases(), 'value'),
            'context' => $context,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CommentRequest $request, Comment $comment): RedirectResponse
    {
        $context = $this->context($request);
        $modelClass = $this->modelClass($context);
        $this->ensureCommentContext($comment, $modelClass);
        $comment->update([
            ...$request->validated(),
            'model_type' => $modelClass,
        ]);
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Comment updated.')]);

        return Redirect::route("dashboard.{$context}.comments.edit", $comment);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        $context = $this->context($request);
        $this->ensureCommentContext($comment, $this->modelClass($context));
        $this->authorize('delete', $comment);
        $comment->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Comment moved to trash.')]);

        return Redirect::route("dashboard.{$context}.comments.index");
    }

    private function context(Request $request): string
    {
        return $request->routeIs('dashboard.products.comments.*') ? 'products' : 'posts';
    }

    /**
     * @return class-string<Post|Product>
     */
    private function modelClass(string $context): string
    {
        return $context === 'products' ? Product::class : Post::class;
    }

    private function ensureCommentContext(Comment $comment, string $modelClass): void
    {
        abort_unless($comment->model_type === $modelClass, 404);
    }
}
