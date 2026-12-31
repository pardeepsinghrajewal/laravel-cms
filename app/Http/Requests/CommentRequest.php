<?php

namespace App\Http\Requests;

use App\Enums\CommentStatus;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $statusValue = $this->input('status');
        $status = is_string($statusValue) ? CommentStatus::tryFrom($statusValue) : null;
        $comment = $this->route('comment');

        if ($comment instanceof Comment) {
            if (! $user->can('update', $comment)) {
                return false;
            }

            $currentStatus = $comment->getAttribute('status');

            if ($status === CommentStatus::Approved && $currentStatus !== CommentStatus::Approved) {
                return $user->can('approve', Comment::class);
            }

            if ($currentStatus === CommentStatus::Approved && $status !== CommentStatus::Approved) {
                return $user->can('unapprove', Comment::class);
            }

            return true;
        }

        return $user->can('create', Comment::class)
            && ($status !== CommentStatus::Approved || $user->can('approve', Comment::class));
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $modelClass = $this->routeIs('dashboard.products.comments.*')
            ? Product::class
            : Post::class;

        return [
            'model_id' => [
                'required',
                'integer',
                Rule::exists((new $modelClass)->getTable(), 'id')->whereNull('deleted_at'),
            ],
            'body' => ['required', 'string', 'max:10000'],
            'status' => ['required', Rule::enum(CommentStatus::class)],
        ];
    }
}
