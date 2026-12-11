<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\District;
use Illuminate\Http\Request;
use App\Http\Requests\StoreDistrictRequest;
use App\Http\Requests\UpdateDistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;

class DistrictController extends Controller
{
    public function index()
    {
        return DistrictResource::collection(District::orderBy('code')->paginate(10));
    }

    public function byCity(City $city)
    {
        return DistrictResource::collection(
            $city->districts()->orderBy('code')->paginate(10)
        );
    }

    public function store(StoreDistrictRequest $request)
    {
        $district = District::create($request->validated());

        return (new DistrictResource($district))->response()->setStatusCode(201);
    }

    public function show(District $district)
    {
        $district->load('city');

        return new DistrictResource($district);
    }

    public function update(UpdateDistrictRequest $request, District $district)
    {
        $district->update($request->validated());

        return new DistrictResource($district->load('city'));
    }

    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }
}