<?php

namespace App\Http\Requests;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $role = $this->route('role');

        if ($role instanceof Role) {
            return $user?->can('update', $role) ?? false;
        }

        return $user?->can('create', Role::class) ?? false;
    }

    /**
     * Get the validation rules for creating or updating a role.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $role = $this->route('role');
        $role = $role instanceof Role ? $role : null;

        $rules = [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')->ignore($role),
            ],
            'description' => ['nullable', 'string'],
            'permission_ids' => ['sometimes', 'array'],
            'permission_ids.*' => ['integer', 'distinct', Rule::exists('permissions', 'id')],
        ];

        if ($role === null) {
            $rules['slug'] = [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'slug'),
            ];
        }

        return $rules;
    }
}
