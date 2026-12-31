<?php

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\User;

test('creating a published product requires publish permission', function () {
    $user = Mockery::mock(User::class);
    $user->shouldReceive('can')->with('create', Product::class)->once()->andReturn(true);
    $user->shouldReceive('can')->with('publish', Product::class)->once()->andReturn(false);

    $request = ProductRequest::create('/', 'POST', ['status' => 'published']);
    $request->setUserResolver(fn () => $user);

    expect($request->authorize())->toBeFalse();
});

test('unpublishing a product requires unpublish permission', function () {
    $product = new Product(['status' => 'published']);
    $user = Mockery::mock(User::class);
    $user->shouldReceive('can')->with('update', $product)->once()->andReturn(true);
    $user->shouldReceive('can')->with('unpublish', Product::class)->once()->andReturn(false);

    $route = new class($product)
    {
        public function __construct(private Product $product) {}

        public function parameter(string $name, mixed $default = null): mixed
        {
            return $name === 'product' ? $this->product : $default;
        }
    };

    $request = ProductRequest::create('/', 'PUT', ['status' => 'draft']);
    $request->setUserResolver(fn () => $user);
    $request->setRouteResolver(fn () => $route);

    expect($request->authorize())->toBeFalse();
});
