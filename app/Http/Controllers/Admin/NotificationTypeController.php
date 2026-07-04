<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationType;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class NotificationTypeController extends Controller
{
    private array $categories = [
        NotificationType::CATEGORY_ALERTS,
        NotificationType::CATEGORY_TRAINING,
        NotificationType::CATEGORY_MOTIVATION,
        NotificationType::CATEGORY_WORKOUT_REMINDER,
        NotificationType::CATEGORY_COMMUNITY,
    ];

    public function index(): View
    {
        $search = request('search');
        $category = request('category');

        $types = NotificationType::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($category, function ($query) use ($category) {
                $query->where('category', $category);
            })
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(10);

        $categories = $this->categories;

        return view('admin.notification-types.index', compact(
            'types',
            'search',
            'category',
            'categories'
        ));
    }

    public function create(): View
    {
        $categories = $this->categories;

        return view('admin.notification-types.create', compact('categories'));
    }

    public function store(): RedirectResponse
    {
        $validated = request()->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('notification_types', 'name')->where('category', request('category')),
            ],
            'category' => ['required', Rule::in($this->categories)],
            'is_active' => ['boolean'],
        ]);

        $validated['key'] = str($validated['name'])->slug('_')->toString();
        $validated['is_active'] = request()->boolean('is_active');

        NotificationType::create($validated);

        return redirect()
            ->route('admin.notification-types.index')
            ->with('success', 'Notification type created successfully.');
    }

    public function edit(NotificationType $notificationType): View
    {
        $categories = $this->categories;

        return view('admin.notification-types.edit', compact(
            'notificationType',
            'categories'
        ));
    }

    public function update(NotificationType $notificationType): RedirectResponse
    {
        $validated = request()->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('notification_types', 'name')
                    ->where('category', request('category'))
                    ->ignore($notificationType->id),
            ],
            'category' => ['required', Rule::in($this->categories)],
            'is_active' => ['boolean'],
        ]);

        $validated['key'] = str($validated['name'])->slug('_')->toString();
        $validated['is_active'] = request()->boolean('is_active');

        if (!$validated['is_active'] && $notificationType->notifications()->exists()) {
            return back()
                ->withInput()
                ->with('error', 'This notification type is already used by notifications. You cannot inactivate it.');
        }

        $notificationType->update($validated);

        return redirect()
            ->route('admin.notification-types.index')
            ->with('success', 'Notification type updated successfully.');
    }

    public function destroy(NotificationType $notificationType): RedirectResponse
    {
        if ($notificationType->notifications()->exists()) {
            return redirect()
                ->route('admin.notification-types.index')
                ->with('error', 'This notification type is already used by notifications. You cannot delete it.');
        }

        $notificationType->delete();

        return redirect()
            ->route('admin.notification-types.index')
            ->with('success', 'Notification type deleted successfully.');
    }
}
