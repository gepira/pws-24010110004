<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Province;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Http\Resources\DistrictResource;

class CityController extends Controller
{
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

    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());
        $city->load('province');

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan data city',
            'data' => new CityResource($city)
        ], 201);
    }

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
        $city->load('province');

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengubah data city',
            'data' => new CityResource($city)
        ], 200);
    }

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

        return response()->noContent();
    }

    public function districts($city)
    {
        $city = City::find($city);

        if (!$city) {
            return response()->json([
                'message' => 'Data city tidak ditemukan'
            ], 404);
        }

        $districts = $city->districts()->with('city')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mendapatkan data district berdasarkan city',
            'data' => DistrictResource::collection($districts)
        ], 200);
    }

    public function restore(string $id)
    {
        $city = City::onlyTrashed()->find($id);

        if (!$city) {
            return response()->json([
                'message' => 'Data not found.'
            ], 404);
        }

        $province = Province::withTrashed()->find($city->province_id);

        if (!$province || $province->trashed()) {
            return response()->json([
                'message' => 'Province is deleted.'
            ], 409);
        }

        $city->restore();
        $city->load('province');

        return response()->json([
            'status' => 'success',
            'message' => 'City restored successfully.',
            'data' => new CityResource($city)
        ], 200);
    }
}
