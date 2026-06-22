<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class BlogPostRequest extends FormRequest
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
             'title'=>"bail|required|unique:posts,title,{$this->input('id')}",
            'content'=>'bail|required',
         
            'author'=>'required'
        ];
    }
      #[Override]
      public function messages()
      {
        return[
              'title.required'=>'mandatory filed',
            'content.required'=>'mandatory fiiled'
            ,'author.required'=>'mandatory filed'
        ];
        
      }
}
