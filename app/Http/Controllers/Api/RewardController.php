<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    public function index()
    {
        $rewards = Reward::included()->filter()->sort()->getOrPaginate();
        return response()->json($rewards);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:badge,discount,gift,customization',
            'image_url' => 'nullable|string|max:255',
        ]);

        $reward = Reward::create($data);
        return response()->json($reward, 201);
    }

    public function show($id)
    {
        $reward = Reward::included()->findOrFail($id);
        return response()->json($reward);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:badge,discount,gift,customization',
            'image_url' => 'nullable|string|max:255',
        ]);

        $reward = Reward::findOrFail($id);
        $reward->update($data);

        return response()->json($reward);
    }

    public function destroy($id)
    {
        $reward = Reward::findOrFail($id);
        $reward->delete();

        return response()->json(null, 204);
    }
}
