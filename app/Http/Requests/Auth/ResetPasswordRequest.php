<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'otp_token' => ['required', 'string'],
            'otp' => ['required', 'string', 'size:4'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }
}
