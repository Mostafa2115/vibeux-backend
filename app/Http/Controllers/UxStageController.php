<?php

namespace App\Http\Controllers;

use App\Models\UxStage;
use Illuminate\Http\Request;

class UxStageController extends Controller
{
    /**
     * Display all UX stages.
     */
    public function index()
    {
        $stages = UxStage::with('project')->orderBy('order')->get();

        return response()->json([
            'status' => true,
            'data' => $stages
        ]);
    }

    /**
     * Store a new UX stage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'name' => 'required|in:empathize,define,ideate,prototype,test',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'steps' => 'nullable|array',
            'tools' => 'nullable|array' // لو هتضيف tools من البداية
        ]);

        $stage = UxStage::create([
            'project_id' => $request->project_id,
            'name' => $request->name,
            'order' => $request->order ?? 0,
            'is_active' => $request->is_active ?? true,
            'steps' => $request->steps ?? [],
            'tools' => $request->tools ?? []
        ]);

        return response()->json([
            'status' => true,
            'message' => 'UX Stage created successfully',
            'data' => $stage
        ], 201);
    }

    /**
     * Display a specific UX stage.
     */
    public function show(string $id)
    {
        $stage = UxStage::with('project')->find($id);

        if (!$stage) {
            return response()->json([
                'status' => false,
                'message' => 'UX Stage not found'
            ], 404);
        }

        // التأكد من null للـ steps و tools
        $stage->steps = $stage->steps ?? [];
        $stage->tools = $stage->tools ?? [];

        return response()->json([
            'status' => true,
            'data' => $stage
        ]);
    }

    /**
     * Update a UX stage.
     */
    public function update(Request $request, string $id)
    {
        $stage = UxStage::find($id);

        if (!$stage) {
            return response()->json([
                'status' => false,
                'message' => 'UX Stage not found'
            ], 404);
        }

        $request->validate([
            'name' => 'sometimes|in:empathize,define,ideate,prototype,test',
            'order' => 'sometimes|integer',
            'is_active' => 'sometimes|boolean',
            'steps' => 'nullable|array',
            'tools' => 'nullable|array'
        ]);

        $stage->update([
            'name' => $request->name ?? $stage->name,
            'order' => $request->order ?? $stage->order,
            'is_active' => $request->is_active ?? $stage->is_active,
            'steps' => $request->steps ?? $stage->steps,
            'tools' => $request->tools ?? $stage->tools
        ]);

        return response()->json([
            'status' => true,
            'message' => 'UX Stage updated successfully',
            'data' => $stage
        ]);
    }

    /**
     * Delete a UX stage.
     */
    public function destroy(string $id)
    {
        $stage = UxStage::find($id);

        if (!$stage) {
            return response()->json([
                'status' => false,
                'message' => 'UX Stage not found'
            ], 404);
        }

        $stage->delete();

        return response()->json([
            'status' => true,
            'message' => 'UX Stage deleted successfully'
        ]);
    }

    /**
     * Add a step to a UX stage.
     */
    public function addStep(Request $request, $id)
    {
        $stage = UxStage::find($id);
        if (!$stage) return response()->json(['status' => false, 'message' => 'UX Stage not found'], 404);

        $request->validate(['step' => 'required|string']);

        $steps = $stage->steps ?? [];
        $steps[] = $request->step;

        $stage->steps = $steps;
        $stage->save();

        return response()->json([
            'status' => true,
            'message' => 'Step added successfully',
            'data' => $stage
        ]);
    }

    /**
     * Remove a step from a UX stage.
     */
    public function removeStep(Request $request, $id)
    {
        $stage = UxStage::find($id);
        if (!$stage) return response()->json(['status' => false, 'message' => 'UX Stage not found'], 404);

        $request->validate(['step_index' => 'required|integer']);

        $steps = $stage->steps ?? [];
        if (!isset($steps[$request->step_index])) {
            return response()->json(['status' => false, 'message' => 'Step index invalid'], 400);
        }

        unset($steps[$request->step_index]);
        $stage->steps = array_values($steps);
        $stage->save();

        return response()->json([
            'status' => true,
            'message' => 'Step removed successfully',
            'data' => $stage
        ]);
    }

    /**
     * GET all tools for a UX stage
     */
    public function tools($id)
    {
        $stage = UxStage::find($id);
        if (!$stage) return response()->json(['status' => false, 'message' => 'UX Stage not found'], 404);

        $tools = $stage->tools ?? [];

        return response()->json([
            'status' => true,
            'data' => $tools
        ]);
    }
}
