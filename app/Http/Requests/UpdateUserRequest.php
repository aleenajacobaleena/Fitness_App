<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
{
    return [
        'name' => ['sometimes', 'string', 'max:255'],
        'email' => [
            'sometimes',
            'string',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($this->route('user'))
        ],
        'password' => ['nullable', 'string', 'min:8'],
        'role_id' => ['sometimes', 'integer', Rule::in([User::ROLE_ADMIN, User::ROLE_CLIENT, User::ROLE_TRAINER])],
        'membership_tier' => ['sometimes', 'string', Rule::in(['Basic', 'Pro', 'Elite'])],
        'join_date' => ['nullable', 'date'],
        'membership_start_date' => ['nullable', 'date'],
        'membership_end_date' => ['nullable', 'date', 'after_or_equal:membership_start_date'],

        'is_active' => ['required', 'boolean'],
'coach_id' => ['nullable', 'integer', 'exists:users,id'],
        'plan_id' => ['nullable', 'integer', 'exists:subscription_plans,id'],
        'goal_id' => ['nullable', 'integer', 'exists:goals,id'],
    ];
}
}
