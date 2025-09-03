<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Cadre;
use App\Models\Rank;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExcelImportController extends Controller
{
    /**
     * Import staff data from Excel format.
     */
    public function importStaff(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'staff' => 'required|array',
            'staff.*.name' => 'required|string',
            'staff.*.email' => 'nullable|email',
            'staff.*.phone' => 'nullable|string',
            'staff.*.department' => 'required|string',
            'staff.*.position' => 'nullable|string',
            'staff.*.status' => 'nullable|string',
            'staff.*.join_date' => 'nullable|date',
            'staff.*.cno' => 'nullable|string',
            'staff.*.psn' => 'nullable|string',
            'staff.*.salary_scheme' => 'nullable|string',
            'staff.*.appointment_date' => 'nullable|date',
            'staff.*.last_promotion_date' => 'nullable|date',
            'departments' => 'required|array',
            'departments.*.name' => 'required|string',
            'departments.*.head' => 'nullable|string',
            'departments.*.staff_count' => 'nullable|integer',
            'cadres' => 'required|array',
            'cadres.*.name' => 'required|string',
            'cadres.*.description' => 'nullable|string',
            'cadres.*.department' => 'required|string',
            'ranks' => 'required|array',
            'ranks.*.name' => 'required|string',
            'ranks.*.cadre_name' => 'required|string',
            'ranks.*.level' => 'required|integer',
            'ranks.*.salary_grade' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Import departments
            $departmentMap = [];
            foreach ($validated['departments'] as $deptData) {
                $department = Department::updateOrCreate(
                    ['name' => $deptData['name']],
                    [
                        'head' => $deptData['head'] ?? null,
                        'staff_count' => $deptData['staff_count'] ?? 0,
                    ]
                );
                $departmentMap[$deptData['name']] = $department->id;
            }

            // Import cadres
            $cadreMap = [];
            foreach ($validated['cadres'] as $cadreData) {
                $cadre = Cadre::updateOrCreate(
                    ['name' => $cadreData['name']],
                    [
                        'description' => $cadreData['description'] ?? null,
                        'department_id' => $departmentMap[$cadreData['department']] ?? null,
                    ]
                );
                $cadreMap[$cadreData['name']] = $cadre->id;
            }

            // Import ranks
            $rankMap = [];
            foreach ($validated['ranks'] as $rankData) {
                $rank = Rank::updateOrCreate(
                    [
                        'name' => $rankData['name'],
                        'cadre_id' => $cadreMap[$rankData['cadre_name']] ?? null,
                    ],
                    [
                        'level' => $rankData['level'],
                        'salary_grade' => $rankData['salary_grade'] ?? null,
                    ]
                );
                $rankMap[$rankData['name']] = $rank->id;
            }

            // Import staff
            $staffCount = 0;
            foreach ($validated['staff'] as $staffData) {
                // Determine cadre and rank based on position
                $cadreId = $this->determineCadreFromPosition($staffData['position'] ?? '', $cadreMap);
                $rankId = $this->determineRankFromPosition($staffData['position'] ?? '', $rankMap);

                Staff::updateOrCreate(
                    ['email' => $staffData['email']],
                    [
                        'name' => $staffData['name'],
                        'phone' => $staffData['phone'] ?? null,
                        'department_id' => $departmentMap[$staffData['department']] ?? null,
                        'cadre_id' => $cadreId,
                        'rank_id' => $rankId,
                        'position' => $staffData['position'] ?? null,
                        'status' => $this->normalizeStatus($staffData['status'] ?? 'active'),
                        'join_date' => $staffData['join_date'] ?? null,
                        'cno' => $staffData['cno'] ?? null,
                        'psn' => $staffData['psn'] ?? null,
                        'salary_scheme' => $staffData['salary_scheme'] ?? null,
                        'appointment_date' => $staffData['appointment_date'] ?? null,
                        'last_promotion_date' => $staffData['last_promotion_date'] ?? null,
                        'avatar' => $this->generateAvatar($staffData['name']),
                    ]
                );
                $staffCount++;
            }

            DB::commit();

            return response()->json([
                'message' => 'Data imported successfully',
                'summary' => [
                    'departments' => count($validated['departments']),
                    'cadres' => count($validated['cadres']),
                    'ranks' => count($validated['ranks']),
                    'staff' => $staffCount,
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Excel import failed: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Import failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get import summary statistics.
     */
    public function getSummary(): JsonResponse
    {
        $summary = [
            'total_departments' => Department::count(),
            'total_cadres' => Cadre::count(),
            'total_ranks' => Rank::count(),
            'total_staff' => Staff::count(),
            'staff_by_department' => Department::withCount('staff')->get(),
            'staff_by_status' => Staff::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get(),
        ];

        return response()->json($summary);
    }

    /**
     * Determine cadre ID from position.
     */
    private function determineCadreFromPosition(string $position, array $cadreMap): ?int
    {
        $position = strtolower($position);
        
        if (str_contains($position, 'medical') || str_contains($position, 'doctor')) {
            return $cadreMap['Medical'] ?? null;
        }
        if (str_contains($position, 'nursing') || str_contains($position, 'nurse')) {
            return $cadreMap['Nursing'] ?? null;
        }
        if (str_contains($position, 'laboratory') || str_contains($position, 'lab')) {
            return $cadreMap['Laboratory'] ?? null;
        }
        if (str_contains($position, 'pharmacy') || str_contains($position, 'pharmacist')) {
            return $cadreMap['Pharmacy'] ?? null;
        }
        
        return $cadreMap['Administrative'] ?? null;
    }

    /**
     * Determine rank ID from position.
     */
    private function determineRankFromPosition(string $position, array $rankMap): ?int
    {
        // Simple mapping - you can enhance this based on your specific needs
        foreach ($rankMap as $rankName => $rankId) {
            if (str_contains(strtolower($position), strtolower($rankName))) {
                return $rankId;
            }
        }
        
        return null;
    }

    /**
     * Normalize status values.
     */
    private function normalizeStatus(string $status): string
    {
        $status = strtolower(trim($status));
        
        switch ($status) {
            case 'active':
            case 'working':
                return 'active';
            case 'inactive':
            case 'suspended':
                return 'inactive';
            case 'on-leave':
            case 'leave':
                return 'on-leave';
            case 'retired':
            case 'retirement':
                return 'retired';
            default:
                return 'active';
        }
    }

    /**
     * Generate avatar URL for staff.
     */
    private function generateAvatar(string $name): string
    {
        $encodedName = urlencode($name);
        return "https://ui-avatars.com/api/?name={$encodedName}&background=0D8ABC&color=fff";
    }
}
