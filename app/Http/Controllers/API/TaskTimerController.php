<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\TaskTimer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskTimerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function start(Request $request, $taskId): JsonResponse
    {
        $task = Task::find($taskId);

        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        $this->authorize('view', $task);

        // Check if there's already a running timer
        $runningTimer = TaskTimer::where('task_id', $taskId)
            ->where('user_id', $request->user()->id)
            ->where('is_running', true)
            ->first();

        if ($runningTimer) {
            return response()->json([
                'message' => 'Timer already running for this task',
                'timer' => $runningTimer,
            ], 409);
        }

        $timer = TaskTimer::create([
            'task_id' => $taskId,
            'user_id' => $request->user()->id,
            'started_at' => now(),
            'is_running' => true,
        ]);

        return response()->json([
            'message' => 'Timer started successfully',
            'timer' => $timer,
        ], 201);
    }

    public function stop(Request $request, $timerId): JsonResponse
    {
        $timer = TaskTimer::with('task')->find($timerId);

        if (!$timer) {
            return response()->json(['message' => 'Timer not found'], 404);
        }

        if ($timer->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized to stop this timer'], 403);
        }

        if (!$timer->is_running) {
            return response()->json([
                'message' => 'Timer is not running',
            ], 400);
        }

        // Check if task still exists
        if (!$timer->task) {
            return response()->json(['message' => 'Associated task no longer exists'], 410);
        }

        $endedAt = now();

        // Use transaction for atomicity
        try {
            DB::transaction(function () use ($timer, $endedAt) {
                $timer->update([
                    'ended_at' => $endedAt,
                    'is_running' => false,
                ]);

                // Calculate duration and update task time_spent
                $durationInMinutes = $timer->started_at->diffInMinutes($endedAt);
                $timer->task->increment('time_spent', $durationInMinutes);
            });
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error stopping timer: ' . $e->getMessage()], 500);
        }

        $durationInMinutes = $timer->started_at->diffInMinutes($endedAt);

        return response()->json([
            'message' => 'Timer stopped successfully',
            'timer' => $timer->fresh(),
            'duration_minutes' => $durationInMinutes,
        ], 200);
    }

    public function current(Request $request, $taskId): JsonResponse
    {
        $task = Task::find($taskId);

        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        $this->authorize('view', $task);

        $timer = TaskTimer::where('task_id', $taskId)
            ->where('user_id', $request->user()->id)
            ->where('is_running', true)
            ->first();

        if (!$timer) {
            return response()->json([
                'message' => 'No running timer for this task',
                'timer' => null,
            ], 200);
        }

        return response()->json([
            'timer' => $timer,
            'elapsed_minutes' => $timer->started_at->diffInMinutes(now()),
        ], 200);
    }

    public function taskTimers(Request $request, $taskId): JsonResponse
    {
        $task = Task::find($taskId);

        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        $this->authorize('view', $task);

        $timers = $task->timers()->with('user')->orderBy('created_at', 'desc')->get();

        return response()->json([
            'timers' => $timers,
            'total_time_spent_minutes' => $task->time_spent ?? 0,
        ], 200);
    }
}

