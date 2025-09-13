<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Statistic;
use Illuminate\Http\Request;

class StatisticController extends Controller
{
    public function index()
    {
        $statistics = Statistic::included()->filter()->sort()->getOrPaginate();
        return response()->json($statistics);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'total_rides' => 'nullable|integer|min:0',
            'total_distance' => 'nullable|numeric|min:0',
            'total_time' => 'nullable|numeric|min:0',
            'calories_burned' => 'nullable|numeric|min:0',
            'average_speed' => 'nullable|numeric|min:0',
            'user_id' => 'required|exists:users,id',
        ]);

        $statistic = Statistic::create($data);
        return response()->json($statistic, 201);
    }

    public function show($id)
    {
        $statistic = Statistic::included()->findOrFail($id);
        return response()->json($statistic);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'total_rides' => 'nullable|integer|min:0',
            'total_distance' => 'nullable|numeric|min:0',
            'total_time' => 'nullable|numeric|min:0',
            'calories_burned' => 'nullable|numeric|min:0',
            'average_speed' => 'nullable|numeric|min:0',
            'user_id' => 'required|exists:users,id',
        ]);

        $statistic = Statistic::findOrFail($id);
        $statistic->update($data);

        return response()->json($statistic);
    }

    public function destroy($id)
    {
        $statistic = Statistic::findOrFail($id);
        $statistic->delete();

        return response()->json(null, 204);
    }
}
