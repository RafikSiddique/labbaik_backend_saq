<?php

namespace App\Http\Requests\ManualEntry;

use Illuminate\Foundation\Http\FormRequest;

class StoreManualEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'count' => ['required', 'integer', 'min:1', 'max:1000000'],
            'image' => ['nullable', 'image', 'max:5120'],
        ];
    }
}
