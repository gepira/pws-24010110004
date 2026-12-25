<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProvinceRequest;
use App\Http\Resources\ProvinceResource;
use App\Http\Resources\CityResource;
use App\Models\Province;

class ProvinceController extends Controller
{
    public function index()
    {
        return ProvinceResource::collection(
            Province::orderBy('id')->paginate(10)
        );
    }

    public function store(ProvinceRequest $request)
    {
        $province = Province::create($request->validated());

        return new ProvinceResource($province);
    }

    public function show($id)
    {
        $province = Province::find($id);

        if (!$province) {
            return response()->json([
                'message' => 'Data province tidak ditemukan'
            ], 404);
        }

        return new ProvinceResource($province);
    }

    public function update(ProvinceRequest $request, $id)
    {
        $province = Province::find($id);

        if (!$province) {
            return response()->json([
                'message' => 'Data province tidak ditemukan'
            ], 404);
        }

        $province->update($request->validated());

        return new ProvinceResource($province);
    }

    public function destroy($id)
    {
        $province = Province::find($id);

        if (!$province) {
            return response()->json([
                'message' => 'Data province tidak ditemukan'
            ], 404);
        }

        $province->delete();

        return response()->noContent();
    }

    public function cities($province)
    {
        $province = Province::find($province);

        if (!$province) {
            return response()->json([
                'message' => 'Data province tidak ditemukan'
            ], 404);
        }

        $cities = $province->cities()
            ->with('province')
            ->paginate(10);

        return CityResource::collection($cities);
    }
}
