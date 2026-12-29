<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'role' => 'required|string|max:160',
            'location' => 'required|string|max:100',
            'intro' => 'required|string|max:1000',
        ];
    }
}
