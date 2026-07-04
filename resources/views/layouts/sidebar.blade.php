<aside style="width: 280px; background: var(--bg-dark); border-right: 1px solid var(--border-color); padding: 0; overflow-y: auto; max-height: 100vh; position: relative; display: flex; flex-direction: column;">
    <!-- Header -->
    <div style="padding: 24px 20px; border-bottom: 1px solid var(--border-color); flex-shrink: 0;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <i class='bx bxs-bolt' style="font-size: 24px; color: var(--accent-red);"></i>
            <h2 style="margin: 0; color: var(--text-primary); font-size: 18px; font-weight: 700; letter-spacing: 0.5px;">Iron Pulse</h2>
        </div>
    </div>


    <!-- Navigation -->
    <nav style="display: flex; flex-direction: column; gap: 0; padding: 16px 0; flex: 1; overflow-y: auto;">
        
        <!-- Main Dashboard -->
       <a href="{{ route('dashboard') }}" style="text-decoration: none; color: var(--text-primary); padding: 12px 16px; margin: 0 12px; border-radius: 8px; display: flex; align-items: center; gap: 12px; font-weight: 500; font-size: 14px; background: {{ request()->routeIs('dashboard') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}; border-left: 3px solid {{ request()->routeIs('dashboard') ? 'var(--accent-red)' : 'transparent' }}; transition: all 0.2s ease;">
    <i class='bx bxs-dashboard' style="font-size: 18px; color: {{ request()->routeIs('dashboard') ? 'var(--accent-red)' : 'var(--text-secondary)' }};"></i>
    <span>Dashboard</span>
</a>

 <!-- <a href="{{ route('admin.assign-coach') }}" style="text-decoration: none; color: var(--text-primary); padding: 12px 16px; margin: 0 12px; border-radius: 8px; display: flex; align-items: center; gap: 12px; font-weight: 500; font-size: 14px; background: {{ request()->routeIs('admin.assign-coach') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}; border-left: 3px solid {{ request()->routeIs('admin.assign-coach') ? 'var(--accent-red)' : 'transparent' }}; transition: all 0.2s ease;">
    <i class='bx bxs-user-check' style="font-size: 18px; color: {{ request()->routeIs('admin.assign-coach') ? 'var(--accent-red)' : 'var(--text-secondary)' }};"></i>
    <span>Assign Coach</span>
