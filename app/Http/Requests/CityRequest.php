<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'province_id' => 'required|exists:provinces,id',
            'code' => 'required|string|max:20',
            'name' => 'required|string|max:255'
        ];
    }
}