<?php

namespace App\Http\Controllers\Admin;

use App\Models\Coach;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;

class CoachController extends Controller
{
    public function index(): View
    {
        $search = request('search');
        $query = Coach::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $coaches = $query->latest()->paginate(10);

        return view('admin.coaches.index', compact('coaches', 'search'));
    }

    public function create(): View
    {
        return view('admin.coaches.create');
    }

    public function store(): RedirectResponse
    {
        $validated = request()->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:coaches,email',
            'phone' => 'nullable|string|max:20',

            'specialities' => 'nullable|string',
            'specialities.*' => 'string',

            'philosophy_quote' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = request()->boolean('is_active');

        Coach::create($validated);

        return redirect()->route('admin.coaches.index')
            ->with('success', 'Coach created successfully.');
    }

    public function show(Coach $coach): View
    {
        return view('admin.coaches.show', compact('coach'));
    }

    public function edit(Coach $coach): View
    {
        return view('admin.coaches.edit', compact('coach'));
    }

    public function update(Coach $coach): RedirectResponse
    {
        $validated = request()->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:coaches,email,' . $coach->id,
            'phone' => 'nullable|string|max:20',

            'specialities' => 'nullable|string',
            'specialities.*' => 'string',

            'philosophy_quote' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = request()->boolean('is_active');

        if (!$validated['is_active'] && $coach->clients()->exists()) {
            return back()
                ->withInput()
                ->with('error', 'This coach is already assigned to users. You cannot inactivate it.');
        }

        $coach->update($validated);

        return redirect()->route('admin.coaches.index')
            ->with('success', 'Coach updated successfully.');
    }

    public function destroy(Coach $coach): RedirectResponse
    {
        if ($coach->clients()->exists()) {
            return redirect()->route('admin.coaches.index')
                ->with('error', 'This coach is already assigned to users. You cannot delete it.');
        }

        $coach->delete();

        return redirect()->route('admin.coaches.index')
            ->with('success', 'Coach deleted successfully.');
    }
}
