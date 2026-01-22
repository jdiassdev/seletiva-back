<?php

namespace App\Services;

use App\Models\CaseModel;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CaseService
{
    public function list(array $filters = [])
    {
        $query = DB::table('cases as cas')
            ->join('categories as cat', 'cas.category_id', 'cat.id')
            ->select([
                'cas.id',
                'cas.title',
                'cas.description',
                'cas.status',
                'cas.active',
                'cat.name as category',
                'cas.created_at',
                'cas.updated_at'
            ]);

        if (!isset($filters['active'])) {
            $query->where('cas.active', 'T');
        } else {
            $query->where('cas.active', $filters['active']);
        }

        $query->whereDate('cas.created_at', '>=', $filters['period_start'])
            ->whereDate('cas.created_at', '<=', $filters['period_end']);

        $query->when($filters['status'] ?? null, fn($q, $status) => $q->where('cas.status', $status))
            ->when($filters['category_id'] ?? null, fn($q, $cat) => $q->where('cat.id', $cat));



        return $query->orderBy('cas.created_at', 'desc')->get();
    }

    public function create(array $data)
    {
        $data['id'] = (string) Str::uuid();
        $data['active'] = 'T';

        $case = CaseModel::create($data);

        return $case->load('category');
    }

    public function show(string $id)
    {
        return CaseModel::with('category')
            ->where('id', $id)
            ->firstOrFail();
    }

    public function update(CaseModel $case, array $data)
    {


        $case->update($data);
        return $case;
    }

    public function changeActiveStatus(CaseModel $case)
    {
        $active = $case->active == 'F' ? 'T' : 'F';

        $case->update(['active' => $active]);
        return $case;
    }
}
