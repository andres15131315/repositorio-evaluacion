<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Configuration;
use Illuminate\Http\Request;

class ConfigurationController extends Controller
{
    public function index()
    {
        $configs = Configuration::included()->filter()->sort()->getOrPaginate();
        return response()->json($configs);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'preferences' => 'required|json',
            'terms_of_use' => 'required|string',
        ]);

        $config = Configuration::create($data);
        return response()->json($config, 201);
    }

    public function show(string $id)
    {
        $config = Configuration::included()->findOrFail($id);
        return response()->json($config);
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'preferences' => 'nullable|json',
            'terms_of_use' => 'nullable|string',
        ]);

        $config = Configuration::findOrFail($id);
        $config->update($data);

        return response()->json($config);
    }

    public function destroy(string $id)
    {
        $config = Configuration::findOrFail($id);
        $config->delete();

        return response()->json(null, 204);
    }
}
