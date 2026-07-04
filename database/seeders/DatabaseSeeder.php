<?php

namespace Database\Seeders;

use App\Models\Coach;
use App\Models\Goal;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\RolesSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles first
        $this->call(RolesSeeder::class);

        // Then seed permissions
        $this->call(PermissionsSeeder::class);
        $this->call(NotificationMessageSeeder::class);

        $basicPlan = SubscriptionPlan::updateOrCreate(
            ['name' => 'Basic Plan'],
            ['price' => 999, 'duration_in_days' => 30, 'is_active' => true]
        );

        $proPlan = SubscriptionPlan::updateOrCreate(
            ['name' => 'Pro Plan'],
            ['price' => 1999, 'duration_in_days' => 30, 'is_active' => true]
        );

        $weightLossGoal = Goal::updateOrCreate(
            ['name' => 'Weight Loss'],
            ['description' => 'Reduce body fat and improve fitness.', 'is_active' => true]
        );

        $muscleGainGoal = Goal::updateOrCreate(
            ['name' => 'Muscle Gain'],
            ['description' => 'Increase muscle mass and strength.', 'is_active' => true]
        );

        $coachRahul = Coach::updateOrCreate(
            ['email' => 'rahul.coach@gmail.com'],
            ['name' => 'Rahul Coach', 'phone' => '9999999999', 'is_active' => true]
        );

        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => 'password',
                'role_id' => User::ROLE_ADMIN,
                'membership_tier' => 'Elite',
                'join_date' => now()->toDateString(),
                'membership_start_date' => now()->toDateString(),
                'membership_end_date' => now()->addMonth()->toDateString(),
                'is_active' => true,
                'plan_id' => $proPlan->id,
                'goal_id' => $muscleGainGoal->id,
                'coach_id' => $coachRahul->id,
            ]
        );

        User::updateOrCreate(
            ['email' => 'trainer@gmail.com'],
            [
                'name' => 'Default Trainer',
                'password' => 'password',
                'role_id' => User::ROLE_TRAINER,
                'membership_tier' => 'Pro',
                'join_date' => now()->toDateString(),
                'membership_start_date' => now()->toDateString(),
                'membership_end_date' => now()->addMonth()->toDateString(),
                'is_active' => true,
                'plan_id' => $proPlan->id,
                'goal_id' => $muscleGainGoal->id,
                'coach_id' => $coachRahul->id,
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@gmail.com'],
            [
                'name' => 'Default Client',
                'password' => 'password',
                'role_id' => User::ROLE_CLIENT,
                'membership_tier' => 'Basic',
                'join_date' => now()->toDateString(),
                'membership_start_date' => now()->toDateString(),
                'membership_end_date' => now()->addMonth()->toDateString(),
                'is_active' => true,
                'plan_id' => $basicPlan->id,
                'goal_id' => $weightLossGoal->id,
                'coach_id' => $coachRahul->id,
            ]
        );
    }
}
