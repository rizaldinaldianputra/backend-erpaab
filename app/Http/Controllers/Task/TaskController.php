<?php
namespace App\Http\Controllers\Task;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    // Ambil semua task sesuai user login
    public function index() {
        $userId = auth()->id();

        $tasks = Task::with(['penempatan', 'area', 'patroli', 'creator', 'statusHistories'])
            ->where(function($query) use ($userId) {
                $query->where('created_by', $userId)
                      ->orWhereHas('patroli', function($q) use ($userId) {
                          $q->where('users.id', $userId);
                      });
            })
            ->get();

        return response()->json($tasks);
    }

    // Buat task baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string',
            'batas_pengerjaan' => 'required|date',
            'penempatan_id' => 'required|exists:penempatans,id',
            'area_id' => 'required|exists:area,id',
            'detail_lokasi' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'prioritas' => 'required|in:high,medium,low',
            'patroli' => 'nullable|array',
            'patroli.*' => 'exists:users,id',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('tasks', 'public');
        } else {
            $data['foto'] = null;
        }

        $data['created_by'] = auth()->id();
        $data['status'] = 'draft';

        $task = Task::create($data);

        if (!empty($data['patroli'])) {
            $task->patroli()->sync($data['patroli']);
        }

        // Simpan status awal 'draft' ke history
        $task->statusHistories()->create([
            'status' => 'draft',
            'changed_at' => now(),
            'changed_by' => auth()->id(),
        ]);

        return response()->json([
            'message' => 'Task created successfully',
            'data' => $task->load(['penempatan', 'area', 'patroli', 'creator', 'statusHistories'])
        ], 201);
    }

    // Tampilkan task spesifik sesuai akses user
    public function show(Task $task) {
        $userId = auth()->id();

        if ($task->created_by != $userId && !$task->patroli->contains('id', $userId)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($task->load(['penempatan', 'area', 'patroli', 'creator', 'statusHistories']));
    }

    // Update task
    public function update(Request $request, Task $task) {
        $data = $request->validate([
            'judul' => 'sometimes|string',
            'batas_pengerjaan' => 'sometimes|date',
            'penempatan_id' => 'sometimes|exists:penempatans,id',
            'area_id' => 'sometimes|exists:area,id',
            'detail_lokasi' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'prioritas' => 'in:high,medium,low',
            'status' => 'in:draft,on_process,complete',
            'patroli' => 'array',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($task->foto) Storage::disk('public')->delete($task->foto);
            $data['foto'] = $request->file('foto')->store('tasks', 'public');
        }

        $task->update($data);

        if (isset($data['patroli'])) {
            $task->patroli()->sync($data['patroli']);
        }

        return response()->json($task->load(['penempatan', 'area', 'patroli', 'statusHistories']));
    }

    // Hapus task
    public function destroy(Task $task) {
        if ($task->foto) Storage::disk('public')->delete($task->foto);
        $task->delete();
        return response()->json(['message' => 'Task deleted']);
    }

    // Ganti status workflow dan simpan history
    public function changeStatus(Task $task, Request $request) {
        $request->validate(['status' => 'required|in:draft,on_process,complete']);

        $task->update(['status' => $request->status]);

        // simpan history
        $task->statusHistories()->create([
            'status' => $request->status,
            'changed_at' => now(),
            'changed_by' => auth()->id()
        ]);

        return response()->json($task->load('statusHistories'));
    }
}
