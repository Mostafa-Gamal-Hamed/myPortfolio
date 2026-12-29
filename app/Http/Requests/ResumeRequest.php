<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResumeRequest extends FormRequest
{
    public function rules(): array
    {
        return ['cv' => 'required|file|mimes:pdf|extensions:pdf|max:5120'];
    }
}
