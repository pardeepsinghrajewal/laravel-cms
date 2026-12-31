<?php

namespace App\Http\Requests;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    use PasswordValidationRules, ProfileValidationRules;

    public function authorize(): bool
    {
        $user = $this->user();
        $managedUser = $this->route('user');

        if ($managedUser instanceof User) {
            return $user?->can('update', $managedUser) ?? false;
        }

        return $user?->can('create', User::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if (config('fortify.lowercase_usernames') && is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower($this->input('email'))]);
        }
    }

    /**
     * Get the validation rules for creating or updating a user.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $user = $this->route('user');
        $user = $user instanceof User ? $user : null;

        $rules = [
            ...$this->profileRules($user?->id),
            'status' => ['required', Rule::enum(UserStatus::class)],
            'role_ids' => ['sometimes', 'array'],
            'role_ids.*' => ['integer', 'distinct', Rule::exists('roles', 'id')],
        ];

        if ($user === null) {
            $rules['password'] = $this->passwordRules();
        }

        return $rules;
    }
}
