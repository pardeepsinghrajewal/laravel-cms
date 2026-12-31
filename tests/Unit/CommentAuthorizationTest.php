<?php

use App\Enums\CommentStatus;
use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\User;

test('creating an approved comment requires approval permission', function () {
    $user = Mockery::mock(User::class);
    $user->shouldReceive('can')->with('create', Comment::class)->once()->andReturn(true);
    $user->shouldReceive('can')->with('approve', Comment::class)->once()->andReturn(false);

    $request = CommentRequest::create('/', 'POST', ['status' => CommentStatus::Approved->value]);
    $request->setUserResolver(fn () => $user);

    expect($request->authorize())->toBeFalse();
});

test('unapproving an approved comment requires unapproval permission', function () {
    $comment = new Comment(['status' => CommentStatus::Approved]);
    $user = Mockery::mock(User::class);
    $user->shouldReceive('can')->with('update', $comment)->once()->andReturn(true);
    $user->shouldReceive('can')->with('unapprove', Comment::class)->once()->andReturn(false);

    $route = new class($comment)
    {
        public function __construct(private Comment $comment) {}

        public function parameter(string $name, mixed $default = null): mixed
        {
            return $name === 'comment' ? $this->comment : $default;
        }
    };

    $request = CommentRequest::create('/', 'PUT', ['status' => CommentStatus::Pending->value]);
    $request->setUserResolver(fn () => $user);
    $request->setRouteResolver(fn () => $route);

    expect($request->authorize())->toBeFalse();
});
