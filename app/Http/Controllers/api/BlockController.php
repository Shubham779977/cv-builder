<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Block;

class BlockController extends Controller
{
    public function index($template_id){
        $blocks = Block::where('template_id', $template_id)->get();
        return response()->json($blocks);
    }

    public function store(Request $request)
{
    $request->validate([
        'cv_id'       => 'required|exists:cvs,id',
        'block_type'  => 'required|string',
        'block_data'  => 'nullable',
        'block_title' => 'nullable|string',
        'block_order' => 'nullable|integer',
        'block_meta'  => 'nullable',
    ]);

    $block = Block::create([
        'cv_id'       => $request->cv_id,
        'block_type'  => $request->block_type,
        'block_title' => $request->block_title ?? strtoupper(str_replace('_', ' ', $request->block_type)),
        'block_order' => $request->block_order ?? 0,
        'block_data'  => is_array($request->block_data) ? json_encode($request->block_data) : $request->block_data,
        'block_meta'  => $request->block_meta,
    ]);

    return response()->json([
        'message' => 'Block created successfully',
        'id'      => $block->id
    ]);
}
    

    // Get single block
    public function show($id)
    {
        $block = Block::findOrFail($id);
        return response()->json($block);
    }

    // Update block
    // Update block
public function update(Request $request, $id)
{
    $request->validate([
        'block_type'  => 'required|string',
        'block_data'  => 'nullable',
        'block_title' => 'nullable|string',
        'block_order' => 'nullable|integer',
        'block_meta'  => 'nullable',
    ]);

    $block = Block::findOrFail($id);

    $block->update([
        'block_type'  => $request->block_type,
        'block_title' => $request->block_title ?? $block->block_title,
        'block_order' => $request->block_order ?? $block->block_order,
        'block_data'  => is_array($request->block_data) ? json_encode($request->block_data) : $request->block_data,
        'block_meta'  => $request->block_meta ?? $block->block_meta,
    ]);

    return response()->json([
        'message' => 'Block updated successfully',
        'block'   => $block
    ]);
}


    // Delete block
    public function destroy($id)
    {
        $block = Block::findOrFail($id);
        $block->delete();

        return response()->json(['message' => 'Block deleted successfully']);
    }
}
