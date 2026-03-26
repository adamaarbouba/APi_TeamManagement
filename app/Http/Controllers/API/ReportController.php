<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Configuration for stagnation period (days without activity)
    private const STAGNATION_DAYS = 3;

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function workload(Request $request, $projectId): JsonResponse
    {
        $project = Project::with('tasks.assignee')->find($projectId);

        if (!$project) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        $this->authorize('view', $project);

        // Use already loaded tasks and group them for better performance
        $workload = $project->tasks
            ->whereNotNull('assigned_to')
            ->groupBy('assigned_to')
            ->map(function ($tasks, $userId) {
                $assignee = $tasks->first()->assignee;

                if (!$assignee) {
                    return null;
                }

                return [
                    'user_id' => $assignee->id,
                    'user_name' => $assignee->name,
                    'total_tasks' => $tasks->count(),
                    'completed_tasks' => $tasks->where('status', 'Done')->count(),
                    'in_progress_tasks' => $tasks->where('status', 'In Progress')->count(),
                    'total_time_spent' => $tasks->sum('time_spent') ?? 0,
                ];
            })
            ->filter()
            ->values();

        return response()->json([
            'workload' => $workload,
        ], 200);
    }

    public function anomalies(Request $request, $projectId): JsonResponse
    {
        $project = Project::find($projectId);

        if (!$project) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        $this->authorize('view', $project);

        // Find stagnant tasks (not updated for configured days)
        $stagnantTasks = Task::where('project_id', $projectId)
            ->where('status', '!=', 'Done')
            ->where('updated_at', '<', now()->subDays(self::STAGNATION_DAYS))
            ->with('assignee')
            ->get();

        // Find overdue tasks (deadline passed and not done)
        $overdueTasks = Task::where('project_id', $projectId)
            ->where('status', '!=', 'Done')
            ->whereNotNull('deadline')
            ->where('deadline', '<', now())
            ->with('assignee')
            ->get();

        return response()->json([
            'stagnant_tasks' => $stagnantTasks,
            'overdue_tasks' => $overdueTasks,
            'stagnation_threshold_days' => self::STAGNATION_DAYS,
            'total_issues' => $stagnantTasks->count() + $overdueTasks->count(),
        ], 200);
    }
}

