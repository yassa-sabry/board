<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class CommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
 

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'content'=>'bail|required|max:255',
        'author'=>'required|max:255',
        ];
    }
    #[Override]
    public function messages()
    {
        return [
            'content.required'=>'this filed is requerd',
            'author.required'=>'this filed is requerd'
        ];
    }
}
