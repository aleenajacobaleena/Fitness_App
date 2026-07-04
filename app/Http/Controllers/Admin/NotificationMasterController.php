<?php

namespace App\Http\Controllers\Admin;

use App\Models\Notification;
use App\Models\NotificationType;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;

class NotificationMasterController extends Controller
{
    public function index(): View
    {
        $search = request('search');
        $category = request('category');

        $query = Notification::with('notificationType')->where('created_by', 'admin');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($category) {
            $query->where('category', $category);
        }

        $notifications = $query->latest()->paginate(10);

        $categories = NotificationType::query()->select('category')->distinct()->pluck('category');

        return view('admin.notification-masters.index', compact(
            'notifications',
            'search',
            'category',
            'categories'
        ));
    }

    public function create(): View
    {
        $types = NotificationType::where('is_active', true)->orderBy('category')->orderBy('name')->get();

        return view('admin.notification-masters.create', compact('types'));
    }

    public function store(): RedirectResponse
    {
        $validated = request()->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type_id' => 'required|exists:notification_types,id',
            'description' => 'nullable|string',
            'meta' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $type = NotificationType::findOrFail($validated['type_id']);
        $validated['type'] = $type->name;
        $validated['sub_type'] = $type->category;
        $validated['category'] = $type->category;
        $validated['extra_data'] = $validated['meta'] ?? null;
        $validated['created_by'] = 'admin';
        $validated['is_active'] = request()->boolean('is_active');

        Notification::create($validated);

        return redirect()
            ->route('admin.notification-masters.index')
            ->with('success', 'Notification template created successfully.');
    }

    public function edit(Notification $notificationMaster): View
    {
        $types = NotificationType::where('is_active', true)->orderBy('category')->orderBy('name')->get();

        return view('admin.notification-masters.edit', compact(
            'notificationMaster',
            'types'
        ));
    }

    public function update(Notification $notificationMaster): RedirectResponse
    {
        $validated = request()->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type_id' => 'required|exists:notification_types,id',
            'description' => 'nullable|string',
            'meta' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $type = NotificationType::findOrFail($validated['type_id']);
        $validated['type'] = $type->name;
        $validated['sub_type'] = $type->category;
        $validated['category'] = $type->category;
        $validated['extra_data'] = $validated['meta'] ?? null;
        $validated['created_by'] = 'admin';
        $validated['is_active'] = request()->boolean('is_active');

        if (!$validated['is_active'] && $notificationMaster->recipients()->exists()) {
            return back()
                ->withInput()
                ->with('error', 'This notification template is already used by recipients. You cannot inactivate it.');
        }

        $notificationMaster->update($validated);

        return redirect()
            ->route('admin.notification-masters.index')
            ->with('success', 'Notification template updated successfully.');
    }

    public function destroy(Notification $notificationMaster): RedirectResponse
    {
        if ($notificationMaster->recipients()->exists()) {
            return redirect()
                ->route('admin.notification-masters.index')
                ->with('error', 'This notification template is already used by recipients. You cannot delete it.');
        }

        $notificationMaster->delete();

        return redirect()
            ->route('admin.notification-masters.index')
            ->with('success', 'Notification template deleted successfully.');
    }
}
