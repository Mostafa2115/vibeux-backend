<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    /**
     * Display a listing of surveys.
     */
    public function index()
    {
        $surveys = Survey::with(['project', 'questions', 'responses'])->get();

        return response()->json([
            'status' => true,
            'data' => $surveys
        ]);
    }

    /**
     * Store a newly created survey.
     */
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'nullable|string|max:255',
            'is_published' => 'boolean'
        ]);

        $survey = Survey::create([
            'project_id' => $request->project_id,
            'title' => $request->title,
            'is_published' => $request->is_published ?? false,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Survey created successfully',
            'data' => $survey
        ], 201);
    }

    /**
     * Display the specified survey.
     */
    public function show(string $id)
    {
        $survey = Survey::with([
            'project',
            'questions',
            'responses.answers'
        ])->find($id);

        if (!$survey) {
            return response()->json([
                'status' => false,
                'message' => 'Survey not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $survey
        ]);
    }

    /**
     * Update the specified survey.
     */
    public function update(Request $request, string $id)
    {
        $survey = Survey::find($id);

        if (!$survey) {
            return response()->json([
                'status' => false,
                'message' => 'Survey not found'
            ], 404);
        }

        $request->validate([
            'title' => 'nullable|string|max:255',
            'is_published' => 'boolean'
        ]);

        $survey->update([
            'title' => $request->title ?? $survey->title,
            'is_published' => $request->is_published ?? $survey->is_published,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Survey updated successfully',
            'data' => $survey
        ]);
    }

    /**
     * Remove the specified survey.
     */
    public function destroy(string $id)
    {
        $survey = Survey::find($id);

        if (!$survey) {
            return response()->json([
                'status' => false,
                'message' => 'Survey not found'
            ], 404);
        }

        $survey->delete();

        return response()->json([
            'status' => true,
            'message' => 'Survey deleted successfully'
        ]);
    }
}
