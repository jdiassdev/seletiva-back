<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CaseIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'period_start' => ['required', 'date'],
            'period_end'   => ['required', 'date'],
            'status'       => ['sometimes', 'nullable', 'in:aberto,em_andamento,concluido'],
            'active'       => ['sometimes', 'nullable', 'string', 'in:T,F'],
            'category_id'  => ['sometimes', 'nullable', 'exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'period_start.required' => 'A data inicial é obrigatoria.',
            'period_end.required'   => 'A data final é obrigatoria.',

            'status.in'         => 'O status informado deve ser: aberto, em_andamento ou concluido.',
            'category_id.exists' => 'A categoria selecionada não existe.',
            'active.in'         => 'O campo ativo deve ser Sim ou Não',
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
