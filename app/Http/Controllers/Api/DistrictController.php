<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DistrictController extends Controller
{
    // GET semua data
    public function index()
    {
        $districts = District::with('city')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mendapatkan semua data district',
            'data' => $districts
        ], 200);
    }

    // GET berdasarkan ID
    public function show($id)
    {
        $district = District::with('city')->find($id);

        if (!$district) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data district tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mendapatkan detail district',
            'data' => $district
        ], 200);
    }

    // POST tambah data
    public function store(Request $request)
    {
        $validated = $request->validate([
            'city_id' => 'required|exists:cities,id',
            'code' => 'required|unique:districts,code',
            'name' => 'required|string|max:255',
        ]);

        $district = District::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan data district',
            'data' => $district
        ], 201);
    }

    // PUT update data
    public function update(Request $request, $id)
    {
        $district = District::find($id);

        if (!$district) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data district tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'city_id' => 'required|exists:cities,id',
            'code' => [
                'required',
                Rule::unique('districts', 'code')->ignore($district->id),
            ],
            'name' => 'required|string|max:255',
        ]);

        $district->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengubah data district',
            'data' => $district
        ], 200);
    }

    // DELETE hapus data
    public function destroy($id)
    {
        $district = District::find($id);

        if (!$district) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data district tidak ditemukan'
            ], 404);
        }

        $district->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menghapus data district'
        ], 200);
    }
}
