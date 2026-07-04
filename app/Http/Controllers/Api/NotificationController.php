<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NotificationLog;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $notifications = UserNotification::query()
            ->where('user_id', $request->user()->id)
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->input('category')))
            ->when($request->boolean('unread'), fn ($query) => $query->where('is_read', false))
            ->latest()
            ->paginate(min($request->integer('per_page', 15), 100));

        return response()->json([
    'status' => true,
    'notifications' => $notifications->items(),
    'pagination' => [
        'current_page' => $notifications->currentPage(),
        'last_page' => $notifications->lastPage(),
        'per_page' => $notifications->perPage(),
        'total' => $notifications->total(),
    ]
]);
    }

    public function markAsRead(Request $request, int $id): JsonResponse
    {
        $notification = UserNotification::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (! $notification) {
            return response()->json([
                'status' => false,
                'message' => 'Notification not found',
            ], 302);
        }

        $notification->markAsRead();

        NotificationLog::create([
            'user_notification_id' => $notification->id,
            'status' => 'read',
            'logged_at' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Notification marked as read',
            'data' => $this->formatNotification($notification->fresh()),
        ]);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $updated = UserNotification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return response()->json([
            'status' => true,
            'message' => 'All notifications marked as read',
            'updated_count' => $updated,
        ]);
    }

    public function unreadCount(Request $request): JsonResponse
    {
        $count = UserNotification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'status' => true,
            'count' => $count,
        ]);
    }

    private function formatNotification(UserNotification $notification): array
    {
        return [
            'id' => $notification->id,
            'title' => $notification->title,
            'message' => $notification->message,
            'category' => $notification->category ?? $notification->type,
            'is_read' => $notification->is_read,
            'created_at' => $notification->created_at?->toISOString(),
            'extra_data' => $notification->data ?? [],
        ];
    }
}
