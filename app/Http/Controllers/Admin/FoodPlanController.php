<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoodPlan;
use App\Models\UserAssignedPlan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class FoodPlanController extends Controller
{
    public function index(): View
    {
        $search = request('search');

        $foodPlans = FoodPlan::query()
            ->when($search, fn ($query) => $query->where('name', 'like', "%$search%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.food-plans.index', compact('foodPlans'));
    }

    public function create(): View
    {
        return view('admin.food-plans.create', [
            'foodTypes' => FoodPlan::FOOD_TYPES,
        ]);
    }

    public function store(): RedirectResponse
    {
        $validated = $this->validatedData();
        $validated['food_items'] = $this->parseFoodItems($validated['food_items']);
        $validated['is_active'] = request()->boolean('is_active');

        FoodPlan::create($validated);

        return redirect()
            ->route('admin.food-plans.index')
            ->with('success', 'Food plan created successfully.');
    }

    public function edit(FoodPlan $foodPlan): View
    {
        return view('admin.food-plans.edit', [
            'foodPlan' => $foodPlan,
            'foodTypes' => FoodPlan::FOOD_TYPES,
        ]);
    }

    public function update(FoodPlan $foodPlan): RedirectResponse
    {
        $validated = $this->validatedData();
        $validated['food_items'] = $this->parseFoodItems($validated['food_items']);
        $validated['is_active'] = request()->boolean('is_active');

        if (!$validated['is_active'] && UserAssignedPlan::where('food_plan_id', $foodPlan->id)->exists()) {
            return back()
                ->withInput()
                ->with('error', 'This food plan is already assigned to users. You cannot inactivate it.');
        }

        $foodPlan->update($validated);

        return redirect()
            ->route('admin.food-plans.index')
            ->with('success', 'Food plan updated successfully.');
    }

    public function destroy(FoodPlan $foodPlan): RedirectResponse
    {
        if (UserAssignedPlan::where('food_plan_id', $foodPlan->id)->exists()) {
            return redirect()
                ->route('admin.food-plans.index')
                ->with('error', 'This food plan is already assigned to users. You cannot delete it.');
        }

        $foodPlan->delete();

        return redirect()
            ->route('admin.food-plans.index')
            ->with('success', 'Food plan deleted successfully.');
    }

    private function validatedData(): array
    {
        return request()->validate([
            'name' => ['required', 'string', 'max:255'],
            'food_type' => ['required', Rule::in(FoodPlan::FOOD_TYPES)],
            'meal_time' => ['nullable', 'string', 'max:255'],
            'food_items' => ['required', 'string'],
            'calories' => ['required', 'integer', 'min:0'],
            'protein' => ['required', 'numeric', 'min:0'],
            'carbs' => ['required', 'numeric', 'min:0'],
            'fat' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);
    }

    private function parseFoodItems(string $foodItems): array
    {
        return collect(preg_split('/[\r\n,]+/', $foodItems))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }
}
