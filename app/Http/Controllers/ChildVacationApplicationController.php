<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChildVacationApplicationRequest;
use App\Http\Resources\ChildVacationApplicationResource;
use App\Models\ChildVacationApplication;
use Illuminate\Http\Request;

class ChildVacationApplicationController extends Controller
{
    public function store(ChildVacationApplicationRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $application = ChildVacationApplication::create($data);
        return new ChildVacationApplicationResource($application);
    }

    public function index()
    {
        $applications = ChildVacationApplication::with('user', 'subdivision')->get();
        return ChildVacationApplicationResource::collection($applications);
    }

    public function showApplication(ChildVacationApplication $application)
    {
        return new ChildVacationApplicationResource($application);
    }
}
