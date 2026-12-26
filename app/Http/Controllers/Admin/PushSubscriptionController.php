<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PushSubscription;
use App\Services\WebPushService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PushSubscriptionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'endpoint' => ['required', 'url:https,http', 'max:2048'],
            'keys.p256dh' => ['required', 'string', 'max:255'],
            'keys.auth' => ['required', 'string', 'max:255'],
            'contentEncoding' => ['nullable', 'string', 'in:aes128gcm,aesgcm'],
        ]);

        $hash = PushSubscription::hashEndpoint($validated['endpoint']);

        PushSubscription::updateOrCreate(
            ['endpoint_hash' => $hash],
            [
                'user_id' => $request->user()->id,
                'endpoint' => $validated['endpoint'],
                'public_key' => $validated['keys']['p256dh'],
                'auth_token' => $validated['keys']['auth'],
                'content_encoding' => $validated['contentEncoding'] ?? 'aes128gcm',
                'user_agent' => substr((string) $request->userAgent(), 0, 255),
            ]
        );

        return response()->json([
            'ok' => true,
            'subscribed' => true,
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'endpoint' => ['required', 'string', 'max:2048'],
        ]);

        PushSubscription::where('user_id', $request->user()->id)
            ->where('endpoint_hash', PushSubscription::hashEndpoint($validated['endpoint']))
            ->delete();

        return response()->json([
            'ok' => true,
            'subscribed' => false,
        ]);
    }

    public function test(Request $request, WebPushService $webPush): JsonResponse
    {
        if (! $webPush->isConfigured()) {
            return response()->json([
                'ok' => false,
                'message' => 'Push keys are not configured on the server.',
            ], 503);
        }

        if (! $request->user()->pushSubscriptions()->exists()) {
            return response()->json([
                'ok' => false,
                'message' => 'Enable push notifications on this browser first.',
            ], 422);
        }

        $stats = $webPush->sendToUser($request->user(), [
            'title' => 'Studio',
            'body' => 'Push notifications are active. You will be alerted when narrators submit books for review.',
            'url' => route('admin.reviews.index'),
            'tag' => 'studio-test',
            'icon' => '/icon-192.png',
        ]);

        if ($stats['sent'] < 1) {
            return response()->json([
                'ok' => false,
                'message' => 'Could not deliver the test push notification. Try re-enabling push alerts.',
                'stats' => $stats,
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Test push notification sent.',
            'stats' => $stats,
        ]);
    }
}
