<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Staff::with(['department', 'cadre', 'rank']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by department
        if ($request->has('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Search by name or email
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $staff = $query->paginate($request->get('per_page', 15));

        return response()->json($staff);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:staff,email',
            'phone' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
            'cadre_id' => 'nullable|exists:cadres,id',
            'rank_id' => 'nullable|exists:ranks,id',
            'position' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive,on-leave,retired',
            'join_date' => 'nullable|date',
            'cno' => 'nullable|string|max:50',
            'psn' => 'nullable|string|max:50',
            'salary_scheme' => 'nullable|string|max:50',
            'appointment_date' => 'nullable|date',
            'last_promotion_date' => 'nullable|date',
            'retirement_date' => 'nullable|date',
            'years_of_service' => 'nullable|integer|min:0',
            'pension_status' => 'nullable|in:pending,approved,rejected',
        ]);

        $staff = Staff::create($validated);
        $staff->load(['department', 'cadre', 'rank']);

        return response()->json($staff, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Staff $staff): JsonResponse
    {
        $staff->load(['department', 'cadre', 'rank', 'promotions', 'leaves', 'documents']);
        return response()->json($staff);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Staff $staff): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:staff,email,' . $staff->id,
            'phone' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
            'cadre_id' => 'nullable|exists:cadres,id',
            'rank_id' => 'nullable|exists:ranks,id',
            'position' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive,on-leave,retired',
            'join_date' => 'nullable|date',
            'cno' => 'nullable|string|max:50',
            'psn' => 'nullable|string|max:50',
            'salary_scheme' => 'nullable|string|max:50',
            'appointment_date' => 'nullable|date',
            'last_promotion_date' => 'nullable|date',
            'retirement_date' => 'nullable|date',
            'years_of_service' => 'nullable|integer|min:0',
            'pension_status' => 'nullable|in:pending,approved,rejected',
        ]);

        $staff->update($validated);
        $staff->load(['department', 'cadre', 'rank']);

        return response()->json($staff);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Staff $staff): JsonResponse
    {
        $staff->delete();
        return response()->json(['message' => 'Staff deleted successfully']);
    }

    /**
     * Get staff statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_staff' => Staff::count(),
            'active_staff' => Staff::where('status', 'active')->count(),
            'on_leave' => Staff::where('status', 'on-leave')->count(),
            'retired' => Staff::where('status', 'retired')->count(),
            'by_department' => Staff::selectRaw('department_id, COUNT(*) as count')
                ->with('department:id,name')
                ->groupBy('department_id')
                ->get(),
            'by_cadre' => Staff::selectRaw('cadre_id, COUNT(*) as count')
                ->with('cadre:id,name')
                ->groupBy('cadre_id')
                ->get(),
        ];

        return response()->json($stats);
    }

    /**
     * Generate PDF profile for staff member.
     */
    public function generateProfilePDF(Staff $staff)
    {
        $staff->load(['department', 'cadre', 'rank', 'documents', 'promotions', 'leaves']);

        $html = view('staff.profile-pdf', compact('staff'))->render();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
        $pdf->setPaper('A4', 'portrait');

        $fileName = 'staff_profile_' . $staff->id . '_' . date('Y-m-d') . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Upload avatar for staff member.
     */
    public function uploadAvatar(Request $request): JsonResponse
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $fileName = time() . '_' . \Illuminate\Support\Str::random(10) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('avatars', $fileName, 'public');

            return response()->json([
                'file_url' => \Illuminate\Support\Facades\Storage::url($filePath),
                'file_name' => $fileName,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to upload avatar',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
