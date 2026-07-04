<?php

namespace App\Http\Controllers\Admin;

use App\Models\SubscriptionPlan;
use App\Models\Payment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;

class SubscriptionPlanController extends Controller
{
    public function index(): View
    {
        $search = request('search');

        $plans = SubscriptionPlan::query()
            ->when($search, fn ($query) => $query->where('name', 'like', "%$search%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.subscription-plans.index', compact('plans'));
    }

    public function create(): View
    {
        return view('admin.subscription-plans.create');
    }

    public function store(): RedirectResponse
    {
        $validated = request()->validate([
            'name' => 'required|string|max:255|unique:subscription_plans',
            'price' => 'required|numeric|min:0',
            'duration_in_days' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = request()->boolean('is_active');

        SubscriptionPlan::create($validated);

        return redirect()->route('admin.subscription-plans.index')->with('success', 'Plan created successfully.');
    }

    public function edit(SubscriptionPlan $subscriptionPlan): View
    {
        return view('admin.subscription-plans.edit', compact('subscriptionPlan'));
    }

    public function update(SubscriptionPlan $subscriptionPlan): RedirectResponse
    {
        $validated = request()->validate([
            'name' => 'required|string|max:255|unique:subscription_plans,name,' . $subscriptionPlan->id,
            'price' => 'required|numeric|min:0',
            'duration_in_days' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = request()->boolean('is_active');

        if (!$validated['is_active'] && $this->isPlanUsed($subscriptionPlan)) {
            return back()
                ->withInput()
                ->with('error', 'This subscription plan is already used by users or payments. You cannot inactivate it.');
        }

        $subscriptionPlan->update($validated);

        return redirect()->route('admin.subscription-plans.index')->with('success', 'Plan updated successfully.');
    }

    public function destroy(SubscriptionPlan $subscriptionPlan): RedirectResponse
    {
        if ($this->isPlanUsed($subscriptionPlan)) {
            return redirect()->route('admin.subscription-plans.index')
                ->with('error', 'This subscription plan is already used by users or payments. You cannot delete it.');
        }

        $subscriptionPlan->delete();
        return redirect()->route('admin.subscription-plans.index')->with('success', 'Plan deleted successfully.');
    }

    private function isPlanUsed(SubscriptionPlan $subscriptionPlan): bool
    {
        return $subscriptionPlan->users()->exists()
            || Payment::where('plan_id', $subscriptionPlan->id)->exists();
    }
}
