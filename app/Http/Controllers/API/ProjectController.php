<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Workspace;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function store(Request $request, $workspaceId): JsonResponse
    {
        $workspace = Workspace::find($workspaceId);

        if (!$workspace) {
            return response()->json(['message' => 'Workspace not found'], 404);
        }

        // Verify user is a workspace member before allowing project creation
        $isMember = $workspace->members()->where('user_id', $request->user()->id)->exists();
        if (!$isMember) {
            return response()->json(['message' => 'Unauthorized - not a workspace member'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project = Project::create([
            'workspace_id' => $workspaceId,
            'admin_id' => $request->user()->id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        return response()->json([
            'message' => 'Project created successfully',
            'project' => $project,
        ], 201);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $project = Project::with('workspace', 'admin', 'tasks.assignee')->find($id);

        if (!$project) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        $this->authorize('view', $project);

        // Use already loaded tasks to avoid N+1 queries
        $tasks = $project->tasks;
        $stats = [
            'total_tasks' => count($tasks),
            'completed_tasks' => $tasks->where('status', 'Done')->count(),
            'in_progress_tasks' => $tasks->where('status', 'In Progress')->count(),
        ];

        return response()->json([
            'project' => $project,
            'stats' => $stats,
        ], 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        $this->authorize('update', $project);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if (!empty($validated)) {
            $project->update($validated);
        }

        return response()->json([
            'message' => 'Project updated successfully',
            'project' => $project,
        ], 200);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        $this->authorize('delete', $project);

        $project->delete();

        return response()->json([
            'message' => 'Project deleted successfully',
        ], 200);
    }
}

