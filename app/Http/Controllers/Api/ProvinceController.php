<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProvinceRequest;
use App\Http\Resources\ProvinceResource;
use App\Http\Resources\CityResource;
use App\Models\Province;

class ProvinceController extends Controller
{
    // GET semua Province
    public function index()
    {
        return ProvinceResource::collection(
            Province::orderBy('id')->paginate(10)
        );
    }

    // POST tambah Province
    public function store(ProvinceRequest $request)
    {
        $province = Province::create($request->validated());

        return new ProvinceResource($province);
    }

    // GET detail Province
    public function show(Province $province)
    {
        return new ProvinceResource($province);
    }

    // PUT update Province
    public function update(ProvinceRequest $request, Province $province)
    {
        $province->update($request->validated());

        return new ProvinceResource($province);
    }

    // DELETE Province
    public function destroy(Province $province)
    {
        $province->delete();

        return response()->noContent();
    }

    // GET City berdasarkan Province
    public function cities(Province $province)
    {
        $cities = $province->cities()
            ->with('province')
            ->paginate(10);

        return CityResource::collection($cities);
    }
}