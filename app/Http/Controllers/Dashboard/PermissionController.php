<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use App\Models\Permission;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class PermissionController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Permission::class);
        $search = $request->string('search')->trim()->toString();

        return Inertia::render('dashboard/permissions/index', [
            'permissions' => Permission::query()
                ->withCount('roles')
                ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")))
                ->orderBy('name')
                ->paginate(15)
                ->withQueryString(),
            'filters' => ['search' => $search],
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Permission::class);

        return Inertia::render('dashboard/permissions/create');
    }

    public function store(PermissionRequest $request): RedirectResponse
    {
        Permission::create($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Permission created.'),
        ]);

        return Redirect::route('dashboard.permissions.index');
    }

    public function edit(Permission $permission): Response
    {
        $this->authorize('update', $permission);

        return Inertia::render('dashboard/permissions/edit', [
            'permission' => $permission->only(['id', 'name', 'slug', 'description']),
        ]);
    }

    public function update(PermissionRequest $request, Permission $permission): RedirectResponse
    {
        $permission->update($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Permission updated.'),
        ]);

        return Redirect::route('dashboard.permissions.index');
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        $this->authorize('delete', $permission);

        $permission->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Permission deleted.'),
        ]);

        return Redirect::route('dashboard.permissions.index');
    }
}
