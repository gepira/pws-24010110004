<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\City;
use App\Http\Resources\DistrictResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DistrictController extends Controller
{
    public function index()
    {
        $districts = District::with('city')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mendapatkan semua data district',
            'data' => DistrictResource::collection($districts)
        ], 200);
    }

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
            'data' => new DistrictResource($district)
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'city_id' => [
                'required',
                Rule::exists('cities', 'id')->whereNull('deleted_at'),
            ],
            'code' => 'required|unique:districts,code',
            'name' => 'required|string|max:255',
        ]);

        $district = District::create($validated);
        $district->load('city');

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan data district',
            'data' => new DistrictResource($district)
        ], 201);
    }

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
            'city_id' => [
                'required',
                Rule::exists('cities', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                'required',
                Rule::unique('districts', 'code')->ignore($district->id),
            ],
            'name' => 'required|string|max:255',
        ]);

        $district->update($validated);
        $district->load('city');

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengubah data district',
            'data' => new DistrictResource($district)
        ], 200);
    }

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

        return response()->noContent();
    }

    public function restore($id)
    {
        $district = District::onlyTrashed()->find($id);

        if (!$district) {
            return response()->json([
                'message' => 'Data not found.'
            ], 404);
        }

        $city = City::withTrashed()->find($district->city_id);

        if (!$city || $city->trashed()) {
            return response()->json([
                'message' => 'City is deleted.'
            ], 409);
        }

        $district->restore();
        $district->load('city');

        return response()->json([
            'status' => 'success',
            'message' => 'District restored successfully.',
            'data' => new DistrictResource($district)
        ], 200);
    }
}
