<?php

namespace App\Http\Controllers\Api\V1\Area;

use App\Http\Controllers\Controller;
use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        return Area::with('branch')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
        ]);

        $area = Area::create($data);

        return response()->json($area, 201);
    }

    public function show($id)
    {
        $area = Area::with('branch')->findOrFail($id);
        return response()->json($area);
    }

    public function update(Request $request, $id)
    {
        $area = Area::findOrFail($id);

        $data = $request->validate([
            'nama' => 'sometimes|string|max:255',
            'branch_id' => 'sometimes|exists:branches,id',
        ]);

        $area->update($data);

        return response()->json($area);
    }

    public function destroy($id)
    {
        $area = Area::findOrFail($id);
        $area->delete();

        return response()->json(null, 204);
    }
}
