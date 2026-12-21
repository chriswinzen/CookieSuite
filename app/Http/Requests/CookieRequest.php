<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CookieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'production_date' => ['required', 'date'],
        ];
    }
}
