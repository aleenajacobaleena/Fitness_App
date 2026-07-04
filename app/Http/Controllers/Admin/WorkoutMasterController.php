<?php

namespace App\Http\Controllers\Admin;

use App\Models\WorkoutMaster;
use App\Models\Category;
use App\Models\UserAssignedPlan;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;

class WorkoutMasterController extends Controller
{
    public function index(): View
    {
        $search = request('search');
        $category = request('category');

        $query = WorkoutMaster::with('category');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($category) {
            $query->where('category_id', $category);
        }

        $workouts = $query->latest()->paginate(10);

        $categories = Category::where('active', 1)->pluck('name', 'id');

        return view('admin.workout-masters.index', compact(
            'workouts', 'categories', 'search', 'category'
        ));
    }

    public function create(): View
    {
        $categories = Category::where('active', 1)->pluck('name', 'id');

        return view('admin.workout-masters.create', compact('categories'));
    }

    public function store(): RedirectResponse
    {
        $validated = request()->validate([
            'name' => 'required|string|max:255|unique:workout_masters',
            'category' => 'required|exists:categories,id',
            'default_reps' => 'nullable|integer|min:0',
            'default_sets' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['category_id'] = $validated['category'];
        unset($validated['category']);

        $validated['is_active'] = request()->boolean('is_active');

        WorkoutMaster::create($validated);

        return redirect()->route('admin.workout-masters.index')
            ->with('success', 'Workout created successfully');
    }

    public function edit(WorkoutMaster $workoutMaster): View
    {
        $categories = Category::where('active', 1)->pluck('name', 'id');

        return view('admin.workout-masters.edit', compact('workoutMaster', 'categories'));
    }

    public function update(WorkoutMaster $workoutMaster): RedirectResponse
    {
        $validated = request()->validate([
            'name' => 'required|string|max:255|unique:workout_masters,name,' . $workoutMaster->id,
            'category' => 'required|exists:categories,id',
            'default_reps' => 'nullable|integer|min:0',
            'default_sets' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['category_id'] = $validated['category'];
        unset($validated['category']);

        $validated['is_active'] = request()->boolean('is_active');

        if (!$validated['is_active'] && UserAssignedPlan::where('workout_plan_id', $workoutMaster->id)->exists()) {
            return back()
                ->withInput()
                ->with('error', 'This workout is already assigned to users. You cannot inactivate it.');
        }

        $workoutMaster->update($validated);

        return redirect()->route('admin.workout-masters.index')
            ->with('success', 'Workout updated successfully');
    }

    public function destroy(WorkoutMaster $workoutMaster): RedirectResponse
    {
        if (UserAssignedPlan::where('workout_plan_id', $workoutMaster->id)->exists()) {
            return redirect()->route('admin.workout-masters.index')
                ->with('error', 'This workout is already assigned to users. You cannot delete it.');
        }

        $workoutMaster->delete();

        return redirect()->route('admin.workout-masters.index')
            ->with('success', 'Workout deleted successfully');
    }
}
