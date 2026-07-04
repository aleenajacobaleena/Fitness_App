<header>
    <!-- Left: Dashboard Title (hidden on small screens) -->
    <div>
        <h1>Dashboard</h1>
        <small>Welcome back, {{ auth()->user()?->name }}</small>
    </div>

    <!-- Center: Search Bar -->
    <div class="search-bar-container">
        <div class="search-bar">
            <i class='bx bx-search'></i>
            <input type="text" placeholder="Search..." />
        </div>
    </div>

    <!-- Right: Profile Menu -->
    <div id="profileMenuWrapper">
        <button id="profileMenuButton" type="button" aria-expanded="false" aria-controls="profileMenuPanel">
            <div class="avatar-container">
                <img
                    src="{{ auth()->user()?->avatar_url ?? 'https://ui-avatars.com/api/?background=1a1a1a&color=ffffff&name=' . urlencode(auth()->user()?->name ?? 'Admin') }}"
                    alt="User Avatar"
                >
                <span class="avatar-status"></span>
            </div>
            <span>{{ auth()->user()?->name ?? 'Admin' }}</span>
            <i class='bx bx-chevron-down'></i>
        </button>

        <div id="profileMenuPanel">
            <a href="{{ route('admin.profile') }}">
                <i class='bx bx-user'></i>
                <span>My Profile</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">
                    <i class='bx bx-log-out'></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</header>
