<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CaseStoreRequest extends FormRequest
{
    public function authorize(): bool
    {

        return true;
    }

    public function rules(): array
    {
        return [
            'title'        => ['required', 'string', 'min:5', 'max:255'],
            'description'  => ['required', 'string', 'min:10'],
            'category_id'  => ['required', 'exists:categories,id'],
            'status'       => ['sometimes', 'in:aberto,em_andamento,concluido'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'O título da ocorrência é obrigatório.',
            'title.min'            => 'O título deve ter pelo menos 5 caracteres.',
            'description.required' => 'A descrição detalhada é obrigatória para a investigação.',
            'category_id.required' => 'Você deve selecionar uma categoria válida.',
            'category_id.exists'   => 'A categoria informada não existe no sistema.',
            'status.in'            => 'O status deve ser: aberto, em_andamento ou concluido.',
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
