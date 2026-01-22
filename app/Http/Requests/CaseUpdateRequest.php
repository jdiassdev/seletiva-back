<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CaseUpdateRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'title'        => ['sometimes', 'string', 'min:5', 'max:150'],
            'description'  => ['sometimes', 'string', 'min:10'],
            'status'       => ['sometimes', 'in:aberto,em_andamento,concluido'],
            'category_id'  => ['sometimes', 'exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.min'            => 'O título deve ter pelo menos 5 caracteres.',
            'description.min'      => 'A descrição deve ter pelo menos 10 caracteres.',
            'status.in'            => 'O status deve ser: aberto, em_andamento ou concluido.',
            'category_id.exists'   => 'A categoria selecionada não é válida.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Existem erros de validação.',
                'errors'  => $validator->errors()
            ], 422)
        );
    }
}
