<?php

namespace App\Http\Controllers\Project;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AdminBaseController;
use Illuminate\Support\Facades\Validator;

class PosController extends AdminBaseController
{
    public function __construct(Request $request)
    {
        $this->title = "ERP ABB | Pos";
        $this->path = "project/Pos";
        $this->id = $request->route()->parameter('id');
    }

public function addData(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'longitude' => 'required|numeric',
        'latitude' => 'required|numeric',
        'radius' => 'required|numeric',
        'place_name' => 'required|string|max:255',
        'branch_id' => 'required|exists:branches,id', // Validasi branch_id
    ]);

    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()], 422);
    }

    try {
        DB::table('pos')->insert([
            'name' => $request->name,
            'longitude' => $request->longitude,
            'latitude' => $request->latitude,
            'radius' => $request->radius,
            'place_name' => $request->place_name,
            'branch_id' => $request->branch_id, // Simpan branch_id
        ]);

        return response()->json(['message' => 'Data Pos berhasil ditambahkan'], 201);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

// Mengupdate data Pos
public function updateData(Request $request)
{
    $validator = Validator::make($request->all(), [
        'id' => 'required|exists:pos,id',
        'name' => 'required|string|max:255',
        'longitude' => 'required|numeric',
        'latitude' => 'required|numeric',
        'radius' => 'required|numeric',
        'place_name' => 'required|string|max:255',
        'branch_id' => 'required|exists:branches,id', // Validasi branch_id
    ]);

    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()], 422);
    }

    try {
        DB::table('pos')->where('id', $request->id)->update([
            'name' => $request->name,
            'longitude' => $request->longitude,
            'latitude' => $request->latitude,
            'radius' => $request->radius,
            'place_name' => $request->place_name,
            'branch_id' => $request->branch_id, // Pastikan branch_id diperbarui
        ]);

        return response()->json(['message' => 'Data Pos berhasil diperbarui'], 200);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}


    // Menghapus data Pos
    public function deleteData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:pos,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        try {
            DB::table('pos')->where('id', $request->id)->delete();

            return response()->json(['message' => 'Data Pos berhasil dihapus'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // Mendapatkan data Pos (Pagination)
    public function getDataPos(Request $request)
    {
        try {
            $pos = DB::table('pos')->select('pos.*')->where('pos.branch_id',$request->branch_id)->paginate(10);
            return response()->json($pos);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
