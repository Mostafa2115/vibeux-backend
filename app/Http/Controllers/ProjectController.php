<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects.
     */
    public function index(Request $request)
    {
        $projects = Project::where('user_id', $request->user()->id)->get();
        return response()->json([
            'status' => true,
            'data' => $projects
        ]);
    }


    /**
     * Store a newly created project.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'idea_description' => 'nullable|string',
            'problem_statement' => 'nullable|string',
            'target_audience' => 'nullable|string',
        ]);

        $project = Project::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Project created successfully',
            'data' => $project
        ], 201);
    }

    /**
     * Display the specified project.
     */
    public function show(string $id)
    {
        $project = Project::with(['user', 'surveys', 'uxStages'])->find($id);

        if (!$project) {
            return response()->json([
                'status' => false,
                'message' => 'Project not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $project
        ]);
    }

    /**
     * Update the specified project.
     */
    public function update(Request $request, string $id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json([
                'status' => false,
                'message' => 'Project not found'
            ], 404);
        }

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'idea_description' => 'nullable|string',
            'problem_statement' => 'nullable|string',
            'target_audience' => 'nullable|string',
        ]);

        $project->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Project updated successfully',
            'data' => $project
        ]);
    }

    /**
     * Remove the specified project.
     */
    public function destroy(string $id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json([
                'status' => false,
                'message' => 'Project not found'
            ], 404);
        }

        $project->delete();

        return response()->json([
            'status' => true,
            'message' => 'Project deleted successfully'
        ]);
    }
    public function search(Request $request)
{
    $request->validate([
        'query' => 'required|string'
    ]);

    $query = $request->query('query');

    $projects = Project::where('user_id', $request->user()->id)
        ->where(function ($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
            ->orWhere('problem_statement', 'like', "%{$query}%");
        })
        ->get();

    return response()->json([
        'status' => true,
        'data' => $projects
    ]);
}

}
