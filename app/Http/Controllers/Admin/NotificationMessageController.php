<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\NotificationType;
use App\Services\NotificationTriggerService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class NotificationMessageController extends Controller
{
    public function index(): View
    {
        $search = request('search');

        $messages = Notification::withCount('recipients')
            ->where('created_by', 'admin_broadcast')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('admin.notification-messages.index', compact('messages', 'search'));
    }

    public function create(): View
    {
        return view('admin.notification-messages.create');
    }

    public function store(NotificationTriggerService $notificationTriggerService): RedirectResponse
    {
        $validated = request()->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'send_to' => ['required', Rule::in(['users', 'coaches', 'both'])],
        ]);

        $sent = $notificationTriggerService->broadcastCommunityMessage(
            $validated['title'],
            $validated['message'],
            $validated['send_to']
        );

        return redirect()
            ->route('admin.notification-messages.index')
            ->with('success', 'Message sent successfully to '.$sent->count().' recipient(s).');
    }

    public function edit(Notification $notificationMessage): View
    {
        abort_unless($notificationMessage->created_by === 'admin_broadcast', 302);

        return view('admin.notification-messages.edit', compact('notificationMessage'));
    }

    public function update(Notification $notificationMessage): RedirectResponse
    {
        abort_unless($notificationMessage->created_by === 'admin_broadcast', 302);

        $validated = request()->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = request()->boolean('is_active');

        if (!$validated['is_active'] && $notificationMessage->recipients()->exists()) {
            return back()
                ->withInput()
                ->with('error', 'This message is already used by recipients. You cannot inactivate it.');
        }

        $notificationMessage->update($validated);

        return redirect()
            ->route('admin.notification-messages.index')
            ->with('success', 'Message updated successfully.');
    }

    public function destroy(Notification $notificationMessage): RedirectResponse
    {
        if ($notificationMessage->recipients()->exists()) {
            return redirect()
                ->route('admin.notification-messages.index')
                ->with('error', 'This message is already used by recipients. You cannot delete it.');
        }

        $notificationMessage->delete();

        return redirect()
            ->route('admin.notification-messages.index')
            ->with('success', 'Message deleted successfully.');
    }
}
