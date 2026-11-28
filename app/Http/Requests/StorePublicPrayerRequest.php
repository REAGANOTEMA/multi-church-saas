<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePublicPrayerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:191'],
            'body' => ['required', 'string', 'max:3000'],
            'website' => ['sometimes', 'prohibited'],
        ];
    }
}
