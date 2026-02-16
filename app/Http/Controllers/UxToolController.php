<?php

namespace App\Http\Controllers;

use App\Models\UxTool;
use App\Models\UxStage;
use Illuminate\Http\Request;

class UxToolController extends Controller
{
    /**
     * Display a listing of tools.
     */
    public function index()
    {
        $tools = UxTool::with('stage')
            ->orderBy('order')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $tools
        ]);
    }

    /**
     * Store a newly created tool.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ux_stage_id' => 'required|exists:ux_stages,id',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string'
        ]);

        $maxOrder = UxTool::where('ux_stage_id', $validated['ux_stage_id'])
            ->max('order');

        $validated['order'] = $maxOrder ? $maxOrder + 1 : 1;

        $tool = UxTool::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Tool created successfully',
            'data' => $tool
        ], 201);
    }

    /**
     * Store tool directly under a specific stage.
     */
    public function storeForStage(Request $request, UxStage $stage)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string'
        ]);

        $maxOrder = $stage->tools()->max('order');

        $tool = $stage->tools()->create([
            'title' => $validated['title'],
            'content' => $validated['content'] ?? null,
            'order' => $maxOrder ? $maxOrder + 1 : 1
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Tool added to stage successfully',
            'data' => $tool
        ], 201);
    }

    /**
     * Show specific tool.
     */
    public function show(UxTool $uxTool)
    {
        return response()->json([
            'status' => true,
            'data' => $uxTool->load('stage')
        ]);
    }

    /**
     * Update tool.
     */
    public function update(Request $request, UxTool $uxTool)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'nullable|string'
        ]);

        $uxTool->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Tool updated successfully',
            'data' => $uxTool
        ]);
    }

    /**
     * Remove tool.
     */
    public function destroy(UxTool $uxTool)
    {
        $uxTool->delete();

        return response()->json([
            'status' => true,
            'message' => 'Tool deleted successfully'
        ]);
    }

    /**
     * Reorder tools (Drag & Drop)
     * Expected body:
     * [
     *   { "id": 5, "order": 1 },
     *   { "id": 3, "order": 2 }
     * ]
     */
    public function reorder(Request $request)
    {
        $request->validate([
            '*.id' => 'required|exists:ux_tools,id',
            '*.order' => 'required|integer'
        ]);

        foreach ($request->all() as $item) {
            UxTool::where('id', $item['id'])
                ->update(['order' => $item['order']]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Tools reordered successfully'
        ]);
    }

    /**
     * Get tools by stage
     */
    public function indexByStage(UxStage $stage)
    {
        $tools = $stage->tools()->orderBy('order')->get();

        return response()->json([
            'status' => true,
            'data' => $tools
        ]);
    }
}
