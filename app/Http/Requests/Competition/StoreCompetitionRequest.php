<?php

namespace App\Http\Requests\Competition;

use App\Models\Competition;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreCompetitionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', 'string', Rule::in(Competition::TYPES)],
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'sub_title' => ['nullable', 'string', 'max:255'],
            'background_image' => ['nullable', 'string', 'max:2048'],
            'about' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'last_day_of_join' => ['required', 'date', 'after_or_equal:start_date', 'before_or_equal:end_date'],
            'total_goal' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'daily_goal' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'is_enabled' => ['nullable', 'boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! in_array($this->input('type'), Competition::ENABLED_TYPES, true)) {
                    $validator->errors()->add('type', 'Only zikar competitions are enabled right now.');
                }
            },
        ];
    }
}
