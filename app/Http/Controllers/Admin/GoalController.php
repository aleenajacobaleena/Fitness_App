<?php

namespace App\Http\Controllers\Admin;

use App\Models\Goal;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;

class GoalController extends Controller
{
    public function index(): View
    {
        $search = request('search');

        $goals = Goal::query()
            ->when($search, fn ($query) => $query->where('name', 'like', "%$search%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.goals.index', compact('goals'));
    }

    public function create(): View
    {
        return view('admin.goals.create');
    }

    public function store(): RedirectResponse
    {
        $validated = request()->validate([
            'name' => 'required|string|max:255|unique:goals,name',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        Goal::create($validated);

        return redirect()->route('admin.goals.index')
            ->with('success', 'Goal created successfully.');
    }

    public function edit(Goal $goal): View
    {
        return view('admin.goals.edit', compact('goal'));
    }

    public function update(Goal $goal): RedirectResponse
    {
        $validated = request()->validate([
            'name' => 'required|string|max:255|unique:goals,name,' . $goal->id,
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        if (!$validated['is_active'] && $goal->users()->exists()) {
            return back()
                ->withInput()
                ->with('error', 'This goal is already selected by users. You cannot inactivate it.');
        }

        $goal->update($validated);

        return redirect()->route('admin.goals.index')
            ->with('success', 'Goal updated successfully.');
    }

    public function destroy(Goal $goal): RedirectResponse
    {
        if ($goal->users()->exists()) {
            return redirect()->route('admin.goals.index')
                ->with('error', 'This goal is already selected by users. You cannot delete it.');
        }

        $goal->delete();

        return redirect()->route('admin.goals.index')
            ->with('success', 'Goal deleted successfully.');
    }
}
