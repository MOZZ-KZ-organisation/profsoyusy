<?php

namespace App\Http\Controllers;

use App\Http\Resources\PushNotificationResource;
use App\Models\PushNotification;
use Illuminate\Http\Request;

class PushNotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = PushNotification::where('is_sent', true)->latest()->get();
        return PushNotificationResource::collection($notifications);
    }
}
