<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profiles = Profile::included()->filter()->sort()->getOrPaginate();
        return response()->json($profiles);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'gender' => 'nullable|string',
            'profile_ph' => 'nullable|string',
            'description' => 'nullable|string',
            'nickname' => 'required|string|max:255',
            'cyclist_type' => 'nullable|string',
            'busy_routes' => 'nullable|string',
            'achievements' => 'nullable|string',
            'user_id' => 'required|exists:users,id',
            'configuration_id' => 'nullable|exists:configurations,id',
        ]);

        $profile = Profile::create($data);
        return response()->json($profile, 201);
    }

    public function show($id)
    {
        $profile = Profile::included()->findOrFail($id);
        return response()->json($profile);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'gender' => 'nullable|string',
            'profile_ph' => 'nullable|string',
            'description' => 'nullable|string',
            'nickname' => 'required|string|max:255',
            'cyclist_type' => 'nullable|string',
            'busy_routes' => 'nullable|string',
            'achievements' => 'nullable|string',
            'user_id' => 'required|exists:users,id',
            'configuration_id' => 'nullable|exists:configurations,id',
        ]);

        $profile = Profile::findOrFail($id);
        $profile->update($data);

        return response()->json($profile);
    }

    public function destroy($id)
    {
        $profile = Profile::findOrFail($id);
        $profile->delete();

        return response()->json(null, 204);
    }
}
