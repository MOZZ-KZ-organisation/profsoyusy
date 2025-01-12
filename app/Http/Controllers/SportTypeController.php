<?php

namespace App\Http\Controllers;

use App\Http\Requests\SportTypeRequest;
use App\Http\Requests\SportTypeUpdateRequest;
use App\Http\Resources\SportTypeResource;
use App\Models\SportType;
use Illuminate\Http\Request;

class SportTypeController extends Controller
{
    public function index()
    {
        $sportTypes = SportType::all();
        return response()->json(SportTypeResource::collection($sportTypes));
    }

    public function store(SportTypeRequest $request)
    {
        $sportType = SportType::create($request->validated());
        return response()->json(new SportTypeResource($sportType), 201);
    }

    public function destroy(SportType $sportType)
    {
        $sportType->delete();
        return response()->json(['message' => 'DELETED'], 204);
    }

}
