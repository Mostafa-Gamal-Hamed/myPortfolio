<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EducationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'degree' => 'required|string|max:255',
            'period' => 'nullable|string|max:150',
            'institution' => 'required|string|max:1500',
            'details' => 'nullable|string|max:15000',
            'subjects' => 'nullable|string|max:500',
            'institution_url' => 'nullable|url:http,https|max:2048',
            'position' => 'required|integer|min:0|max:99999',
            'published' => 'sometimes|boolean',
        ];
    }
}
