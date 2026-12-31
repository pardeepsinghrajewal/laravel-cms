<?php

namespace App\Http\Requests;

use App\Models\Permission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $permission = $this->route('permission');

        if ($permission instanceof Permission) {
            return $user?->can('update', $permission) ?? false;
        }

        return $user?->can('create', Permission::class) ?? false;
    }

    /**
     * Get the validation rules for creating or updating a permission.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $permission = $this->route('permission');
        $permission = $permission instanceof Permission ? $permission : null;

        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('permissions', 'name')->ignore($permission),
            ],
            'description' => ['nullable', 'string'],
        ];

        if ($permission === null) {
            $rules['slug'] = [
                'required',
                'string',
                'max:255',
                Rule::unique('permissions', 'slug'),
            ];
        }

        return $rules;
    }
}
