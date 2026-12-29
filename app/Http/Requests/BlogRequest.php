<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BlogRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:150',
            'excerpt' => 'required|string|max:1500',
            'content' => 'nullable|string|max:50000',
            'topics' => 'nullable|string|max:500',
            'source_url' => 'nullable|url:http,https|max:2048',
            'position' => 'required|integer|min:0|max:99999',
            'published' => 'sometimes|boolean',
        ];
    }
}
