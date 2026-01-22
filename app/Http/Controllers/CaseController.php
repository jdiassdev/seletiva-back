<?php

namespace App\Http\Controllers;

use App\Http\Requests\CaseIndexRequest;
use App\Http\Requests\CaseStoreRequest;
use App\Http\Requests\CaseUpdateRequest;
use App\Http\Resources\CaseIndexResource;
use App\Http\Resources\CaseShowResource;
use App\Http\Resources\CaseStoreResource;
use App\Http\Resources\CaseUpdateResource;
use App\Models\CaseModel;
use App\Services\CaseService;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CaseController extends Controller
{
    protected CaseService $service;

    public function __construct(CaseService $service)
    {
        $this->service = $service;
    }

    public function index(CaseIndexRequest $request)
    {
        // Log::info(['request' => $request->all()]);

        $filters = $request->validated();
        // Log::info(['filters' => $filters]);

        $cases = $this->service->list($filters);


        return CaseIndexResource::collection($cases);
    }

    public function store(CaseStoreRequest $request)
    {

        try {
            $case = $this->service->create($request->validated());
            return new CaseStoreResource($case);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro interno ao processar o registro da ocorrência.',
                'error'   => 'Não foi possível salvar os dados no banco.'
            ], 500);
        }
    }

    public function show(string $id)
    {
        try {

            $case = $this->service->show($id);

            return new CaseShowResource($case->load('category'));
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Erro ao processar a requisição.'
            ], 500);
        }
    }

    public function update(CaseUpdateRequest $request, string $id)
    {
        try {
            $data = $request->validated();
            if (empty($data)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhum dado válido foi fornecido para atualização.'
                ], 422);
            }
            $case = $this->service->show($id);

            $updatedCase = $this->service->update($case, $data);

            return new CaseUpdateResource($updatedCase);
        } catch (Exception $e) {
            return response()->json(['message' => 'Chamado não encontrado ou inativo.'], 404);
        }
    }

    public function toggleActive(string $id)
    {
        try {
            $case = $this->service->show($id);

            $this->service->changeActiveStatus($case);

            return response()->json(['message' => 'Chamado arquivado com sucesso.']);
        } catch (ModelNotFoundException $e) {

            return response()->json(['message' => 'Chamado não encontrado ou já inativo.'], 404);
        }
    }
}
