<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExperienceRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'job_title' => 'required|string|max:255',
            'period' => 'nullable|string|max:150',
            'company' => 'required|string|max:1500',
            'responsibilities' => 'nullable|string|max:15000',
            'tools' => 'nullable|string|max:500',
            'company_url' => 'nullable|url:http,https|max:2048',
            'position' => 'required|integer|min:0|max:99999',
            'published' => 'sometimes|boolean',
        ];
    }
}
