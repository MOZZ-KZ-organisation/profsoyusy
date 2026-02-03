<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppealRequest;
use App\Http\Requests\StoreResponseRequest;
use App\Http\Resources\AppealResource;
use App\Models\Appeal;
use App\Models\Notification;
use App\Notifications\AppealResponseNotification;
use Illuminate\Http\Request;

class AppealController extends Controller
{
    public function index()
    {
        $appeals = Appeal::with('user')
            ->where('user_id', auth()->id())
            ->latest()->get();
        return AppealResource::collection($appeals);
    }

    public function show(Appeal $appeal)
    {
        return new AppealResource($appeal);
    }

    public function store(StoreAppealRequest $request)
    {
        $appeal = Appeal::create([
            'user_id' => $request->user()->id,
            'target' => $request->validated('target'),
            'message' => $request->validated('message'),
        ]);
        return new AppealResource($appeal);
    }

    public function targets()
    {
        return response()->json([
            'targets' => Appeal::targets()
        ]);
    }

    public function respond(StoreResponseRequest $request, Appeal $appeal)
    {
        $validated = $request->validated();
        $appeal->update(['response' => $validated['response']]);
        Notification::create([
            'user_id' => $appeal->user_id,
            'type' => 'appeal_response',
            'data' => ['message' => 'Ваше обращение рассмотрено председателем.',
                        'appeal_id' => $appeal->id],
        ]);
        return new AppealResource($appeal);
    }
}
