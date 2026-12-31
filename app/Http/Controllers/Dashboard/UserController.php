<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()->paginate(15);

        return Inertia::render('dashboard/users/index', [
            'users' => $users,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        $this->authorize('create', User::class);

        return Inertia::render('dashboard/users/create', [
            'roles' => Role::query()->orderBy('name')->get(['id', 'name', 'slug']),
            'statuses' => array_column(UserStatus::cases(), 'value'),
            'defaultStatus' => UserStatus::Inactive->value,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $roleIds = $validated['role_ids'] ?? [];
        unset($validated['role_ids']);

        $user = User::create($validated);
        $user->roles()->sync($roleIds);
        $user->sendEmailVerificationNotification();

        return Redirect::route('dashboard.users.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): void
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user): Response
    {
        $this->authorize('update', $user);

        $statuses = array_column(UserStatus::cases(), 'value');
        $user->load('roles:id,name,slug');
        $userData = $user->only(['id', 'name', 'email', 'status']);
        $userData['role_ids'] = $user->roles->pluck('id');

        return Inertia::render('dashboard/users/edit', [
            'user' => $userData,
            'statuses' => $statuses,
            'roles' => Role::query()->orderBy('name')->get(['id', 'name', 'slug']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        if ($user->email !== $validated['email']) {
            $user->email_verified_at = null;
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->status = $validated['status'];
        $user->save();
        $user->roles()->sync($validated['role_ids'] ?? []);

        return Redirect::route('dashboard.users.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        if ($request->user()->is($user)) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => __('You cannot delete your own account here.'),
            ]);

            return Redirect::route('dashboard.users.index');
        }

        $ownsContent = $user->posts()->exists()
            || $user->pages()->exists()
            || $user->products()->exists();

        if ($ownsContent) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => __('This user owns posts, pages, or products. Reassign or remove that content first.'),
            ]);

            return Redirect::route('dashboard.users.index');
        }

        $user->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('User deleted.'),
        ]);

        return Redirect::route('dashboard.users.index');
    }
}
