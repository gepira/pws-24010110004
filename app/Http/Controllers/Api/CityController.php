<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;

class CityController extends Controller
{
    // Menampilkan semua data city
    public function index()
    {
        $cities = City::all();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mendapatkan semua data city',
            'data' => $cities
        ], 200);
    }

    // Menambahkan data city
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'name' => 'required'
        ]);

        $city = City::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan data city',
            'data' => $city
        ], 201);
    }

    // Menampilkan detail city
    public function show(string $id)
    {
        $city = City::find($id);

        if (!$city) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data city tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mendapatkan detail city',
            'data' => $city
        ], 200);
    }

    // Mengubah data city
    public function update(Request $request, string $id)
    {
        $city = City::find($id);

        if (!$city) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data city tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'code' => 'required',
            'name' => 'required'
        ]);

        $city->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengubah data city',
            'data' => $city
        ], 200);
    }

    // Menghapus data city
    public function destroy(string $id)
    {
        $city = City::find($id);

        if (!$city) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data city tidak ditemukan'
            ], 404);
        }

        $city->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menghapus data city'
        ], 200);
    }
}
