<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SkillRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:150',
            'description' => 'required|string|max:1500',
            'examples' => 'nullable|string|max:15000',
            'related_skills' => 'nullable|string|max:500',
            'reference_url' => 'nullable|url:http,https|max:2048',
            'position' => 'required|integer|min:0|max:99999',
            'published' => 'sometimes|boolean',
        ];
    }
}
