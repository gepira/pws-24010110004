<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;

class CityController extends Controller
{
    // Menampilkan semua data city
    public function index()
    {
        $cities = City::with('province')->paginate(10);

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mendapatkan semua data city',
            'data' => CityResource::collection($cities),
            'pagination' => [
                'current_page' => $cities->currentPage(),
                'last_page' => $cities->lastPage(),
                'per_page' => $cities->perPage(),
                'total' => $cities->total()
            ]
        ], 200);
    }

    // Menambahkan data city
    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan data city',
            'data' => new CityResource($city)
        ], 201);
    }

    // Menampilkan detail city
    public function show(string $id)
    {
        $city = City::with('province')->find($id);

        if (!$city) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data city tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mendapatkan detail city',
            'data' => new CityResource($city)
        ], 200);
    }

    // Mengubah data city
    public function update(CityRequest $request, string $id)
    {
        $city = City::find($id);

        if (!$city) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data city tidak ditemukan'
            ], 404);
        }

        $city->update($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengubah data city',
            'data' => new CityResource($city)
        ], 200);
    }

    // Menghapus data city (Soft Delete)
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
            'message' => 'Berhasil menghapus data city',
            'data' => [
                'id' => $city->id,
                'deleted_at' => $city->deleted_at
            ]
        ], 200);
    }
}
