<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\Goal;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(): View
    {
        $search = request('search');
        
        $query = User::with(['plan', 'goal', 'coach'])
            ->where('role_id', User::ROLE_CLIENT);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('membership_tier', 'like', "%{$search}%")
                    ->orWhereHas('plan', function ($planQuery) use ($search) {
                        $planQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('goal', function ($goalQuery) use ($search) {
                        $goalQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('coach', function ($coachQuery) use ($search) {
                        $coachQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $users = $query->latest()->paginate(10);

        return view('admin.users.index', compact('users', 'search'));
    }

    public function create(): View
    {
        return view('admin.users.create', $this->formData());
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active');
        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    public function show(User $user): View
    {
        $user->load(['plan', 'goal', 'coach']);

        $latestPayment = $user->payments()
            ->where('status', 'success')
            ->whereNotNull('membership_end_date')
            ->orderByDesc('membership_end_date')
            ->orderByDesc('id')
            ->first();

        return view('admin.users.show', compact('user', 'latestPayment'));
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', array_merge(
            ['user' => $user],
            $this->formData()
        ));
    }

public function update(UpdateUserRequest $request, User $user): RedirectResponse
{
    if (!$request->boolean('is_active') && $this->isUserUsed($user)) {
        return back()
            ->withInput()
            ->with('error', 'This user already has payments, notifications, or assigned plans. You cannot inactivate it.');
    }

    $user->update([
        'coach_id' => $request->coach_id, 
        'is_active' => $request->boolean('is_active'),
    ]);

    return redirect()
        ->route('admin.users.index')
        ->with('success', 'User updated successfully.');
}
    public function destroy(User $user): RedirectResponse
    {
        if ($this->isUserUsed($user)) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'This user already has payments, notifications, or assigned plans. You cannot delete it.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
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
