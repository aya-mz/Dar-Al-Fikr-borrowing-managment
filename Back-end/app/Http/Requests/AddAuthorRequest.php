<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddAuthorRequest extends FormRequest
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
        'Title',
        'AuthorNameA'=>['required','unique:authors,AuthorNameA'],
        'N_Alecso', 
        'Descrip', 
        'Birth'=>['int'], 
        'Gender'=>['required','in:ذكر,أنثى'], 
        'Nationality', 
        'Note', 
        ];
    }
}
