<?php

namespace App\Http\Controllers;

use App\Http\Requests\BayanulTourApplicationRequest;
use App\Http\Requests\TouristSpotApplicationRequest;
use App\Http\Requests\TouristSpotRequest;
use App\Http\Resources\BayanulTourApplicationResource;
use App\Http\Resources\TouristSpotApplicationResource;
use App\Http\Resources\TouristSpotNameResource;
use App\Http\Resources\TouristSpotResource;
use App\Models\BayananulTourApplication;
use App\Models\TouristSpot;
use App\Models\TouristSpotApplication;
use Illuminate\Http\Request;
use App\Models\ArrivalSchedule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TouristSpotController extends Controller
{
    public function index()
    {
        $tourist_spots = TouristSpot::all();
        return TouristSpotResource::collection($tourist_spots);
    }

    public function getBayanulBases()
    {
        $bases = TouristSpot::where('category', 'tour_bases_bayanaul')
            ->select('id', 'name')->get();
        return TouristSpotNameResource::collection($bases);
    }

    public function applyBayananul(BayanulTourApplicationRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $application = BayananulTourApplication::create($data);
        return new BayanulTourApplicationResource($application);
    }

    public function show($id)
    {
        $tourist_spot = TouristSpot::find($id);
        if (is_null($tourist_spot)) {
            return response()->json(['message' => 'NOT_FOUND'], 404);
        }
        return new TouristSpotResource($tourist_spot);
    }

    public function store(TouristSpotRequest $request)
    {
        $tourist_spot = TouristSpot::create($request->validated());
        if ($request->hasFile('media')) {
            foreach ($request->media as $file) {
                $filePath = $file->store('tourist_spot_media', 'public');  
                $tourist_spot->media()->create(['file_path' => $filePath]);
            }
        }
        return new TouristSpotResource($tourist_spot);
    }

    public function update(TouristSpotRequest $request, $id)
    {
        $tourist_spot = TouristSpot::find($id);
        if (is_null($tourist_spot)) {
            return response()->json(['message' => 'NOT_FOUND'], 404);
        }
        if ($request->hasFile('media')) {
            $tourist_spot->media->each(function ($media) {
                Storage::disk('public')->delete($media->file_path);
                $media->delete();
            });
            foreach ($request->media as $file) {
                $filePath = $file->store('sports_media', 'public'); 
                $tourist_spot->media()->create(['file_path' => $filePath]);
            }
            $tourist_spot->load('media');
        }
        $tourist_spot->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);
        return new TouristSpotResource($tourist_spot);
    }

    public function destroy($id)
    {
        $touristSpot = TouristSpot::find($id);
        if (is_null($touristSpot)) {
            return response()->json(['message' => 'NOT_FOUND'], 404);
        }
        $touristSpot->media->each(function ($media) {
            Storage::disk('public')->delete($media->file_path);
            $media->delete();
        });
        $touristSpot->delete();
        return response()->json(null, 204);
    }

    public function apply(TouristSpotApplicationRequest $request)
    {
        $data = $request->validated();
        $scheduleId = $data['schedule_id'];
        $schedule = ArrivalSchedule::find($scheduleId);
        if (!$schedule) {
            return response()->json(['message' => 'График не найден.'], 404);
        }
        $applicationsCount = TouristSpotApplication::where('schedule_id', $scheduleId)->count();
        if ($applicationsCount >= $schedule->number_of_rooms) {
            return response()->json(['message' => 'Нет доступных номеров.'], 400);
        }    
        $data['user_id'] = auth()->id();
        $application = TouristSpotApplication::create($data);
        if ($request->has('participants')) {
            $application->participants()->createMany($request->participants);
        }
        return new TouristSpotApplicationResource($application->load('participants'));
    }

    public function applications(Request $request)
    {
        $applications = TouristSpotApplication::with([
            'touristSpot',
            'participants',
            'subdivision',
            'schedule'
        ])->where('user_id', $request->user()->id)->latest()->get();
        return TouristSpotApplicationResource::collection($applications);
    }

    public function showApplication(Request $request, TouristSpotApplication $application)
    {
        if ($application->user_id !== $request->user()->id) {
            return response()->json(['message' => 'FORBIDDEN'], 403);
        }
        $application->load([
            'touristSpot','participants',
            'subdivision', 'schedule']);
        return new TouristSpotApplicationResource($application);
    }

    public function destroyApplication(Request $request, TouristSpotApplication $application)
    {
        if ($application->user_id !== $request->user()->id) {
            return response()->json(['message' => 'FORBIDDEN'], 403);
        }
        $application->delete();
        return response()->json(['message' => 'DELETED'], 200);
    }
}
