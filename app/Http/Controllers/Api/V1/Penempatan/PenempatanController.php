<?php

namespace App\Http\Controllers\Api\V1\Penempatan;

use App\Http\Controllers\Controller;
use App\Models\Branch;
     use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class PenempatanController extends Controller
{

public function getUserBranchArea($user_id)
{
    // Ambil data employee beserta branch & area sekaligus
    $data = DB::table('employees as e')
        ->leftJoin('branches as b', 'e.branch_id', '=', 'b.id')
        ->leftJoin('area as a', 'e.area', '=', 'a.id')
        ->where('e.user_id', $user_id)
        ->select(
            'e.user_id',
            'b.id as branch_id',
            'b.name as branch_name',  // pastikan kolom branch masih 'name'
            'a.id as area_id',
            'a.nama as area_name'     // ganti 'name' jadi 'nama'
        )
        ->first();


    if (!$data) {
        return response()->json(['message' => 'User not found'], 404);
    }

    // Kembalikan hasil sebagai object
    return response()->json([
        'user_id' => $data->user_id,
        'branch' => [
            'id' => $data->branch_id,
            'name' => $data->branch_name,
        ],
        'area' => [
            'id' => $data->area_id,
            'name' => $data->area_name,
        ],
    ]);
}
    public function index()
    {
        $areas = Branch::paginate(10);
        return response()->json($areas);
    }

    // Simpan data area baru
    public function store(Request $request)
    {
        $area = Branch::create($request->all());
        return response()->json($area, 201);
    }

    // Detail area by ID
    public function show($id)
    {
        $area = Branch::findOrFail($id);
        return response()->json($area);
    }

    // Update data area
    public function update(Request $request, $id)
    {
        $area = Branch::findOrFail($id);
        $area->update($request->all());
        return response()->json($area);
    }

    // Soft delete
    public function destroy($id)
    {
        $area = Branch::findOrFail($id);
        $area->delete();
        return response()->json(['message' => 'Area deleted successfully']);
    }
}
