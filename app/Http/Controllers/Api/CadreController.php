<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cadre;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CadreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $cadres = Cadre::with(['department', 'ranks'])->get();
        return response()->json($cadres);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $cadre = Cadre::create($validated);
        $cadre->load(['department', 'ranks']);
        return response()->json($cadre, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Cadre $cadre): JsonResponse
    {
        $cadre->load(['department', 'ranks', 'staff']);
        return response()->json($cadre);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cadre $cadre): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $cadre->update($validated);
        $cadre->load(['department', 'ranks']);
        return response()->json($cadre);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cadre $cadre): JsonResponse
    {
        $cadre->delete();
        return response()->json(['message' => 'Cadre deleted successfully']);
    }
}
