<?php
namespace App\Http\Controllers\Pos\Pos;

use App\Models\Pos;
use App\Http\Controllers\AdminBaseController;
use Illuminate\Http\Request;

class PosController extends AdminBaseController
{
    public function __construct()
    {
        $this->title = "Manage Pos";
        $this->path = "pos/index";

        // Ambil data dari tabel pos
        $this->data = [
            'pos_list' => Pos::all()->map(function ($pos) {
                return [
                    'id' => $pos->id,
                    'name' => $pos->name,
                    'longitude' => $pos->longitude,
                    'latitude' => $pos->latitude,
                    'place_name' => $pos->place_name,
                ];
            }),
        ];
    }

    /**
     * Menampilkan halaman daftar pos.
     */

    /**
     * Menyimpan data pos baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'longitude' => 'required|string',
            'latitude' => 'required|string',
            'place_name' => 'required|string|max:255',
        ]);

        Pos::create($request->all());

        return $this->messageSuccess("Pos berhasil ditambahkan");
    }

    /**
     * Mengupdate data pos.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'longitude' => 'required|string',
            'latitude' => 'required|string',
            'place_name' => 'required|string|max:255',
        ]);

        $pos = Pos::findOrFail($id);
        $pos->update($request->all());

        return $this->messageSuccess("Pos berhasil diperbarui");
    }

    /**
     * Menghapus data pos.
     */
    public function destroy($id)
    {
        Pos::findOrFail($id)->delete();

        return $this->messageSuccess("Pos berhasil dihapus");
    }
}
