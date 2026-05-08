<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = DB::table('tasks')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data tugas berhasil diambil',
            'data' => $tasks
        ], 200);
    }

    public function store(StoreTaskRequest $request)
    {
        $validatedData = $request->validated();

        $id = DB::table('tasks')->insertGetId([
            'user_id' => $validatedData['user_id'],
            'title' => $validatedData['title'],
            'description' => $validatedData['description'],
            'is_completed' => $validatedData['is_completed'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil ditambahkan!',
            'data' => ['id' => $id, 'title' => $validatedData['title']]
        ], 201);
    }

    public function show($id)
    {
        $task = DB::table('tasks')->where('id', $id)->first();

        if (!$task) {
            return response()->json([
                'success' => false,
                'message' => 'Tugas tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $task
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $task = DB::table('tasks')->where('id', $id)->first();

        if (!$task) {
            return response()->json([
                'success' => false,
                'message' => 'Tugas tidak ditemukan'
            ], 404);
        }

        $updated = DB::table('tasks')->where('id', $id)->update([
            'title' => $request->input('title', $task->title),
            'description' => $request->input('description', $task->description),
            'is_completed' => $request->input('is_completed', $task->is_completed),
            'updated_at' => now(),
        ]);

        if ($updated) {
            return response()->json([
                'success' => true,
                'message' => 'Tugas berhasil diperbarui',
                'data' => ['id' => $id, 'title' => $request->input('title', $task->title)]
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui tugas'
            ], 500);
        }
    }

    public function destroy($id)
    {
        $deleted = DB::table('tasks')->where('id', $id)->delete();

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Tugas berhasil dihapus'
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Tugas tidak ditemukan atau gagal dihapus'
            ], 404);
        }
    }
}
