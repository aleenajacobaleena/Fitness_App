@extends('layouts.app')

@section('content')
    @if(auth()->user()?->isSuperAdmin())
        <!-- Admin Dashboard -->
        <div class="dashboard-header">
            <h1 class="dashboard-title">Admin Dashboard</h1>
            <p class="dashboard-subtitle">System overview and key metrics</p>
        </div>

        <!-- KPI Cards -->
        <div class="grid stats-grid">
            <div class="card kpi-card">
                <div class="kpi-card-header">
                    <p class="kpi-card-title">Total Users</p>
                    <i class='bx bxs-user-circle kpi-icon'></i>
                </div>
                <h3 class="kpi-card-value">{{ $stats['total_users'] ?? 0 }}</h3>
            </div>

            <div class="card kpi-card">
                <div class="kpi-card-header">
                    <p class="kpi-card-title">Active Trainers</p>
                    <i class='bx bxs-user-check kpi-icon'></i>
                </div>
                <h3 class="kpi-card-value">{{ $stats['trainers_count'] ?? 0 }}</h3>
            </div>

            <div class="card kpi-card">
                <div class="kpi-card-header">
                    <p class="kpi-card-title">Total Customers</p>
                    <i class='bx bxs-user-detail kpi-icon'></i>
                </div>
                <h3 class="kpi-card-value">{{ $stats['customers_count'] ?? 0 }}</h3>
            </div>

            <div class="card kpi-card">
                <div class="kpi-card-header">
                    <p class="kpi-card-title">Total Workouts</p>
                    <i class='bx bxs-dumbbell kpi-icon'></i>
                </div>
                <h3 class="kpi-card-value">{{ $stats['total_workouts'] ?? 0 }}</h3>
            </div>

            <div class="card kpi-card">
                <div class="kpi-card-header">
                    <p class="kpi-card-title">Completed</p>
                    <i class='bx bxs-check-circle kpi-icon'></i>
                </div>
                <h3 class="kpi-card-value">{{ $stats['completed_workouts'] ?? 0 }}</h3>
            </div>
        </div>

        </div>

    @elseif(auth()->user()?->isTrainer())
        <!-- Trainer Dashboard -->
        <div class="dashboard-header">
            <h1 class="dashboard-title">Trainer Dashboard</h1>
            <p class="dashboard-subtitle">Manage your trainees and workouts</p>
        </div>

        <div class="grid stats-grid">
            <div class="card kpi-card">
                <div class="kpi-card-header">
                    <p class="kpi-card-title">Total Trainees</p>
                    <i class='bx bxs-user-circle kpi-icon'></i>
                </div>
                <h3 class="kpi-card-value">{{ $stats['total_customers'] ?? 0 }}</h3>
            </div>
            <div class="card kpi-card">
                <div class="kpi-card-header">
                    <p class="kpi-card-title">Total Workouts</p>
                    <i class='bx bxs-dumbbell kpi-icon'></i>
                </div>
                <h3 class="kpi-card-value">{{ $stats['total_workouts'] ?? 0 }}</h3>
            </div>
        </div>

    @else
        <!-- Customer Dashboard -->
        <div class="dashboard-header">
            <h1 class="dashboard-title">My Fitness Dashboard</h1>
            <p class="dashboard-subtitle">Track your progress and workouts</p>
        </div>

        <div class="grid stats-grid">
            <div class="card kpi-card">
                <div class="kpi-card-header">
                    <p class="kpi-card-title">Today's Workouts</p>
                    <i class='bx bxs-run kpi-icon'></i>
                </div>
                <h3 class="kpi-card-value">{{ $stats['todays_workouts'] ?? 0 }}</h3>
            </div>
            <div class="card kpi-card">
                <div class="kpi-card-header">
                    <p class="kpi-card-title">Completed Today</p>
                    <i class='bx bxs-check-circle kpi-icon'></i>
                </div>
                <h3 class="kpi-card-value">{{ $stats['completed_today'] ?? 0 }}</h3>
            </div>
            <div class="card kpi-card">
                <div class="kpi-card-header">
                    <p class="kpi-card-title">Membership Status</p>
                    <i class='bx bxs-package kpi-icon'></i>
                </div>
                <h3 class="kpi-card-value highlight-value">{{ ucfirst($stats['membership_status'] ?? 'N/A') }}</h3>
            </div>
            <div class="card kpi-card">
                <div class="kpi-card-header">
                    <p class="kpi-card-title">Days Left</p>
                    <i class='bx bxs-calendar kpi-icon'></i>
                </div>
                <h3 class="kpi-card-value">{{ $stats['membership_days_left'] ?? 0 }}</h3>
            </div>
        </div>

        <!-- User Goal -->
        @if(isset($user_goal) && $user_goal)
            <div class="card goal-card">
                <h3 class="goal-card-title">
                    <i class='bx bxs-target-lock'></i>
                    Your Goal
                </h3>
                <p class="goal-title">{{ $user_goal['name'] }}</p>
                <p class="goal-description">{{ $user_goal['description'] }}</p>
            </div>
        @endif

        <!-- Recent Workouts -->
        @if(isset($recentWorkouts) && $recentWorkouts->count() > 0)
            <div class="card table-card">
                <h3 class="table-heading">
                    <i class='bx bxs-calendar-check'></i>
                    Recent Workouts
                </h3>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Workout</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentWorkouts as $workout)
                                <tr>
                                    <td>{{ $workout->date->format('d M Y') }}</td>
                                    <td>{{ $workout->sets }} sets × {{ $workout->reps }} reps</td>
                                    <td>
                                        <span class="status-pill {{ $workout->is_completed ? 'completed' : 'pending' }}">
                                            @if($workout->is_completed)
                                                <i class='bx bxs-check-circle status-icon'></i>
                                                Done
                                            @else
                                                <i class='bx bxs-time-five status-icon'></i>
                                                Pending
                                            @endif
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endif
@endsection
