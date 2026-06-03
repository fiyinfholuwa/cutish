@extends('frontend.app')

@section('content')
<main>
    <!-- Dashboard Section -->
    <section id="dashboard" class="light-bg">
        <div class="container mx-auto px-4 sm:px-6">

            <!-- Page header -->
            <div class="border-b border-champagne mb-10 pb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4" style="border-color: #E8D5B7;">
                <div>
                    <span class="section-label" style="font-size:0.65rem; letter-spacing:0.18em; text-transform:uppercase; color:#C4A46B; font-weight:600; display:block; margin-bottom:0.5rem;">My Account</span>
                    <h2 class="text-3xl font-bold" style="letter-spacing:0.02em; color:#1C1917;">Welcome back, {{ Auth::user()->first_name }}</h2>
                </div>
                <button type="button" onclick="openBookingModal()" class="btn-primary flex-shrink-0">
                    <i class="fas fa-plus mr-2 text-xs"></i> Book Appointment
                </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">
                <!-- Sidebar -->
                @include('frontend.sidebar')

                <!-- Main Content -->
                <div class="lg:col-span-3">
                    
                    <!-- Appointments Tab -->
                    <div id="appointments-tab" class="dashboard-content">
                        <div class="dashboard-card">

                            <!-- Card header -->
                            <div class="flex items-center justify-between pb-5 mb-2" style="border-bottom: 1px solid #E8D5B7;">
                                <h3 class="font-bold text-lg" style="letter-spacing:0.02em; color:#1C1917;">My Appointments</h3>
                                <span class="text-xs text-gray-400" style="letter-spacing:0.08em; text-transform:uppercase;">
                                    {{ $appointments->count() }} total
                                </span>
                            </div>

                            <div id="appointments-list">
                                @if($appointments->count() > 0)
                                    @foreach($appointments as $appointment)
                                    <div class="booking-card">
                                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

                                            <div class="flex-1">
                                                <div class="flex items-center gap-3 mb-2">
                                                    <h4 class="font-bold" style="font-size:1rem; letter-spacing:0.01em; color:#1C1917;">
                                                        {{ $appointment->service->name ?? 'Service' }}
                                                    </h4>
                                                    <span class="booking-status status-{{ strtolower($appointment->status) }}">
                                                        {{ ucfirst($appointment->status) }}
                                                    </span>
                                                </div>
                                                <div class="flex flex-wrap gap-5 text-sm text-gray-500">
                                                    <span>
                                                        <i class="fas fa-calendar-alt mr-1.5" style="color:#C4A46B; font-size:0.7rem;"></i>
                                                        {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}
                                                    </span>
                                                    <span>
                                                        <i class="fas fa-clock mr-1.5" style="color:#C4A46B; font-size:0.7rem;"></i>
                                                        {{ $appointment->appointment_time }}
                                                    </span>
                                                    <span>
                                                        <i class="fas fa-map-marker-alt mr-1.5" style="color:#C4A46B; font-size:0.7rem;"></i>
                                                        {{ $appointment->location_type == 'home' ? 'At Home' : 'Event Venue' }}
                                                    </span>
                                                </div>
                                                @if($appointment->special_requests)
                                                    <p class="mt-2 text-sm text-gray-400 italic">{{ $appointment->special_requests }}</p>
                                                @endif
                                            </div>

                                            <div class="flex-shrink-0 text-right">
                                                <p class="text-xl font-bold" style="color:#C4A46B; letter-spacing:0.02em;">
                                                    ${{ number_format($appointment->price, 2) }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="py-16 text-center">
                                        <p style="font-size:0.68rem; letter-spacing:0.2em; text-transform:uppercase; color:#C4A46B; margin-bottom:1rem;">No bookings yet</p>
                                        <h4 class="text-xl font-bold mb-3" style="color:#1C1917;">Your Schedule Is Clear</h4>
                                        <p class="text-gray-400 text-sm mb-8">Book your first appointment and experience Cutish Hair at home.</p>
                                        <button type="button" onclick="openBookingModal()" class="btn-primary">
                                            Book Your First Appointment
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Modal -->
    <div id="booking-modal" class="modal" aria-hidden="true">
        <div class="modal-content relative bg-white max-w-2xl mx-auto my-8 sm:my-16 p-8 sm:p-10">
            <button type="button" onclick="closeBookingModal()" class="close-modal" aria-label="Close modal">
                &times;
            </button>

            <span style="font-size:0.65rem; letter-spacing:0.2em; text-transform:uppercase; color:#C4A46B; display:block; margin-bottom:0.75rem;">New Appointment</span>
            <h3 class="text-2xl font-bold mb-8" style="color:#1C1917; letter-spacing:0.02em;">Book a Service</h3>
            
            <form id="booking-form" action="{{ route('bookings.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="form-group">
                        <label for="service-select" class="form-label">Select Service *</label>
                        <select name="service_id" id="service-select" class="form-input" required>
                            <option value="">Choose a service</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}" 
                                        data-price="{{ $service->price }}"
                                        data-duration="{{ $service->duration }}">
                                    {{ $service->name }} (${{ number_format($service->price, 2) }}, {{ $service->duration }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="appointment-date" class="form-label">Appointment Date *</label>
                        <input type="date" name="appointment_date" id="appointment-date" 
                               class="form-input" min="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="form-group">
                        <label for="appointment-time" class="form-label">Preferred Time *</label>
                        <select name="appointment_time" id="appointment-time" class="form-input" required>
                            <option value="">Select time</option>
                            @php
                                $times = ['09:00', '10:30', '12:00', '13:30', '15:00', '16:30', '18:00'];
                            @endphp
                            @foreach($times as $time)
                                <option value="{{ $time }}">{{ \Carbon\Carbon::createFromFormat('H:i', $time)->format('h:i A') }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Location Type *</label>
                        <div class="flex flex-col sm:flex-row sm:space-x-4 mt-2 space-y-2 sm:space-y-0">
                            <label class="radio-option">
                                <input type="radio" name="location_type" value="home" checked>
                                <span>My Home</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="location_type" value="venue">
                                <span>Event Venue</span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="mb-6">
                    <label for="booking-address" class="form-label">Full Address *</label>
                    <input type="text" name="address" id="booking-address" 
                           class="form-input" 
                           value="{{ auth()->user()->address ?? '' }}"
                           placeholder="Enter your full address" required>
                </div>
                
                <div class="mb-8">
                    <label for="special-requests" class="form-label">Special Requests</label>
                    <textarea name="special_requests" id="special-requests" 
                              class="text-area" 
                              placeholder="Any specific details about your hair type, style preferences, or accessibility needs..."
                              rows="4"></textarea>
                </div>
                
                <div style="border: 1px solid #E8D5B7; padding: 1.5rem; margin-bottom: 1.5rem;">
                    <p style="font-size:0.65rem; letter-spacing:0.18em; text-transform:uppercase; color:#C4A46B; margin-bottom:1rem; font-weight:600;">Booking Summary</p>
                    <div id="booking-summary" class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Service</span>
                            <span id="summary-service" class="font-medium text-gray-700">—</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Date</span>
                            <span id="summary-date" class="font-medium text-gray-700">—</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Time</span>
                            <span id="summary-time" class="font-medium text-gray-700">—</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Duration</span>
                            <span id="summary-duration" class="font-medium text-gray-700">—</span>
                        </div>
                        <div class="flex justify-between pt-3" style="border-top: 1px solid #E8D5B7;">
                            <span class="font-semibold text-sm" style="color:#1C1917;">Total</span>
                            <span id="summary-price" class="font-bold text-lg" style="color:#C4A46B;">$0.00</span>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn-primary w-full">
                    <i class="fas fa-calendar-check mr-2"></i> Confirm Booking
                </button>
            </form>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="success-modal" class="modal" aria-hidden="true">
        <div class="modal-content relative bg-white max-w-md mx-auto my-16 p-10 text-center">
            <div style="width:48px; height:48px; border:1px solid #C4A46B; display:flex; align-items:center; justify:center; margin:0 auto 1.5rem;">
                <i class="fas fa-check" style="color:#C4A46B;"></i>
            </div>
            <span style="font-size:0.65rem; letter-spacing:0.2em; text-transform:uppercase; color:#C4A46B; display:block; margin-bottom:0.75rem;">Confirmed</span>
            <h3 class="text-2xl font-bold mb-3" style="color:#1C1917;">Appointment Booked</h3>
            <p id="success-message" class="mb-8 text-gray-400 text-sm">Your appointment has been successfully scheduled.</p>
            <button type="button" onclick="closeSuccessModal()" class="btn-primary">Close</button>
        </div>
    </div>
</main>

<style>
    :root { --gold: #C4A46B; --dark: #1C1917; --champagne: #E8D5B7; --light: #F5F2EE; }

    .gold-bg { background-color: var(--gold); }
    .gold-text { color: var(--gold); }
    .dark-text { color: var(--dark); }
    .light-bg { background-color: var(--light); }

    #dashboard { padding-top: 130px; padding-bottom: 4rem; }

    .btn-primary {
        background: var(--gold);
        color: var(--dark);
        font-weight: 600;
        padding: 0.85rem 2rem;
        border-radius: 2px;
        border: none;
        font-size: 0.75rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease, transform 0.2s ease;
        cursor: pointer;
    }
    .btn-primary:hover { background: #B8965E; transform: translateY(-1px); }
    .btn-primary:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

    /* Dashboard layout */
    .dashboard-card {
        background: white;
        border: 1px solid var(--champagne);
        padding: 2rem;
    }

    /* Individual appointment row */
    .booking-card {
        padding: 1.5rem 0;
        border-top: 1px solid var(--champagne);
        background: transparent;
    }
    .booking-card:last-child { border-bottom: 1px solid var(--champagne); }

    /* Status pills → refined tags */
    .booking-status {
        font-size: 0.65rem;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        padding: 0.3rem 0.7rem;
        display: inline-block;
    }
    .status-confirmed { background: rgba(34,197,94,0.08); color: #166534; }
    .status-pending   { background: rgba(196,164,107,0.12); color: #92400e; }
    .status-cancelled { background: rgba(239,68,68,0.08); color: #991b1b; }
    .status-completed { background: rgba(28,25,23,0.06); color: var(--dark); }

    /* Modal */
    .modal {
        display: none;
        align-items: flex-start;
        justify-content: center;
        padding: 1rem;
        position: fixed;
        inset: 0;
        z-index: 50;
        background: rgba(28,25,23,0.6);
        backdrop-filter: blur(4px);
        overflow-y: auto;
    }
    .modal.active { display: flex; }
    .modal-content {
        width: 100%;
        animation: slideUp 0.3s ease;
    }
    @keyframes slideUp {
        from { transform: translateY(30px); opacity: 0; }
        to   { transform: translateY(0);    opacity: 1; }
    }

    .close-modal {
        position: absolute;
        top: 1.25rem;
        right: 1.25rem;
        font-size: 1.25rem;
        cursor: pointer;
        color: var(--dark);
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        border: none;
        transition: color 0.2s ease;
    }
    .close-modal:hover { color: var(--gold); }

    /* Forms */
    .form-group { margin-bottom: 1.25rem; }
    .form-label {
        display: block;
        margin-bottom: 0.4rem;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #6b7280;
    }
    .form-input, .text-area, .select-input {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 1px solid #e5e7eb;
        border-radius: 0;
        font-size: 0.95rem;
        font-family: inherit;
        background: white;
        transition: border-color 0.2s ease;
    }
    .form-input:focus, .text-area:focus, .select-input:focus {
        outline: none;
        border-color: var(--gold);
        box-shadow: none;
    }
    .text-area { resize: vertical; min-height: 110px; }

    .radio-option {
        display: flex;
        align-items: center;
        cursor: pointer;
        padding: 0.4rem 0;
        gap: 0.5rem;
        font-size: 0.9rem;
    }
    .radio-option input { width: 16px; height: 16px; accent-color: var(--gold); }
</style>

<script>
    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    
    // Modal state management
    let activeModal = null;
    let isModalOpen = false;
    
    // Modal functions
    function openBookingModal() {
        if (isModalOpen) return; // Prevent multiple modals
        
        const modal = document.getElementById('booking-modal');
        if (!modal) return;
        
        // Reset form if needed
        const form = document.getElementById('booking-form');
        if (form) {
            form.reset();
            updateBookingSummary(); // Reset summary
        }
        
        modal.classList.add('active');
        activeModal = modal;
        isModalOpen = true;
        document.body.style.overflow = 'hidden';
        document.documentElement.style.overflow = 'hidden';
    }
    
    function closeBookingModal() {
        if (activeModal) {
            activeModal.classList.remove('active');
        }
        const modal = document.getElementById('booking-modal');
        if (modal) {
            modal.classList.remove('active');
        }
        activeModal = null;
        isModalOpen = false;
        document.body.style.overflow = 'auto';
        document.documentElement.style.overflow = 'auto';
    }
    
    function openSuccessModal(message) {
        if (isModalOpen) return;
        
        const modal = document.getElementById('success-modal');
        if (!modal) return;
        
        if (message) {
            const messageElement = document.getElementById('success-message');
            if (messageElement) {
                messageElement.textContent = message;
            }
        }
        
        modal.classList.add('active');
        activeModal = modal;
        isModalOpen = true;
        document.body.style.overflow = 'hidden';
        document.documentElement.style.overflow = 'hidden';
    }
    
    function closeSuccessModal() {
        if (activeModal) {
            activeModal.classList.remove('active');
        }
        const modal = document.getElementById('success-modal');
        if (modal) {
            modal.classList.remove('active');
        }
        activeModal = null;
        isModalOpen = false;
        document.body.style.overflow = 'auto';
        document.documentElement.style.overflow = 'auto';
    }
    
    // Update booking summary
    function updateBookingSummary() {
        const serviceSelect = document.getElementById('service-select');
        const dateInput = document.getElementById('appointment-date');
        const timeSelect = document.getElementById('appointment-time');
        
        if (!serviceSelect || !dateInput || !timeSelect) return;
        
        const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
        const serviceName = selectedOption.text.split('(')[0].trim();
        const servicePrice = selectedOption.getAttribute('data-price') || '0';
        const serviceDuration = selectedOption.getAttribute('data-duration') || '-';
        
        const summaryService = document.getElementById('summary-service');
        const summaryPrice = document.getElementById('summary-price');
        const summaryDuration = document.getElementById('summary-duration');
        const summaryDate = document.getElementById('summary-date');
        const summaryTime = document.getElementById('summary-time');
        
        if (summaryService) summaryService.textContent = serviceName;
        if (summaryPrice) summaryPrice.textContent = '$' + parseFloat(servicePrice).toFixed(2);
        if (summaryDuration) summaryDuration.textContent = serviceDuration;
        
        if (dateInput.value) {
            const date = new Date(dateInput.value);
            if (summaryDate) {
                summaryDate.textContent = date.toLocaleDateString('en-US', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
            }
        }
        
        if (timeSelect.value) {
            const [hours, minutes] = timeSelect.value.split(':');
            const time = new Date();
            time.setHours(hours);
            time.setMinutes(minutes);
            if (summaryTime) {
                summaryTime.textContent = time.toLocaleTimeString('en-US', {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                });
            }
        }
    }
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Ensure all modals are closed on page load
        closeBookingModal();
        closeSuccessModal();
        
        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        const dateInput = document.getElementById('appointment-date');
        if (dateInput) {
            dateInput.min = today;
            dateInput.value = today;
        }
        
        // Update summary on input changes
        const serviceSelect = document.getElementById('service-select');
        const timeSelect = document.getElementById('appointment-time');
        
        if (serviceSelect) {
            serviceSelect.addEventListener('change', updateBookingSummary);
        }
        if (dateInput) {
            dateInput.addEventListener('change', updateBookingSummary);
        }
        if (timeSelect) {
            timeSelect.addEventListener('change', updateBookingSummary);
        }
        
        // Initial summary update
        updateBookingSummary();
        
        // Form submission handler
        const bookingForm = document.getElementById('booking-form');
        if (bookingForm) {
            bookingForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const submitBtn = this.querySelector('button[type="submit"]');
                if (!submitBtn) return;
                
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';
                submitBtn.disabled = true;
                
                try {
                    const formData = new FormData(this);
                    const response = await fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        closeBookingModal();
                        openSuccessModal(data.message || 'Your appointment has been successfully scheduled.');
                        setTimeout(() => {
            window.location.href = data.approval_url;
        }, 3000);

                    } else {
                        alert('Error: ' + (data.message || 'Something went wrong. Please try again.'));
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('An error occurred. Please check your connection and try again.');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            });
        }
        
        // Close modals when clicking outside
        document.addEventListener('click', function(e) {
            if (isModalOpen && activeModal && e.target === activeModal) {
                if (activeModal.id === 'booking-modal') closeBookingModal();
                if (activeModal.id === 'success-modal') closeSuccessModal();
            }
        });
        
        // Close modals with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && isModalOpen) {
                if (activeModal && activeModal.id === 'booking-modal') closeBookingModal();
                if (activeModal && activeModal.id === 'success-modal') closeSuccessModal();
            }
        });
        
        // Prevent form submission on enter key in inputs
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.target.tagName === 'INPUT' && !e.target.type === 'submit') {
                e.preventDefault();
            }
        });
    });
    
    // Clean up event listeners on page unload
    window.addEventListener('beforeunload', function() {
        closeBookingModal();
        closeSuccessModal();
    });
    
    function rescheduleAppointment(appointmentId) {
        if (confirm('Are you sure you want to reschedule this appointment?')) {
            // In a real implementation, this would open a rescheduling interface
            alert('Rescheduling functionality for appointment #' + appointmentId + ' would open here.');
        }
    }

    function cancelAppointment(appointmentId) {
        if (!confirm('Are you sure you want to cancel this appointment? This action cannot be undone.')) {
            return;
        }

        const cancelUrl = "{{ route('bookings.cancel', ['id' => ':id']) }}".replace(':id', appointmentId);

        fetch(cancelUrl, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                alert('Appointment cancelled successfully');
            } else {
                alert('Error: ' + (data.message || 'Failed to cancel appointment'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }
</script>
@endsection