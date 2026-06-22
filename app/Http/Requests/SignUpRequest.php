<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class SignUpRequest extends FormRequest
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
            'password'=>'bail|required|min:8|confirmed',
            'name'=>'bail|string|required',
            'email'=>'bail|string|required|email|unique:users,email'
        ];
    }
   
    #[Override]
    public function messages()
    {
        return [
            'name.required' => 'This field is mandatory.',
            'email.required' => 'This field is mandatory.',
            'email.unique' => 'Email already exists.', 
            'password.required' => 'This field is mandatory.', 
            'password.min' => 'Password must be at least 8 characters.', 
        ];
    }

}
