<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExamDocumentRequest extends FormRequest
{
    public function authorize(): bool {return true;}

    public function rules(): array
    {
        return ['document' => ['required', 'file', 'mimetypes:application/json,text/plain', 'extensions:json', 'max:2048']];
    }
}
