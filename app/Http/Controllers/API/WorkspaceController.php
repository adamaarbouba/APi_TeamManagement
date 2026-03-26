<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Workspace;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkspaceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $workspaces = $user->workspaces()->with('members', 'projects')->get();

        return response()->json([
            'workspaces' => $workspaces,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $workspace = Workspace::create([
            'user_id' => $request->user()->id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        // Add creator as admin member
        $workspace->members()->attach($request->user()->id, ['role' => 'admin']);

        return response()->json([
            'message' => 'Workspace created successfully',
            'workspace' => $workspace,
        ], 201);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $workspace = Workspace::with('members', 'projects.tasks')->find($id);

        if (!$workspace) {
            return response()->json(['message' => 'Workspace not found'], 404);
        }

        $this->authorize('view', $workspace);

        return response()->json([
            'workspace' => $workspace,
        ], 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $workspace = Workspace::find($id);

        if (!$workspace) {
            return response()->json(['message' => 'Workspace not found'], 404);
        }

        $this->authorize('update', $workspace);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $workspace->update($validated);

        return response()->json([
            'message' => 'Workspace updated successfully',
            'workspace' => $workspace,
        ], 200);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $workspace = Workspace::find($id);

        if (!$workspace) {
            return response()->json(['message' => 'Workspace not found'], 404);
        }

        $this->authorize('delete', $workspace);

        $workspace->delete();

        return response()->json([
            'message' => 'Workspace deleted successfully',
        ], 200);
    }
}
