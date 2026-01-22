<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = DB::table('categories as cat')
            ->select(
                'cat.id',
                'cat.name'
            )->get();

        return response()->json([
            'data' => $categories
        ]);
    }
}
