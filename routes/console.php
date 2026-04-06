<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Jobs\SendPushNotificationJob;
use App\Models\PushNotification;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::call(function () {
    $notifications = PushNotification::where('is_sent', false)
        ->where('scheduled_at', '<=', now())
        ->get();
    foreach ($notifications as $notification) {
        dispatch(new SendPushNotificationJob($notification));
    }
})->everyMinute();
