<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBlogsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'=> 'required|string',
            'des'=> 'required|string',
            'detail'=> 'required|string',
            'category'=> 'required|integer',
            'public'=> 'nullable|Boolean',
            'data_public'=> 'nullable|string',
            'position'=> 'required|integer',
            'thumbs'=> 'nullable|string',
            'id'=> 'string',
        ];
    }
}
