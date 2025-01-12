<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArrivalScheduleRequest;
use App\Http\Resources\ArrivalScheduleResource;
use App\Models\ArrivalSchedule;
use Illuminate\Http\Request;

class ArrivalScheduleController extends Controller
{
    public function index()
    {
        $schedules = ArrivalSchedule::all();
        return ArrivalScheduleResource::collection($schedules);
    }

    public function show(ArrivalSchedule $arrivalSchedule)
    {
        return new ArrivalScheduleResource($arrivalSchedule);
    }

    public function store(ArrivalScheduleRequest $request)
    {
        $schedule = ArrivalSchedule::create($request->validated());
        return new ArrivalScheduleResource($schedule);
    }

    public function update(ArrivalScheduleRequest $request, ArrivalSchedule $arrivalSchedule)
    {
        $arrivalSchedule->update($request->validated());
        return new ArrivalScheduleResource($arrivalSchedule);
    }
}
