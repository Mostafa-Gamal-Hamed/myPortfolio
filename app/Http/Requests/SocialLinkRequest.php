<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SocialLinkRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => 'required|email|max:254',
            'github' => 'required|url:https|max:500',
            'linkedin' => 'required|url:https|max:500',
        ];
    }
}
