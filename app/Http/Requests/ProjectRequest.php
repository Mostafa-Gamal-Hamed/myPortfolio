<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'status' => 'nullable|string|max:150',
            'summary' => 'required|string|max:1500',
            'case_study' => 'nullable|string|max:15000',
            'technologies' => 'nullable|string|max:500',
            'project_url' => 'nullable|url:http,https|max:2048',
            'position' => 'required|integer|min:0|max:99999',
            'published' => 'sometimes|boolean',
        ];
    }
}
