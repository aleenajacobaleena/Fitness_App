<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Coach;
use App\Models\Goal;
use App\Models\SubscriptionPlan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

class TrainerController extends Controller
{
    public function index(): View
    {
        $search = request('search');

        $query = User::query()
            ->where('role_id', User::ROLE_TRAINER)
            ->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(10);

        return view('admin.trainers.index', compact('users', 'search'));
    }

    public function create(): View
    {
        return view('admin.trainers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'is_active' => 'sometimes|boolean',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => User::ROLE_TRAINER,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.trainers.index')->with('success', 'Coach created successfully.');
    }

    public function show(User $trainer): View
    {
        $trainer->loadMissing([]);
        return view('admin.trainers.show', ['user' => $trainer]);
    }

    public function edit(User $trainer): View
    {
        $data = $this->formData();
        return view('admin.trainers.edit', array_merge(['user' => $trainer], $data));
    }

    public function update(Request $request, User $trainer): RedirectResponse
    {
        if (!$request->boolean('is_active') && $this->isUserUsed($trainer)) {
            return back()->withInput()->with('error', 'This user already has payments, notifications, or assigned plans. You cannot inactivate it.');
        }

        $trainer->update([
            'coach_id' => $request->coach_id,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.trainers.index')->with('success', 'Coach updated successfully.');
    }

    public function destroy(User $trainer): RedirectResponse
    {
        if ($this->isUserUsed($trainer)) {
            return redirect()->route('admin.trainers.index')->with('error', 'This user already has payments, notifications, or assigned plans. You cannot delete it.');
        }

        $trainer->delete();

        return redirect()->route('admin.trainers.index')->with('success', 'Coach deleted successfully.');
    }

    private function formData(): array
    {
        return [
            'plans' => SubscriptionPlan::query()->orderBy('name')->get(),
            'goals' => Goal::query()->orderBy('name')->get(),
            'coaches' => Coach::query()->orderBy('name')->get(),
            'roles' => [
                User::ROLE_ADMIN => 'Admin',
                User::ROLE_CLIENT => 'Client',
                User::ROLE_TRAINER => 'Trainer',
            ],
            'membershipTiers' => ['Basic', 'Pro', 'Elite'],
        ];
    }

    private function isUserUsed(User $user): bool
    {
        return $user->payments()->exists()
            || $user->notifications()->exists()
            || $user->assignedPlans()->exists()
            || $user->coachedPlans()->exists();
    }
}