</a>-->
        @if(auth()->user()?->isSuperAdmin())
            <!-- Management Section -->
            <div style="margin: 20px 0 8px; padding: 0 16px;">
                <p style="margin: 0 0 12px; font-size: 11px; color: var(--accent-red); text-transform: uppercase; font-weight: 700; letter-spacing: 0.8px;">Management</p>
            
                <a href="{{ route('admin.users.index') }}" style="text-decoration: none; color: var(--text-primary); padding: 10px 12px; margin: 0 0 6px; border-radius: 6px; display: flex; align-items: center; gap: 12px; font-size: 13px; background: {{ request()->routeIs('admin.users.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}; border-left: 3px solid {{ request()->routeIs('admin.users.*') ? 'var(--accent-red)' : 'transparent' }}; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255, 59, 59, 0.08)'; this.style.borderLeft='3px solid var(--accent-red)';" onmouseout="this.style.background='{{ request()->routeIs('admin.users.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}'; this.style.borderLeft='3px solid {{ request()->routeIs('admin.users.*') ? 'var(--accent-red)' : 'transparent' }}';">
                    <i class='bx bxs-user-circle' style="font-size: 16px; color: {{ request()->routeIs('admin.users.*') ? 'var(--accent-red)' : 'var(--text-secondary)' }}; transition: color 0.2s ease;"></i>
                    <span>Users</span>
                </a>

            </div>
               <!-- Coaches -->
                <div style="margin: 20px 0 8px; padding: 0 16px;">
                    <p style="margin: 0 0 12px; font-size: 11px; color: var(--accent-red); text-transform: uppercase; font-weight: 700; letter-spacing: 0.8px;">Coaches</p>
                
                    <a href="{{ route('admin.coaches.index') }}" style="text-decoration: none; color: var(--text-primary); padding: 10px 12px; margin: 0 0 6px; border-radius: 6px; display: flex; align-items: center; gap: 12px; font-size: 13px; background: {{ request()->routeIs('admin.coaches.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}; border-left: 3px solid {{ request()->routeIs('admin.coaches.*') ? 'var(--accent-red)' : 'transparent' }}; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255, 59, 59, 0.08)'; this.style.borderLeft='3px solid var(--accent-red)';" onmouseout="this.style.background='{{ request()->routeIs('admin.coaches.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}'; this.style.borderLeft='3px solid {{ request()->routeIs('admin.coaches.*') ? 'var(--accent-red)' : 'transparent' }}';">
                        <i class='bx bxs-user-badge' style="font-size: 16px; color: {{ request()->routeIs('admin.coaches.*') ? 'var(--accent-red)' : 'var(--text-secondary)' }}; transition: color 0.2s ease;"></i>
                        <span>Coaches</span>
                    </a>

                    <!-- <a href="{{ route('admin.assign-coach') }}" style="text-decoration: none; color: var(--text-primary); padding: 10px 12px; margin: 0 0 6px; border-radius: 6px; display: flex; align-items: center; gap: 12px; font-size: 13px; background: {{ request()->routeIs('admin.assign-coach') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}; border-left: 3px solid {{ request()->routeIs('admin.assign-coach') ? 'var(--accent-red)' : 'transparent' }}; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255, 59, 59, 0.08)'; this.style.borderLeft='3px solid var(--accent-red)';" onmouseout="this.style.background='{{ request()->routeIs('admin.assign-coach') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}'; this.style.borderLeft='3px solid {{ request()->routeIs('admin.assign-coach') ? 'var(--accent-red)' : 'transparent' }}';">
                        <i class='bx bxs-user-check' style="font-size: 16px; color: {{ request()->routeIs('admin.assign-coach') ? 'var(--accent-red)' : 'var(--text-secondary)' }}; transition: color 0.2s ease;"></i>
                        <span>Assign Coach</span>
                    </a>-->

                            <a href="{{ route('admin.user-plans.index') }}"
            style="text-decoration: none; color: var(--text-primary); padding: 10px 12px; margin: 0 0 6px; border-radius: 6px; display: flex; align-items: center; gap: 12px; font-size: 13px;
            background: {{ request()->routeIs('admin.user-plans.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }};
            border-left: 3px solid {{ request()->routeIs('admin.user-plans.*') ? 'var(--accent-red)' : 'transparent' }};
            transition: all 0.2s ease;"
            
            onmouseover="this.style.background='rgba(255, 59, 59, 0.08)'; this.style.borderLeft='3px solid var(--accent-red)';"
            
            onmouseout="this.style.background='{{ request()->routeIs('admin.user-plans.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}';
            this.style.borderLeft='3px solid {{ request()->routeIs('admin.user-plans.*') ? 'var(--accent-red)' : 'transparent' }}';">

                <i class='bx bxs-notepad'
                style="font-size: 16px;
                color: {{ request()->routeIs('admin.user-plans.*') ? 'var(--accent-red)' : 'var(--text-secondary)' }};
                transition: color 0.2s ease;">
                </i>

                <span>User Plans</span>
            </a>
   </div>

            <!-- Plans & Memberships -->
            <div style="margin: 20px 0 8px; padding: 0 16px;">
                <p style="margin: 0 0 12px; font-size: 11px; color: var(--accent-red); text-transform: uppercase; font-weight: 700; letter-spacing: 0.8px;">Memberships</p>
                
                <a href="{{ route('admin.subscription-plans.index') }}" style="text-decoration: none; color: var(--text-primary); padding: 10px 12px; margin: 0 0 6px; border-radius: 6px; display: flex; align-items: center; gap: 12px; font-size: 13px; background: {{ request()->routeIs('admin.subscription-plans.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}; border-left: 3px solid {{ request()->routeIs('admin.subscription-plans.*') ? 'var(--accent-red)' : 'transparent' }}; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255, 59, 59, 0.08)'; this.style.borderLeft='3px solid var(--accent-red)';" onmouseout="this.style.background='{{ request()->routeIs('admin.subscription-plans.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}'; this.style.borderLeft='3px solid {{ request()->routeIs('admin.subscription-plans.*') ? 'var(--accent-red)' : 'transparent' }}';">
                    <i class='bx bxs-package' style="font-size: 16px; color: {{ request()->routeIs('admin.subscription-plans.*') ? 'var(--accent-red)' : 'var(--text-secondary)' }}; transition: color 0.2s ease;"></i>
                    <span>Plans</span>
                </a>
                <a href="{{ route('admin.payments.index') }}" style="text-decoration: none; color: var(--text-primary); padding: 10px 12px; margin: 0 0 6px; border-radius: 6px; display: flex; align-items: center; gap: 12px; font-size: 13px; background: {{ request()->routeIs('admin.payments.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}; border-left: 3px solid {{ request()->routeIs('admin.payments.*') ? 'var(--accent-red)' : 'transparent' }}; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255, 59, 59, 0.08)'; this.style.borderLeft='3px solid var(--accent-red)';" onmouseout="this.style.background='{{ request()->routeIs('admin.payments.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}'; this.style.borderLeft='3px solid {{ request()->routeIs('admin.payments.*') ? 'var(--accent-red)' : 'transparent' }}';">
                    <i class='bx bxs-credit-card' style="font-size: 16px; color: {{ request()->routeIs('admin.payments.*') ? 'var(--accent-red)' : 'var(--text-secondary)' }}; transition: color 0.2s ease;"></i>
                    <span>Payments</span>
                </a>
            </div>

            <!-- Master Data -->
            <div style="margin: 20px 0 8px; padding: 0 16px;">
                <p style="margin: 0 0 12px; font-size: 11px; color: var(--accent-red); text-transform: uppercase; font-weight: 700; letter-spacing: 0.8px;">Master Data</p>
                 <a href="{{ route('admin.categories.index') }}"
   style="text-decoration: none; color: var(--text-primary); padding: 10px 12px; margin: 0 0 6px; border-radius: 6px; display: flex; align-items: center; gap: 12px; font-size: 13px;
   background: {{ request()->routeIs('admin.categories.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }};
   border-left: 3px solid {{ request()->routeIs('admin.categories.*') ? 'var(--accent-red)' : 'transparent' }};
   transition: all 0.2s ease;"
   
   onmouseover="this.style.background='rgba(255, 59, 59, 0.08)'; this.style.borderLeft='3px solid var(--accent-red)';"
   
   onmouseout="this.style.background='{{ request()->routeIs('admin.categories.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}';
   this.style.borderLeft='3px solid {{ request()->routeIs('admin.categories.*') ? 'var(--accent-red)' : 'transparent' }}';">

    <i class='bx bxs-category'
       style="font-size: 16px;
       color: {{ request()->routeIs('admin.categories.*') ? 'var(--accent-red)' : 'var(--text-secondary)' }};">
    </i>

    <span>Category</span>
</a>
                <a href="{{ route('admin.workout-masters.index') }}" style="text-decoration: none; color: var(--text-primary); padding: 10px 12px; margin: 0 0 6px; border-radius: 6px; display: flex; align-items: center; gap: 12px; font-size: 13px; background: {{ request()->routeIs('admin.workout-masters.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}; border-left: 3px solid {{ request()->routeIs('admin.workout-masters.*') ? 'var(--accent-red)' : 'transparent' }}; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255, 59, 59, 0.08)'; this.style.borderLeft='3px solid var(--accent-red)';" onmouseout="this.style.background='{{ request()->routeIs('admin.workout-masters.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}'; this.style.borderLeft='3px solid {{ request()->routeIs('admin.workout-masters.*') ? 'var(--accent-red)' : 'transparent' }}';">
                    <i class='bx bxs-badge' style="font-size: 16px; color: {{ request()->routeIs('admin.workout-masters.*') ? 'var(--accent-red)' : 'var(--text-secondary)' }}; transition: color 0.2s ease;"></i>
                    <span>Workouts</span>
                </a>

                <a href="{{ route('admin.food-plans.index') }}" style="text-decoration: none; color: var(--text-primary); padding: 10px 12px; margin: 0 0 6px; border-radius: 6px; display: flex; align-items: center; gap: 12px; font-size: 13px; background: {{ request()->routeIs('admin.food-plans.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}; border-left: 3px solid {{ request()->routeIs('admin.food-plans.*') ? 'var(--accent-red)' : 'transparent' }}; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255, 59, 59, 0.08)'; this.style.borderLeft='3px solid var(--accent-red)';" onmouseout="this.style.background='{{ request()->routeIs('admin.food-plans.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}'; this.style.borderLeft='3px solid {{ request()->routeIs('admin.food-plans.*') ? 'var(--accent-red)' : 'transparent' }}';">
                    <i class='bx bxs-bowl-hot' style="font-size: 16px; color: {{ request()->routeIs('admin.food-plans.*') ? 'var(--accent-red)' : 'var(--text-secondary)' }}; transition: color 0.2s ease;"></i>
                    <span>Food Plans</span>
                </a>

                <a href="{{ route('admin.notification-types.index') }}" style="text-decoration: none; color: var(--text-primary); padding: 10px 12px; margin: 0 0 6px; border-radius: 6px; display: flex; align-items: center; gap: 12px; font-size: 13px; background: {{ request()->routeIs('admin.notification-types.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}; border-left: 3px solid {{ request()->routeIs('admin.notification-types.*') ? 'var(--accent-red)' : 'transparent' }}; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255, 59, 59, 0.08)'; this.style.borderLeft='3px solid var(--accent-red)';" onmouseout="this.style.background='{{ request()->routeIs('admin.notification-types.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}'; this.style.borderLeft='3px solid {{ request()->routeIs('admin.notification-types.*') ? 'var(--accent-red)' : 'transparent' }}';">
                    <i class='bx bxs-bell-ring' style="font-size: 16px; color: {{ request()->routeIs('admin.notification-types.*') ? 'var(--accent-red)' : 'var(--text-secondary)' }}; transition: color 0.2s ease;"></i>
                    <span>Notification Types</span>
                </a>

                <a href="{{ route('admin.notification-masters.index') }}" style="text-decoration: none; color: var(--text-primary); padding: 10px 12px; margin: 0 0 6px; border-radius: 6px; display: flex; align-items: center; gap: 12px; font-size: 13px; background: {{ request()->routeIs('admin.notification-masters.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}; border-left: 3px solid {{ request()->routeIs('admin.notification-masters.*') ? 'var(--accent-red)' : 'transparent' }}; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255, 59, 59, 0.08)'; this.style.borderLeft='3px solid var(--accent-red)';" onmouseout="this.style.background='{{ request()->routeIs('admin.notification-masters.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}'; this.style.borderLeft='3px solid {{ request()->routeIs('admin.notification-masters.*') ? 'var(--accent-red)' : 'transparent' }}';">
                    <i class='bx bxs-message-rounded-dots' style="font-size: 16px; color: {{ request()->routeIs('admin.notification-masters.*') ? 'var(--accent-red)' : 'var(--text-secondary)' }}; transition: color 0.2s ease;"></i>
                    <span>Notification Templates</span>
                </a>

                <a href="{{ route('admin.notification-messages.index') }}" style="text-decoration: none; color: var(--text-primary); padding: 10px 12px; margin: 0 0 6px; border-radius: 6px; display: flex; align-items: center; gap: 12px; font-size: 13px; background: {{ request()->routeIs('admin.notification-messages.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}; border-left: 3px solid {{ request()->routeIs('admin.notification-messages.*') ? 'var(--accent-red)' : 'transparent' }}; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255, 59, 59, 0.08)'; this.style.borderLeft='3px solid var(--accent-red)';" onmouseout="this.style.background='{{ request()->routeIs('admin.notification-messages.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}'; this.style.borderLeft='3px solid {{ request()->routeIs('admin.notification-messages.*') ? 'var(--accent-red)' : 'transparent' }}';">
                    <i class='bx bxs-megaphone' style="font-size: 16px; color: {{ request()->routeIs('admin.notification-messages.*') ? 'var(--accent-red)' : 'var(--text-secondary)' }}; transition: color 0.2s ease;"></i>
                    <span>Notification Messages</span>
                </a>

                <a href="{{ route('admin.goals.index') }}" style="text-decoration: none; color: var(--text-primary); padding: 10px 12px; margin: 0 0 6px; border-radius: 6px; display: flex; align-items: center; gap: 12px; font-size: 13px; background: {{ request()->routeIs('admin.goals.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}; border-left: 3px solid {{ request()->routeIs('admin.goals.*') ? 'var(--accent-red)' : 'transparent' }}; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255, 59, 59, 0.08)'; this.style.borderLeft='3px solid var(--accent-red)';" onmouseout="this.style.background='{{ request()->routeIs('admin.goals.*') ? 'rgba(255, 59, 59, 0.1)' : 'transparent' }}'; this.style.borderLeft='3px solid {{ request()->routeIs('admin.goals.*') ? 'var(--accent-red)' : 'transparent' }}';">
                    <i class='bx bxs-user-circle' style="font-size: 16px; color: {{ request()->routeIs('admin.goals.*') ? 'var(--accent-red)' : 'var(--text-secondary)' }}; transition: color 0.2s ease;"></i>
                    <span>Goals</span>
                </a>
                </div>

               
        @endif

        

       

    </nav>
</aside>
