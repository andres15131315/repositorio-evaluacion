<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InterestPlace;
use Illuminate\Http\Request;

class InterestPlaceController extends Controller
{
    public function index()
    {
        $places = InterestPlace::included()->filter()->sort()->getOrPaginate();
        return response()->json($places);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'required|string|max:255',
            'place_type' => 'required|string|max:50',
            'location' => 'required|string|max:191',
        ]);

        $place = InterestPlace::create($data);
        return response()->json($place, 201);
    }

    public function show(string $id)
    {
        $place = InterestPlace::included()->findOrFail($id);
        return response()->json($place);
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'name' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:255',
            'place_type' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:191',
        ]);

        $place = InterestPlace::findOrFail($id);
        $place->update($data);

        return response()->json($place);
    }

    public function destroy(string $id)
    {
        $place = InterestPlace::findOrFail($id);
        $place->delete();

        return response()->json(null, 204);
    }
}
