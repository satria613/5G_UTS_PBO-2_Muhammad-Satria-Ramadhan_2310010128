<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    // GET - semua
    public function index()
    {
        return response()->json(Agenda::all(), 200);
    }

    // POST - tambah data
    public function store(Request $request)
{
    // Validasi optional
    $request->validate([
        'title' => 'required|string',
        'keterangan' => 'nullable|string',
        'is_done' => 'nullable|string'
    ]);

    $agenda = Agenda::create([
        'title' => $request->title,  // ✅ Diperbaiki dari $request->judul
        'keterangan' => $request->keterangan,
        'is_done' => filter_var($request->is_done, FILTER_VALIDATE_BOOLEAN) ? '1' : '0'  // ✅ Konversi ke string
    ]);

    return response()->json($agenda, 201);
}

    // GET by ID
    public function show($id)
    {
        $agenda = Agenda::find($id);

        if (!$agenda) {
            return response()->json(['message' => 'Agenda not found'], 404);
        }

        return response()->json($agenda, 200);
    }

    // PUT - update
    public function update(Request $request, $id)
{
    $agenda = Agenda::find($id);

    if (!$agenda) {
        return response()->json(['message' => 'Agenda not found'], 404);
    }

    $agenda->update([
        'title' => $request->title ?? $agenda->title,  // ✅ Diperbaiki dari 'judul'
        'keterangan' => $request->keterangan ?? $agenda->keterangan,
        'is_done' => $request->has('is_done')
            ? (filter_var($request->is_done, FILTER_VALIDATE_BOOLEAN) ? '1' : '0')  // ✅ Konversi ke string
            : $agenda->is_done
    ]);

    return response()->json($agenda, 200);
}

    // DELETE
    public function destroy($id)
    {
        $agenda = Agenda::find($id);

        if (!$agenda) {
            return response()->json(['message' => 'Agenda not found'], 404);
        }

        $agenda->delete();

        return response()->json(['message' => 'Agenda deleted'], 200);
    }
}
