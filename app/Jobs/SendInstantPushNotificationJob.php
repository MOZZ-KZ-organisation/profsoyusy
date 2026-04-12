<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Google\Client;
use Illuminate\Support\Facades\Http;

class SendInstantPushNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $title;
    protected string $body;
    protected ?array $userIds;

    public function __construct(string $title, string $body, ?array $userIds = null)
    {
        $this->title = $title;
        $this->body = $body;
        $this->userIds = $userIds;
    }

    public function handle(): void
    {
        Log::info('Instant push job started', [
            'user_ids' => $this->userIds
        ]);

        $query = User::query()->whereNotNull('device_token');

        if (!empty($this->userIds)) {
            $query->whereIn('id', $this->userIds);
        }

        $tokens = $query->pluck('device_token')->toArray();

        Log::info('Tokens fetched', [
            'count' => count($tokens)
        ]);

        if (empty($tokens)) {
            Log::warning('No tokens found');
            return;
        }

        try {
            $client = new Client();
            $client->setAuthConfig(storage_path('app/firebase-service-account.json'));
            $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

            $accessToken = $client->fetchAccessTokenWithAssertion()['access_token'];

        } catch (\Exception $e) {
            Log::error('FCM auth error', [
                'error' => $e->getMessage()
            ]);
            return;
        }

        $projectId = config('services.fcm.project_id');

        foreach ($tokens as $token) {

            $response = Http::withToken($accessToken)->post(
                "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send",
                [
                    'message' => [
                        'token' => $token,
                        'notification' => [
                            'title' => $this->title,
                            'body'  => $this->body,
                        ],
                        'data' => [
                            'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                        ],
                    ],
                ]
            );

            if ($response->failed()) {
                Log::error('FCM send failed', [
                    'token' => $token,
                    'response' => $response->body(),
                ]);
            } else {
                Log::info('FCM send success', [
                    'token' => $token
                ]);
            }
        }
    }
}