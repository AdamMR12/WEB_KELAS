<?php

namespace App\Http\Controllers;

use App\Support\PiketContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = PiketContext::current($request);
        if (! $user) {
            return response()->json(['unreadCount' => 0, 'notifications' => []]);
        }

        $notifications = $user->notifications()
            ->latest()
            ->limit(6)
            ->get()
            ->map(fn ($notification): array => [
                'id' => $notification->id,
                'message' => $notification->data['message'] ?? 'Ada pemberitahuan baru.',
                'details' => trim(implode(' · ', array_filter([
                    $notification->data['requester_day'] ?? null,
                    $notification->data['requester_task'] ?? null,
                ]))),
                'createdAt' => $notification->created_at->diffForHumans(),
                'isRead' => $notification->read_at !== null,
            ]);

        return response()->json([
            'unreadCount' => $user->unreadNotifications()->count(),
            'notifications' => $notifications,
        ]);
    }

    public function markRead(Request $request, string $notification): RedirectResponse
    {
        $user = PiketContext::current($request);
        abort_unless($user, 404);

        $user->notifications()->findOrFail($notification)->markAsRead();

        return redirect()->route(
            $user->role === 'admin' ? 'admin.dashboard' : 'petugas.swaps.index'
        );
    }
}
