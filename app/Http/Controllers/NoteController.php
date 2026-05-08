<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NoteController extends Controller
{

    // 2. Controller untuk menampilkan semua data mockup yang ada
    public function index()
    {
        $notes = DB::table('notes')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data catatan berhasil diambil',
            'data' => $notes
        ], 200);
    }

    // 4. Controller untuk menproses data dari input user
    public function store(StoreNoteRequest $request)
    {
        $validatedData = $request->validated();

        $id = DB::table('notes')->insertGetId([
            'title'      => $validatedData['title'],
            'isi'        => $validatedData['isi'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Catatan berhasil ditambahkan!',
            'data'    => ['id' => $id, 'title' => $validatedData['title']]
        ], 201); // 201 artinya 'Created'
    }

    // 5. Controller untuk menampilkan page sesuai id yang kita ketik
    public function show($id)
    {
        $note = DB::table('notes')->where('id', $id)->first();

        if (!$note) {
            return response()->json([
                'success' => false,
                'message' => 'Catatan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $note
        ], 200);
    }


    // 7. Controller untuk menangkap proses update datanya
    public function update(Request $request, $id)
    {
        $updated = DB::table('notes')
            ->where('id', $id)
            ->update([
                'title'      => $request->title,
                'isi'        => $request->isi,
                'updated_at' => now(),
            ]);

        if (!$updated) {
            return response()->json(['message' => 'Gagal update atau data tidak ditemukan'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Catatan berhasil diperbarui!'
        ], 200);
    }

    // 8. Controller untuk menghapus data yang ada
    public function destroy($id)
    {
        $deleted = DB::table('notes')->where('id', $id)->delete();

        if (!$deleted) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Catatan berhasil dihapus!'
        ], 200);
    }
}
