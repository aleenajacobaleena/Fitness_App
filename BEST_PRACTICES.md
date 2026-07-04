# Laravel Code Best Practices & Upgrade Guide

**Version**: 1.0 | **Laravel**: 12.0 | **PHP**: 8.2+

A comprehensive guide to upgrading and maintaining your Laravel codebase using industry-standard best practices. Each section includes rules, examples, and refactoring patterns.

---

## Table of Contents

1. [Architecture Patterns](#architecture-patterns)
2. [Controller Best Practices](#controller-best-practices)
3. [Model & Database Patterns](#model--database-patterns)
4. [Service Layer Design](#service-layer-design)
5. [API Development](#api-development)
6. [Error Handling & Logging](#error-handling--logging)
7. [Testing Standards](#testing-standards)
8. [Performance Optimization](#performance-optimization)
9. [Security](#security)
10. [Code Quality](#code-quality)

---

## Architecture Patterns

### Rule 1: Use Service Layer for Business Logic

**Problem**: Logic scattered across controllers makes code hard to test and reuse.

```php
// ❌ BEFORE: Logic in controller
class SubscriptionController extends Controller
{
    public function store(Request $request)
    {
        $plan = SubscriptionPlan::find($request->plan_id);
        $user = auth()->user();

        $user->plan_id = $plan->id;
        $user->membership_start_date = now();
        $user->membership_end_date = now()->addDays($plan->duration_days);
        $user->membership_tier = $plan->name;
        $user->save();

        Mail::send(new SubscriptionConfirmation($user));

        // ... more logic
    }
}
```

**Solution**: Extract to Service class

```php
// ✅ AFTER: Service layer
class SubscriptionService
{
    public function __construct(
        private PaymentService $paymentService,
        private NotificationService $notificationService,
    ) {}

    public function subscribeUser(User $user, SubscriptionPlan $plan): UserAssignedPlan
    {
        return DB::transaction(function () use ($user, $plan) {
            $subscription = UserAssignedPlan::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'start_date' => now(),
                'end_date' => now()->addDays($plan->duration_days),
            ]);

            $user->updateMembership($plan->name, now(), $subscription->end_date);

            $this->notificationService->sendSubscriptionConfirmation($user);

            return $subscription;
        });
    }
}

// Usage in controller
class SubscriptionController extends Controller
{
    public function store(Request $request, SubscriptionService $service)
    {
        $plan = SubscriptionPlan::findOrFail($request->plan_id);
        $subscription = $service->subscribeUser(auth()->user(), $plan);

        return response()->json(['subscription' => $subscription]);
    }
}
```

**Benefits**:

- ✅ Testable (mock services)
- ✅ Reusable across multiple endpoints
- ✅ Single responsibility
- ✅ Dependency injection

---

### Rule 2: Implement Actions for Single Operations

**When to use**: One-off operations with clear input/output that don't fit in services.

```php
// ✅ Single Responsibility Action
namespace App\Actions\Notifications;

class SendMotivatationalNotification
{
    public function execute(User $user, string $message): Notification
    {
        $notification = Notification::create([
            'user_id' => $user->id,
            'title' => 'Motivation!',
            'message' => $message,
            'category' => 'motivation',
        ]);

        event(new NotificationSent($notification));

        return $notification;
    }
}

// Usage
class MotivationController
{
    public function __invoke(User $user, SendMotivationalNotification $action)
    {
        return $action->execute($user, 'Keep going!');
    }
}
```

---

### Rule 3: Use DTOs (Data Transfer Objects) for Complex Data

**Problem**: Arrays/objects passed between layers lack type safety.

```php
// ❌ BEFORE: Using arrays
public function createPayment($paymentData)
{
    $gateway->charge(
        $paymentData['amount'],
        $paymentData['card_token'],
        $paymentData['user_id']
    );
}
```

**Solution**: Strongly-typed DTO

```php
// ✅ AFTER: Type-safe DTO
namespace App\DTO;

final class PaymentData
{
    public function __construct(
        public readonly float $amount,
        public readonly string $cardToken,
        public readonly int $userId,
        public readonly string $currency = 'USD',
    ) {
        if ($this->amount <= 0) {
            throw new InvalidArgumentException('Amount must be positive');
        }
    }

    public static function fromRequest(Request $request): self
    {
        return new self(
            amount: (float) $request->input('amount'),
            cardToken: $request->input('card_token'),
            userId: auth()->id(),
        );
    }
}

// Usage
public function processPayment(Request $request, PaymentService $service)
{
    $paymentData = PaymentData::fromRequest($request);
    $result = $service->charge($paymentData);

    return response()->json($result);
}
```

**Benefits**:

- ✅ Type-safe (catch errors early)
- ✅ Self-documenting
- ✅ Validation at creation
- ✅ IDE autocomplete

---

## Controller Best Practices

### Rule 4: Keep Controllers Thin

**Guideline**: Controllers should only handle HTTP concerns (request/response).

```php
// ✅ GOOD: Thin controller
class UserController extends Controller
{
    public function __construct(
        private UserService $userService,
    ) {}

    public function store(StoreUserRequest $request)
    {
        $user = $this->userService->create($request->validated());

        return response()->json($user, 201);
    }

    public function show(User $user)
    {
        return response()->json($user);
    }
}
```

**Controller Responsibilities**:

- ✅ Receive requests
- ✅ Validate input
- ✅ Call services/actions
- ✅ Return responses
- ❌ Business logic
- ❌ Database queries
- ❌ Complex calculations

---

### Rule 5: Use Type Hints & Return Types

**Problem**: Without types, refactoring is dangerous and bugs hide.

```php
// ❌ BEFORE: No type hints
public function index($request, $service)
{
    $results = $service->getAll($request->input('page'));
    return response()->json($results);
}

public function store($data)
{
    return $model->save($data);
}
```

**Solution**: Full type declarations

```php
// ✅ AFTER: Type-safe
class UserController extends Controller
{
    public function __construct(
        private UserService $userService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $users = $this->userService->paginate(
            page: $request->integer('page', 1)
        );

        return response()->json($users);
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->userService->create($request->validated());

        return response()->json($user, 201);
    }
}
```

---

### Rule 6: Use Form Requests for Validation

**Problem**: Validation logic mixed in controller.

```php
// ❌ BEFORE: Validation in controller
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:8|confirmed',
    ]);

    // ... create user
}
```

**Solution**: Dedicated Form Request

```php
// ✅ AFTER: Form Request class
namespace App\Http\Requests;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'This email is already registered.',
        ];
    }
}

// In controller - validation automatic
public function store(StoreUserRequest $request): JsonResponse
{
    $user = User::create($request->validated());
    return response()->json($user, 201);
}
```

**Benefits**:

- ✅ Reusable across endpoints
- ✅ Clean separation of concerns
- ✅ Custom messages
- ✅ Authorization checks

---

## Model & Database Patterns

### Rule 7: Use Relationships Over Manual Queries

**Problem**: Manual joins lose type safety.

```php
// ❌ BEFORE: Manual relationship
$workouts = DB::table('workouts')
    ->join('user_assigned_plans', 'workouts.id', '=', 'user_assigned_plans.workout_id')
    ->where('user_assigned_plans.user_id', $userId)
    ->select('workouts.*')
    ->get();
```

**Solution**: Eloquent relationships

```php
// ✅ AFTER: Eloquent relationships
class User extends Model
{
    public function workouts(): BelongsToMany
    {
        return $this->belongsToMany(
            WorkoutMaster::class,
            'user_assigned_plans',
            'user_id',
            'workout_id'
        );
    }
}

// Usage - clean and type-safe
$workouts = $user->workouts()->get();
$workouts = $user->workouts()->where('difficulty', 'hard')->get();
$count = $user->workouts()->count();
```

---

### Rule 8: Eager Load Relationships (Prevent N+1)

**Problem**: Loading relationships in loops causes dozens of queries.

```php
// ❌ BEFORE: N+1 query problem
$users = User::all();

foreach ($users as $user) {
    echo $user->plan->name;  // 1 query + N queries (one per user!)
}
```

**Solution**: Eager loading

```php
// ✅ AFTER: Single query with joins
$users = User::with('plan', 'coach', 'goal')->get();

foreach ($users as $user) {
    echo $user->plan->name;  // No additional queries
}

// In controller
public function index(): Collection
{
    return User::with([
        'plan:id,name,duration_days',
        'coach:id,name,email',
        'notifications' => function ($query) {
            $query->latest()->limit(5);
        },
    ])->paginate();
}
```

**Check for N+1 queries**: Use Laravel Debugbar or run `DB::getQueryLog()`

---

### Rule 9: Use Accessors/Mutators for Data Transformation

**Problem**: Transformations scattered throughout code.

```php
// ❌ BEFORE: Manual transformations
$user = User::find($id);
$membershipStatus = $user->membership_tier ? 'active' : 'inactive';
echo strtoupper($user->name);
```

**Solution**: Model accessors/mutators

```php
// ✅ AFTER: Eloquent accessors (Laravel 11+)
class User extends Model
{
    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => ucwords($value),
            set: fn (string $value) => strtolower($value),
        );
    }

    protected function membershipStatus(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->membership_tier ? 'active' : 'inactive',
        );
    }
}

// Usage
echo $user->name;                    // Automatically uppercase
echo $user->membership_status;       // Derived property
$user->name = 'john smith';          // Automatically lowercased
```

---

### Rule 10: Use Migrations for All Schema Changes

**Never modify database directly!**

```php
// ✅ Create migration
php artisan make:migration add_coach_id_to_users

// Migration file
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('coach_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeignKeyConstraints();
        });
    }
};
```

---

### Rule 11: Use Model Factories for Testing

```php
// ✅ Factory definition
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->email(),
            'password' => Hash::make('password'),
            'role_id' => User::ROLE_CLIENT,
        ];
    }

    public function admin(): static
    {
        return $this->state(['role_id' => User::ROLE_ADMIN]);
    }
}

// Usage in tests
$user = User::factory()->create();
$admin = User::factory()->admin()->create();
$users = User::factory(10)->create();
```

---

## Service Layer Design

### Rule 12: Constructor Injection Over Service Locator

**Problem**: Using `app()` or `resolve()` directly in methods.

```php
// ❌ BEFORE: Service locator anti-pattern
class NotificationService
{
    public function send(User $user, $message)
    {
        $mailer = app(Mailer::class);
        $logger = resolve(Logger::class);

        $mailer->send($user->email, $message);
        $logger->info('Notification sent');
    }
}
```

**Solution**: Constructor injection

```php
// ✅ AFTER: Dependency injection
class NotificationService
{
    public function __construct(
        private readonly Mailer $mailer,
        private readonly Logger $logger,
    ) {}

    public function send(User $user, string $message): void
    {
        $this->mailer->send($user->email, $message);
        $this->logger->info('Notification sent', [
            'user_id' => $user->id,
        ]);
    }
}
```

**Benefits**:

- ✅ Testable (inject mocks)
- ✅ Dependencies visible
- ✅ Type-safe
- ✅ IDE autocomplete

---

### Rule 13: Use Database Transactions for Complex Operations

**Problem**: Partial state left on errors.

```php
// ❌ BEFORE: No transaction
public function createSubscription(User $user, SubscriptionPlan $plan)
{
    $user->plan_id = $plan->id;
    $user->save();  // Success

    Payment::create($paymentData);  // Fails!
    // User has plan but no payment record
}
```

**Solution**: Wrap in transaction

```php
// ✅ AFTER: Atomic operation
public function createSubscription(User $user, SubscriptionPlan $plan): UserAssignedPlan
{
    return DB::transaction(function () use ($user, $plan) {
        $assignment = UserAssignedPlan::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
        ]);

        Payment::create([
            'user_id' => $user->id,
            'amount' => $plan->price,
        ]);

        return $assignment;
        // If Payment fails, entire transaction rolls back
    });
}
```

---

### Rule 14: Create Specific Services, Not God Services

**Problem**: 500-line service that does everything.

```php
// ❌ BEFORE: God service
class UserService
{
    public function register() { ... }
    public function sendWelcomeEmail() { ... }
    public function handlePayment() { ... }
    public function sendNotification() { ... }
    public function trackAnalytics() { ... }
    // 200+ lines of unrelated code
}
```

**Solution**: Split into focused services

```php
// ✅ AFTER: Single-responsibility services
class UserRegistrationService
{
    public function register(RegisterData $data): User { ... }
}

class WelcomeEmailService
{
    public function send(User $user): void { ... }
}

class PaymentService
{
    public function process(PaymentData $data): Payment { ... }
}

class NotificationService
{
    public function send(User $user, string $message): void { ... }
}

// Usage
class RegisterController
{
    public function __construct(
        private UserRegistrationService $registration,
        private WelcomeEmailService $email,
    ) {}

    public function store(RegisterRequest $request)
    {
        $user = $this->registration->register($request->toDTO());
        $this->email->send($user);

        return response()->json($user, 201);
    }
}
```

---

## API Development

### Rule 15: Use API Resources for Response Formatting

**Problem**: Inconsistent API responses; logic in controllers.

```php
// ❌ BEFORE: Inconsistent responses
public function show(User $user)
{
    return response()->json([
        'user_id' => $user->id,
        'username' => $user->name,
        'joined' => $user->created_at->format('Y-m-d'),
    ]);
}
```

**Solution**: API Resources

```php
// ✅ AFTER: Consistent API Resource
namespace App\Http\Resources;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role->name,
            'membership' => [
                'tier' => $this->membership_tier,
                'active_until' => $this->membership_end_date?->format('Y-m-d'),
            ],
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}

// In controller
public function show(User $user): UserResource
{
    return new UserResource($user);
}

// With relationships
public function index(): ResourceCollection
{
    return UserResource::collection(
        User::with('role', 'plan')->paginate()
    );
}
```

---

### Rule 16: Use Pagination for Large Datasets

**Problem**: Loading all records into memory.

```php
// ❌ BEFORE: All records at once
$users = User::all();  // 100K+ users in memory!
```

**Solution**: Pagination

```php
// ✅ AFTER: Paginated queries
public function index(Request $request): ResourceCollection
{
    $users = User::paginate(
        perPage: $request->integer('per_page', 15)
    );

    return UserResource::collection($users);
}

// Response includes pagination metadata
{
    "data": [...],
    "meta": {
        "current_page": 1,
        "per_page": 15,
        "total": 1250,
        "last_page": 84
    }
}
```

---

### Rule 17: Implement API Versioning

```php
// ✅ Version prefix in routes
Route::prefix('v1')->group(function () {
    Route::apiResource('users', UserController::class);
});

Route::prefix('v2')->group(function () {
    Route::apiResource('users', V2\UserController::class);
});

// Usage: /api/v1/users, /api/v2/users
```

---

### Rule 18: Use Query Parameter Filtering

**Good API design**: Flexible, predictable filtering.

```php
// ✅ Implement filterable queries
class UserController extends Controller
{
    public function index(Request $request): ResourceCollection
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->whereIn('role_id', $request->array('role'));
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $search = $request->string('search');
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort')) {
            $direction = $request->string('sort_direction', 'asc');
            $query->orderBy($request->string('sort'), $direction);
        }

        return UserResource::collection($query->paginate());
    }
}

// Usage: /api/users?role=2&search=john&sort=created_at&sort_direction=desc
```

---

## Error Handling & Logging

### Rule 19: Custom Exception Classes

**Problem**: Generic exceptions hide errors.

```php
// ✅ Custom exceptions
namespace App\Exceptions;

class SubscriptionExpiredException extends Exception
{
    public function __construct(User $user)
    {
        parent::__construct("Subscription expired for user {$user->id}");
    }
}

class InsufficientFundsException extends Exception
{
    public function __construct(float $required, float $available)
    {
        $message = "Insufficient funds: need {$required}, have {$available}";
        parent::__construct($message);
    }
}

// Usage
if ($user->subscription->isExpired()) {
    throw new SubscriptionExpiredException($user);
}

// In exception handler
public function render(Request $request, Throwable $exception): Response
{
    if ($exception instanceof SubscriptionExpiredException) {
        return response()->json([
            'message' => 'Your subscription has expired',
            'code' => 'SUBSCRIPTION_EXPIRED',
        ], 403);
    }

    return parent::render($request, $exception);
}
```

---

### Rule 20: Structured Logging

**Problem**: Unstructured log messages don't provide context.

```php
// ❌ BEFORE: Unstructured logs
Log::info('User subscribed');
```

**Solution**: Structured logging with context

```php
// ✅ AFTER: Context-rich logging
Log::info('User subscription created', [
    'user_id' => $user->id,
    'plan_id' => $plan->id,
    'amount' => $plan->price,
    'timestamp' => now()->toIso8601String(),
]);

Log::error('Payment processing failed', [
    'user_id' => $user->id,
    'transaction_id' => $transaction->id,
    'error' => $exception->getMessage(),
    'trace' => $exception->getTraceAsString(),
]);
```

---

## Testing Standards

### Rule 21: Write Feature Tests for API Endpoints

```php
// ✅ Feature test
class SubscriptionTest extends TestCase
{
    public function test_user_can_subscribe_to_plan()
    {
        $user = User::factory()->create();
        $plan = SubscriptionPlan::factory()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/subscriptions', [
                'plan_id' => $plan->id,
            ]);

        $response->assertStatus(201)
                 ->assertJsonStructure(['data' => ['id', 'user_id', 'plan_id']]);

        $this->assertDatabaseHas('user_assigned_plans', [
            'user_id' => $user->id,
            'plan_id' => $plan->id,
        ]);
    }

    public function test_subscription_requires_authentication()
    {
        $response = $this->postJson('/api/subscriptions', [
            'plan_id' => 1,
        ]);

        $response->assertStatus(401);
    }
}
```

---

### Rule 22: Unit Test Business Logic

```php
// ✅ Unit test for service
class NotificationServiceTest extends TestCase
{
    public function test_sends_notification_with_correct_category()
    {
        $service = new NotificationService();
        $user = User::factory()->make();

        $notification = $service->createMotivation($user, 'Great work!');

        $this->assertEquals('motivation', $notification->category);
        $this->assertEquals('Great work!', $notification->message);
    }
}
```

---

## Performance Optimization

### Rule 23: Use Database Indexes

```php
// ✅ Migration with indexes
Schema::create('user_notifications', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained();
    $table->string('category')->index();  // Index for filtering
    $table->boolean('is_read')->index();  // Index for unread queries
    $table->timestamp('created_at')->index();  // Sort by date
    $table->timestamps();

    // Composite index for common queries
    $table->index(['user_id', 'is_read', 'created_at']);
});

// Query uses index
$notifications = Notification::where('user_id', $userId)
    ->where('is_read', false)
    ->orderBy('created_at', 'desc')
    ->get();
```

---

### Rule 24: Cache Expensive Queries

```php
// ✅ Cache with automatic expiration
public function getCoachStats(Coach $coach): array
{
    return cache()->remember(
        key: "coach_stats:{$coach->id}",
        minutes: 60,  // Cache for 1 hour
        callback: function () use ($coach) {
            return [
                'client_count' => $coach->clients()->count(),
                'total_workouts' => $coach->workouts()->count(),
                'avg_rating' => $coach->averageRating(),
            ];
        }
    );
}

// Clear cache when data changes
public function updateCoach(Coach $coach, array $data)
{
    $coach->update($data);
    cache()->forget("coach_stats:{$coach->id}");
}
```

---

### Rule 25: Queue Long-Running Operations

**Problem**: User waits for email to send (5+ seconds).

```php
// ❌ BEFORE: Synchronous
public function store(StoreUserRequest $request)
{
    $user = User::create($request->validated());
    Mail::send(new WelcomeEmail($user));  // Blocking!

    return response()->json($user);
}
```

**Solution**: Queue the task

```php
// ✅ AFTER: Async job
namespace App\Jobs;

class SendWelcomeEmail implements ShouldQueue
{
    public function __construct(private User $user) {}

    public function handle(): void
    {
        Mail::send(new WelcomeEmail($this->user));
    }
}

// In controller
public function store(StoreUserRequest $request)
{
    $user = User::create($request->validated());
    dispatch(new SendWelcomeEmail($user));  // Returns immediately

    return response()->json($user);
}
```

---

## Security

### Rule 26: Always Validate Input

```php
// ✅ Strict validation
class StoreWorkoutRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s]+$/'],
            'difficulty' => ['required', 'in:easy,medium,hard'],
            'duration_minutes' => ['required', 'integer', 'between:5,180'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
```

---

### Rule 27: Use Authorization Gates/Policies

**Problem**: Hard-coded permission checks throughout code.

```php
// ❌ BEFORE: Scattered authorization
public function update(WorkoutMaster $workout)
{
    if (auth()->user()->id !== $workout->coach_id) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    // Update logic
}
```

**Solution**: Policies

```php
// ✅ AFTER: Policy-based authorization
namespace App\Policies;

class WorkoutPolicy
{
    public function update(User $user, WorkoutMaster $workout): bool
    {
        return $user->id === $workout->coach_id ||
               $user->isAdmin();
    }
}

// Register in AuthServiceProvider
protected $policies = [
    WorkoutMaster::class => WorkoutPolicy::class,
];

// In controller
public function update(WorkoutMaster $workout)
{
    $this->authorize('update', $workout);

    // Update logic
}
```

---

### Rule 28: Protect Against Mass Assignment

```php
// ✅ Use guarded/fillable
class User extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $guarded = [
        'role_id',         // Can't change
        'membership_tier', // Can't change
        'is_active',       // Can't change
    ];
}

// Safe even with all input
$user = User::create($request->all());  // Only fillable fields updated
```

---

### Rule 29: Hash Sensitive Data

```php
// ✅ Encryption for sensitive data
class User extends Model
{
    protected $casts = [
        'phone' => 'encrypted',
        'ssn' => 'encrypted',
        'payment_method' => 'encrypted',
    ];
}

// Usage - automatic encryption/decryption
$user = User::create([
    'name' => 'John',
    'phone' => '555-1234',  // Automatically encrypted
]);

echo $user->phone;  // Automatically decrypted to '555-1234'
```

---

## Code Quality

### Rule 30: Follow PSR-12 Coding Standards

```bash
# Check code style
./vendor/bin/pint --test

# Auto-fix code style
./vendor/bin/pint
```

**Key PSR-12 Rules**:

- ✅ 4-space indentation
- ✅ Line length max 120 characters
- ✅ Braces on same line (Allman style for methods)
- ✅ One statement per line

```php
// ✅ GOOD: PSR-12 compliant
class UserService
{
    public function create(array $data): User
    {
        return User::create($data);
    }
}

// ❌ BAD: PSR-12 violations
class UserService {
    public function create($data) { return User::create($data); }
}
```

---

### Rule 31: Add PHPDoc Comments

```php
// ✅ Documented code
/**
 * Process payment for subscription.
 *
 * @param  PaymentData  $data
 * @return Payment
 *
 * @throws InsufficientFundsException
 * @throws PaymentGatewayException
 */
public function processPayment(PaymentData $data): Payment
{
    // Implementation
}
```

---

### Rule 32: Use Static Analysis

```bash
# Install Larastan (Laravel-specific static analysis)
composer require --dev larastan/larastan

# Run analysis
./vendor/bin/phpstan analyse
```

---

### Rule 33: DRY (Don't Repeat Yourself)

**Problem**: Same logic duplicated in multiple places.

```php
// ❌ BEFORE: Duplicated logic
class NotificationService
{
    public function sendMotivation(User $user): Notification
    {
        $notification = Notification::create([
            'user_id' => $user->id,
            'category' => 'motivation',
            'is_read' => false,
        ]);
        event(new NotificationCreated($notification));
        return $notification;
    }

    public function sendReminder(User $user): Notification
    {
        $notification = Notification::create([
            'user_id' => $user->id,
            'category' => 'reminder',
            'is_read' => false,
        ]);
        event(new NotificationCreated($notification));
        return $notification;
    }
}
```

**Solution**: Extract common logic

```php
// ✅ AFTER: Reusable method
class NotificationService
{
    private function create(User $user, string $category, string $message): Notification
    {
        $notification = Notification::create([
            'user_id' => $user->id,
            'category' => $category,
            'message' => $message,
            'is_read' => false,
        ]);

        event(new NotificationCreated($notification));
        return $notification;
    }

    public function sendMotivation(User $user, string $message): Notification
    {
        return $this->create($user, 'motivation', $message);
    }

    public function sendReminder(User $user, string $message): Notification
    {
        return $this->create($user, 'reminder', $message);
    }
}
```

---

## Quick Reference Checklist

Before committing code, verify:

- ✅ Controllers are thin (no business logic)
- ✅ Services handle complex logic
- ✅ All inputs are validated
- ✅ Database queries are eager-loaded
- ✅ Complex operations use transactions
- ✅ Long tasks are queued
- ✅ Responses use API Resources
- ✅ Authorization checked (policies)
- ✅ Type hints on all methods
- ✅ Tests written (feature + unit)
- ✅ Code passes `pint` linter
- ✅ No N+1 queries
- ✅ Sensitive data is encrypted
- ✅ Errors logged with context
- ✅ PHPDocs on public methods

---

## Resources

- [Laravel Best Practices](https://github.com/alexeymezenin/laravel-best-practices)
- [PSR-12 Coding Standard](https://www.php-fig.org/psr/psr-12/)
- [Laravel Documentation](https://laravel.com/docs)
- [Laracasts - Video Tutorials](https://laracasts.com)

---

**Last Updated**: 2026-07-03 | **Version**: 1.0
