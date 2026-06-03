    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="lg:col-span-1">
    <!-- Desktop Sidebar -->
    <div class="dashboard-sidebar hidden lg:block" style="background:white; border:1px solid #E8D5B7; padding:2rem;">
        <div class="mb-8 pb-6" style="border-bottom:1px solid #E8D5B7;">
            <div style="width:44px; height:44px; background:#1C1917; display:flex; align-items:center; justify-content:center; margin-bottom:1rem;">
                <span style="color:#C4A46B; font-size:1rem; font-weight:700; letter-spacing:0.05em;">
                    {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}{{ strtoupper(substr(Auth::user()->last_name ?? '', 0, 1)) }}
                </span>
            </div>
            <h4 class="font-bold" style="font-size:1rem; letter-spacing:0.01em; color:#1C1917;">{{ Auth::user()->first_name }} {{ Auth::user()->last_name ?? '' }}</h4>
            <p style="font-size:0.68rem; letter-spacing:0.1em; text-transform:uppercase; color:#9ca3af; margin-top:0.2rem;">
                {{ Auth::user()->user_type === 'admin' ? 'Administrator' : 'Member' }}
            </p>
        </div>
        
        @if (Auth::user()->user_type ==='admin')
<div class="space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="dashboard-tab {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt mr-3"></i> Dashboard
            </a>
            <a href="{{ route('admin.appointments.index') }}" class="dashboard-tab {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">
                <i class="fas fa-receipt mr-3"></i>Appointments
            </a>
            <a href="{{ route('admin.services.index') }}" class="dashboard-tab {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                                <i class="fas fa-concierge-bell w-6 mr-3"></i>
                Manage Services
            </a>
            <a href="{{ route('admin.payments.index') }}" class="dashboard-tab {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                                <i class="fas fa-credit-card w-6 mr-3"></i>
Payment History
            </a>

            <a href="{{ route('admin.users.index') }}" class="dashboard-tab {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                <i class="fas fa-users w-6 mr-3"></i>
Manage Users
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="dashboard-tab {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                                <i class="fas fa-star w-6 mr-3"></i>
                                <span>Manage Testimonials</span>
            </a>
            <a href="{{ route('admin.gallery') }}" class="dashboard-tab {{ request()->routeIs('admin.gallery') ? 'active' : '' }}">
                                <i class="fas fa-star w-6 mr-3"></i>
                                <span>Manage Gallery</span>
            </a>


            <a href="{{ route('admin.profile') }}" class="dashboard-tab {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                <i class="fas fa-user-cog mr-3"></i> Profile Settings
            </a>
            <a href="{{ route('logout') }}" id="logout-btn" class="dashboard-tab text-red-600 hover:text-red-700">
                <i class="fas fa-sign-out-alt mr-3"></i> Logout
            </a>
        </div>
        @else
           <div class="space-y-1">
            <a href="{{ route('dashboard') }}" class="dashboard-tab {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt mr-3"></i> My Appointments
            </a>
            <a href="{{ route('payment') }}" class="dashboard-tab {{ request()->routeIs('payment') ? 'active' : '' }}">
                <i class="fas fa-receipt mr-3"></i> Payment History
            </a>
            <a href="{{ route('user.profile') }}" class="dashboard-tab {{ request()->routeIs('user.profile') ? 'active' : '' }}">
                <i class="fas fa-user-cog mr-3"></i> Profile Settings
            </a>
            <a href="{{ route('logout') }}" id="logout-btn" class="dashboard-tab text-red-600 hover:text-red-700">
                <i class="fas fa-sign-out-alt mr-3"></i> Logout
            </a>
        </div> 
        @endif
    </div>

    <!-- Mobile Navigation -->
    <div class="lg:hidden mb-6">
        <!-- User Info (Mobile) -->
        <div class="mb-4 p-4 flex items-center gap-3" style="background:white; border:1px solid #E8D5B7;">
            <div style="width:36px; height:36px; background:#1C1917; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <span style="color:#C4A46B; font-size:0.8rem; font-weight:700;">
                    {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}{{ strtoupper(substr(Auth::user()->last_name ?? '', 0, 1)) }}
                </span>
            </div>
            <div>
                <h4 class="font-bold text-sm" style="color:#1C1917;">{{ Auth::user()->first_name }}</h4>
                <p style="font-size:0.62rem; letter-spacing:0.08em; text-transform:uppercase; color:#9ca3af;">
                    {{ Auth::user()->user_type === 'admin' ? 'Administrator' : 'Member' }}
                </p>
            </div>
        </div>

@if (Auth::user()->user_type == 'admin')


<div class="overflow-x-auto hide-scrollbar">
    <div class="flex space-x-2 pb-2">

        <a href="{{ route('admin.dashboard') }}" 
           class="mobile-nav-tab {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-calendar-alt text-lg mb-1"></i>
            <span class="text-xs whitespace-nowrap">Dashboard</span>
        </a>

        <a href="{{ route('admin.appointments.index') }}" 
           class="mobile-nav-tab {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">
            <i class="fas fa-receipt text-lg mb-1"></i>
            <span class="text-xs whitespace-nowrap">Appointments</span>
        </a>

        <a href="{{ route('admin.services.index') }}" 
           class="mobile-nav-tab {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
            <i class="fas fa-concierge-bell text-lg mb-1"></i>
            <span class="text-xs whitespace-nowrap">Services</span>
        </a>

        <a href="{{ route('admin.payments.index') }}" 
           class="mobile-nav-tab {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
            <i class="fas fa-credit-card text-lg mb-1"></i>
            <span class="text-xs whitespace-nowrap">Payments</span>
        </a>

        <a href="{{ route('admin.users.index') }}" 
           class="mobile-nav-tab {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="fas fa-users text-lg mb-1"></i>
            <span class="text-xs whitespace-nowrap">Users</span>
        </a>

        <a href="{{ route('admin.testimonials.index') }}" 
           class="mobile-nav-tab {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
            <i class="fas fa-star text-lg mb-1"></i>
            <span class="text-xs whitespace-nowrap">Testimonials</span>
        </a>

        <a href="{{ route('admin.profile') }}" 
           class="mobile-nav-tab {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
            <i class="fas fa-user-cog text-lg mb-1"></i>
            <span class="text-xs whitespace-nowrap">Profile</span>
        </a>

        <a href="{{ route('logout') }}" 
           id="logout-btn-mobile" 
           class="mobile-nav-tab mobile-nav-logout">
            <i class="fas fa-sign-out-alt text-lg mb-1"></i>
            <span class="text-xs whitespace-nowrap">Logout</span>
        </a>

    </div>
</div>


@else

<div class="overflow-x-auto hide-scrollbar">
            <div class="flex space-x-2 pb-2">
                <a href="{{ route('dashboard') }}" 
                   class="mobile-nav-tab {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt text-lg mb-1"></i>
                    <span class="text-xs whitespace-nowrap">Appointments</span>
                </a>
                <a href="{{ route('payment') }}" 
                   class="mobile-nav-tab {{ request()->routeIs('payment') ? 'active' : '' }}">
                    <i class="fas fa-receipt text-lg mb-1"></i>
                    <span class="text-xs whitespace-nowrap">Payments</span>
                </a>
                <a href="{{ route('user.profile') }}" 
                   class="mobile-nav-tab {{ request()->routeIs('user.profile') ? 'active' : '' }}">
                    <i class="fas fa-user-cog text-lg mb-1"></i>
                    <span class="text-xs whitespace-nowrap">Profile</span>
                </a>
                <a href="{{ route('logout') }}" 
                   id="logout-btn-mobile" 
                   class="mobile-nav-tab mobile-nav-logout">
                    <i class="fas fa-sign-out-alt text-lg mb-1"></i>
                    <span class="text-xs whitespace-nowrap">Logout</span>
                </a>
            </div>
        </div>
@endif
        <!-- Horizontal Scroll Menu -->
        
    </div>
</div>

<style>
    :root { --gold: #C4A46B; --dark: #1C1917; --champagne: #E8D5B7; --light: #F5F2EE; }

    .hide-scrollbar::-webkit-scrollbar { display: none; }
    .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    /* Desktop sidebar tabs */
    .dashboard-tab {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 0.875rem;
        font-size: 0.75rem;
        font-weight: 500;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #6b7280;
        text-decoration: none;
        border-left: 2px solid transparent;
        transition: color 0.2s ease, border-color 0.2s ease, background 0.2s ease;
        margin-bottom: 0.125rem;
    }
    .dashboard-tab:hover {
        color: var(--dark);
        background: var(--light);
    }
    .dashboard-tab.active {
        color: var(--gold);
        border-left-color: var(--gold);
        background: rgba(196,164,107,0.06);
        font-weight: 600;
    }
    .dashboard-tab i { width: 14px; font-size: 0.7rem; }
    .dashboard-tab.text-red-600 { color: #dc2626; }
    .dashboard-tab.text-red-600:hover { background: #fef2f2; color: #991b1b; }

    /* Mobile nav tabs */
    .mobile-nav-tab {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 0.75rem 1rem;
        background: white;
        border: 1px solid var(--champagne);
        min-width: 80px;
        text-decoration: none;
        color: #9ca3af;
        transition: color 0.2s ease, border-color 0.2s ease, background 0.2s ease;
        gap: 0.25rem;
    }
    .mobile-nav-tab:hover { border-color: var(--gold); color: var(--dark); }
    .mobile-nav-tab.active {
        background: var(--dark);
        border-color: var(--dark);
        color: var(--gold);
    }
    .mobile-nav-tab.mobile-nav-logout { color: #dc2626; border-color: #fee2e2; }
    .mobile-nav-tab.mobile-nav-logout:hover { background: #fef2f2; }
    .mobile-nav-tab i { font-size: 1rem; }

    /* Shared */
    .gold-bg { background-color: var(--gold); }
    .dashboard-card { background: white; border: 1px solid var(--champagne); }
    .dashboard-sidebar { padding: 2rem; }
</style>