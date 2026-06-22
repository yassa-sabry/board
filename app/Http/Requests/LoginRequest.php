<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class LoginRequest extends FormRequest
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
           'email' => 'bail|required|email|string', // تم تصحيح السبلنج، ويفضل الـ required تكون في الأول
           'password' => 'bail|required|min:8'
        ];
        
    }
    #[Override]
    public function messages()
    {
        return [
            'email'=>'data are not matches'
        ];
    }
}
