<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\RecurringTask;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecurringTaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function store(Request $request, $projectId): JsonResponse
    {
        $project = Project::find($projectId);

        if (!$project) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        $this->authorize('view', $project);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'nullable|in:Low,Medium,High',
            'assigned_to' => 'nullable|exists:users,id',
            'frequency' => 'required|in:weekly,biweekly,monthly',
        ]);

        $recurringTask = RecurringTask::create([
            'project_id' => $projectId,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'priority' => $validated['priority'] ?? 'Medium',
            'assigned_to' => $validated['assigned_to'] ?? null,
            'frequency' => $validated['frequency'],
            'next_occurrence' => $this->getNextOccurrence($validated['frequency']),
        ]);

        return response()->json([
            'message' => 'Recurring task created successfully',
            'recurring_task' => $recurringTask,
        ], 201);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $recurringTask = RecurringTask::with('project', 'assignee')->find($id);

        if (!$recurringTask) {
            return response()->json(['message' => 'Recurring task not found'], 404);
        }

        $this->authorize('view', $recurringTask->project);

        return response()->json([
            'recurring_task' => $recurringTask,
        ], 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $recurringTask = RecurringTask::with('project')->find($id);

        if (!$recurringTask) {
            return response()->json(['message' => 'Recurring task not found'], 404);
        }

        $this->authorize('view', $recurringTask->project);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'sometimes|in:Low,Medium,High',
            'assigned_to' => 'nullable|exists:users,id',
            'frequency' => 'sometimes|in:weekly,biweekly,monthly',
        ]);

        // If frequency is updated, recalculate next_occurrence
        if (!empty($validated['frequency']) && $validated['frequency'] !== $recurringTask->frequency) {
            $validated['next_occurrence'] = $this->getNextOccurrence($validated['frequency']);
        }

        if (!empty($validated)) {
            $recurringTask->update($validated);
        }

        return response()->json([
            'message' => 'Recurring task updated successfully',
            'recurring_task' => $recurringTask,
        ], 200);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $recurringTask = RecurringTask::with('project')->find($id);

        if (!$recurringTask) {
            return response()->json(['message' => 'Recurring task not found'], 404);
        }

        $this->authorize('view', $recurringTask->project);

        $recurringTask->delete();

        return response()->json([
            'message' => 'Recurring task deleted successfully',
        ], 200);
    }

    private function getNextOccurrence(string $frequency): Carbon
    {
        return match ($frequency) {
            'weekly' => now()->addWeek(),
            'biweekly' => now()->addWeeks(2),
            'monthly' => now()->addMonth(),
            default => now()->addWeek(),
        };
    }
}

