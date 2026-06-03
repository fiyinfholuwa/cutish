



@extends('frontend.app')

@section('content')
<main>
    <!-- Dashboard Section -->
    <section id="dashboard" class="light-bg">
        <div class="container mx-auto px-4 sm:px-6">

            <!-- Page header -->
            <div class="border-b mb-10 pb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4" style="border-color: #E8D5B7;">
                <div>
                    <span style="font-size:0.65rem; letter-spacing:0.18em; text-transform:uppercase; color:#C4A46B; font-weight:600; display:block; margin-bottom:0.5rem;">Admin Portal</span>
                    <h2 class="text-3xl font-bold" style="letter-spacing:0.02em; color:#1C1917;">Dashboard</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">
                <!-- Sidebar -->
                @include('frontend.sidebar')
                <!-- Main Content -->
                <div class="lg:col-span-3">

                    
<style>
    :root { --gold: #C4A46B; --dark: #1C1917; --champagne: #E8D5B7; --light: #F5F2EE; }

    #dashboard { padding-top: 130px; padding-bottom: 4rem; }

    /* Stat cards */
    .admin-stat {
        background: white;
        border: 1px solid var(--champagne);
        border-top: 2px solid var(--gold);
        padding: 1.5rem;
    }
    .admin-stat-label {
        font-size: 0.65rem;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #9ca3af;
        margin-bottom: 0.75rem;
        font-weight: 500;
    }
    .admin-stat-value {
        font-size: 2.25rem;
        font-weight: 700;
        color: var(--dark);
        line-height: 1;
        letter-spacing: -0.02em;
    }
    .admin-stat-sub {
        font-size: 0.72rem;
        color: #9ca3af;
        margin-top: 0.5rem;
    }

    /* Table */
    .admin-table { width: 100%; border-collapse: collapse; }
    .admin-table th {
        font-size: 0.65rem;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: #9ca3af;
        font-weight: 600;
        padding: 0.75rem 1rem;
        text-align: left;
        border-bottom: 1px solid var(--champagne);
        background: var(--light);
    }
    .admin-table td {
        padding: 1rem;
        font-size: 0.9rem;
        color: var(--dark);
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }
    .admin-table tr:hover td { background: #fafaf8; }

    /* Status / location chips */
    .chip {
        display: inline-block;
        font-size: 0.6rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        padding: 0.25rem 0.6rem;
    }
    .chip-pending   { background: rgba(196,164,107,0.12); color: #92400e; }
    .chip-confirmed { background: rgba(28,25,23,0.06);    color: var(--dark); }
    .chip-completed { background: rgba(34,197,94,0.08);   color: #166534; }
    .chip-cancelled { background: rgba(239,68,68,0.08);   color: #991b1b; }
    .chip-home      { background: rgba(196,164,107,0.1);  color: #92400e; }
    .chip-venue     { background: rgba(28,25,23,0.06);    color: var(--dark); }

    /* Section panel */
    .admin-panel { background: white; border: 1px solid var(--champagne); }
    .admin-panel-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--champagne);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .admin-panel-title {
        font-size: 0.9rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        color: var(--dark);
    }
</style>

<!-- Stat Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="admin-stat">
        <p class="admin-stat-label">Total</p>
        <p class="admin-stat-value">{{ $stats['total'] }}</p>
        <p class="admin-stat-sub">Appointments</p>
    </div>
    <div class="admin-stat">
        <p class="admin-stat-label">Pending</p>
        <p class="admin-stat-value">{{ $stats['pending'] }}</p>
        <p class="admin-stat-sub">Awaiting confirmation</p>
    </div>
    <div class="admin-stat">
        <p class="admin-stat-label">Confirmed</p>
        <p class="admin-stat-value">{{ $stats['confirmed'] }}</p>
        <p class="admin-stat-sub">Scheduled</p>
    </div>
    <div class="admin-stat">
        <p class="admin-stat-label">Completed</p>
        <p class="admin-stat-value">{{ $stats['completed'] }}</p>
        <p class="admin-stat-sub">Delivered</p>
    </div>
</div>

<!-- Recent Bookings -->
<div class="admin-panel">
    <div class="admin-panel-header">
        <span class="admin-panel-title">Recent Bookings</span>
        <a href="{{ route('admin.appointments.index') }}" style="font-size:0.65rem; letter-spacing:0.12em; text-transform:uppercase; color:#C4A46B; font-weight:600;">View All &rarr;</a>
    </div>
    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Service</th>
                    <th>Date & Time</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentBookings as $booking)
                <tr>
                    <td class="text-gray-400 text-xs">#{{ $booking->id }}</td>
                    <td class="font-medium">{{ $booking->service->name ?? 'N/A' }}</td>
                    <td>
                        <span>{{ $booking->appointment_date }}</span><br>
                        <span class="text-gray-400 text-xs">{{ $booking->appointment_time }}</span>
                    </td>
                    <td>
                        <span class="chip {{ $booking->location_type == 'home' ? 'chip-home' : 'chip-venue' }}">
                            {{ ucfirst($booking->location_type) }}
                        </span>
                    </td>
                    <td>
                        <span class="chip chip-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                    </td>
                    <td class="font-bold" style="color:#C4A46B;">${{ $booking->price }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>


                    
                </div>
            </div>
        </div>
    </section>
</main>


@endsection