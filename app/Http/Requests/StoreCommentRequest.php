<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Already protected by auth:sanctum
        return true;
    }

    public function rules(): array
    {
        return [
            'body'       => 'required|string',
            'attachment' => 'nullable|file|max:2048', // 2MB max
        ];
    }
}
