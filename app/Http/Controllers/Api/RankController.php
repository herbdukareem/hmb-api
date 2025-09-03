<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rank;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RankController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $ranks = Rank::with('cadre')->orderBy('level')->get();
        return response()->json($ranks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cadre_id' => 'required|exists:cadres,id',
            'level' => 'required|integer|min:1',
            'salary_grade' => 'nullable|string|max:100',
        ]);

        $rank = Rank::create($validated);
        $rank->load('cadre');
        return response()->json($rank, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Rank $rank): JsonResponse
    {
        $rank->load(['cadre', 'staff']);
        return response()->json($rank);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rank $rank): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cadre_id' => 'required|exists:cadres,id',
            'level' => 'required|integer|min:1',
            'salary_grade' => 'nullable|string|max:100',
        ]);

        $rank->update($validated);
        $rank->load('cadre');
        return response()->json($rank);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rank $rank): JsonResponse
    {
        $rank->delete();
        return response()->json(['message' => 'Rank deleted successfully']);
    }
}
