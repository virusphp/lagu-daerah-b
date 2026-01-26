<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LaguDaerah;
use Illuminate\Http\Request;

class LaguDaerahController extends Controller
{
    public function index()
    {
        $lagu_daerahs = LaguDaerah::paginate(10);
        return response()->json([
            'status' => 'success',
            'data' => $lagu_daerahs,
        ], 200);
    }

    //create with validation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required',
            'lagu' => 'required',
            'daerah' => 'required',
        ]);

        $lagu_daerah = LaguDaerah::create($validated);
        return response()->json([
            'status' => 'success',
            'data' => $lagu_daerah,
        ], 201);
    }

    public function show($id)
    {
        $lagu_daerah = LaguDaerah::findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data' => $lagu_daerah,
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'judul' => 'required',
            'lagu' => 'required',
            'daerah' => 'required',
        ]);

        $lagu_daerah = LaguDaerah::findOrFail($id);
        $lagu_daerah->update($validated);
        return response()->json([
            'status' => 'success',
            'data' => $lagu_daerah,
        ], 200);
    }

    public function destroy($id)
    {
        $lagu_daerah = LaguDaerah::findOrFail($id);
        $lagu_daerah->delete();
        return response()->json([
            'status' => 'success',
            'data' => $lagu_daerah,
        ], 204);
    }
}
