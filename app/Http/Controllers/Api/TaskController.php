<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Task::with(['assignedUsers', 'creator']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by assigned user
        if ($request->has('assigned_to')) {
            $query->whereHas('assignedUsers', function ($q) use ($request) {
                $q->where('user_id', $request->assigned_to);
            });
        }

        // Search by title or description
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $tasks = $query->orderBy('created_at', 'desc')
                      ->paginate($request->get('per_page', 15));

        return response()->json($tasks);
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:todo,in-progress,completed',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date|after:today',
            'assigned_to' => 'nullable|array',
            'assigned_to.*' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $task = Task::create([
                'title' => $request->title,
                'description' => $request->description,
                'status' => $request->status,
                'priority' => $request->priority,
                'due_date' => $request->due_date,
                'created_by' => auth()->id() ?? 1, // Default to admin if no auth
            ]);

            // Assign users to task
            if ($request->has('assigned_to') && is_array($request->assigned_to)) {
                $task->assignedUsers()->sync($request->assigned_to);
            }

            $task->load(['assignedUsers', 'creator']);
            return response()->json($task, 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task): JsonResponse
    {
        $task->load(['assignedUsers', 'creator']);
        return response()->json($task);
    }

    /**
     * Update the specified task.
     */
    public function update(Request $request, Task $task): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:todo,in-progress,completed',
            'priority' => 'sometimes|in:low,medium,high',
            'due_date' => 'nullable|date',
            'assigned_to' => 'nullable|array',
            'assigned_to.*' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $task->update($request->only([
                'title', 'description', 'status', 'priority', 'due_date'
            ]));

            // Update completed_at timestamp if status is completed
            if ($request->status === 'completed' && $task->status !== 'completed') {
                $task->update(['completed_at' => now()]);
            } elseif ($request->status !== 'completed') {
                $task->update(['completed_at' => null]);
            }

            // Update assigned users
            if ($request->has('assigned_to')) {
                $task->assignedUsers()->sync($request->assigned_to ?? []);
            }

            $task->load(['assignedUsers', 'creator']);
            return response()->json($task);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task): JsonResponse
    {
        try {
            $task->delete();
            return response()->json(['message' => 'Task deleted successfully']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Assign users to a task.
     */
    public function assignUsers(Request $request, Task $task): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $task->assignedUsers()->sync($request->user_ids);
            $task->load(['assignedUsers', 'creator']);
            return response()->json($task);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to assign users',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update task status.
     */
    public function updateStatus(Request $request, Task $task): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:todo,in-progress,completed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $task->update(['status' => $request->status]);

            // Update completed_at timestamp
            if ($request->status === 'completed') {
                $task->update(['completed_at' => now()]);
            } else {
                $task->update(['completed_at' => null]);
            }

            $task->load(['assignedUsers', 'creator']);
            return response()->json($task);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get task statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_tasks' => Task::count(),
            'todo_tasks' => Task::where('status', 'todo')->count(),
            'in_progress_tasks' => Task::where('status', 'in-progress')->count(),
            'completed_tasks' => Task::where('status', 'completed')->count(),
            'overdue_tasks' => Task::where('due_date', '<', now())
                                  ->where('status', '!=', 'completed')
                                  ->count(),
            'by_priority' => [
                'high' => Task::where('priority', 'high')->count(),
                'medium' => Task::where('priority', 'medium')->count(),
                'low' => Task::where('priority', 'low')->count(),
            ],
        ];

        return response()->json($stats);
    }
}
