<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileRequest extends FormRequest
{
    /**
     * Seul un administrateur connecté peut modifier son profil.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->is_admin;
    }

    /**
     * Règles de validation.
     */
    public function rules(): array
    {
        return [
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', 'max:255', 'unique:users,email,' . auth()->id()],
            'current_password'      => ['required', 'string'],
            'password'              => ['nullable', 'confirmed', Password::min(8)],
            'password_confirmation' => ['nullable'],
        ];
    }

    /**
     * Messages d'erreur personnalisés.
     */
    public function messages(): array
    {
        return [
            'name.required'              => __('admin.val_name_required'),
            'name.max'                   => __('admin.val_name_max'),
            'email.required'             => __('admin.val_email_required'),
            'email.email'                => __('admin.val_email_invalid'),
            'email.unique'               => __('admin.val_email_unique'),
            'current_password.required'      => __('admin.val_current_password_required'),
            'password.confirmed'         => __('admin.val_password_confirmed'),
            'password.min'               => __('admin.val_password_min'),
        ];
    }
}
