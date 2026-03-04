<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <style>
/* General Container */
.profile-container {
    max-width: 900px; /* full width but centered */
    margin: 40px auto;
    padding: 0 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
}

/* User Card */
.user-card {
    display: flex;
    align-items: center;
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    margin-bottom: 40px;
}

.user-card img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 20px;
    border: 3px solid #4CAF50;
}

.user-card h3 {
    margin: 0 0 5px 0;
    font-size: 1.6rem;
    color: #222;
}

.user-card p {
    margin: 3px 0;
    font-size: 1rem;
    color: #555;
}

/* Section Title */
.section-title {
    font-size: 1.8rem;
    margin-bottom: 20px;
    color: #4CAF50;
    border-left: 4px solid #4CAF50;
    padding-left: 10px;
}

/* Booking Card - Full Width */
.booking-grid {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.booking-card {
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s, box-shadow 0.3s;
}

.booking-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
}

.booking-card h3 {
    font-size: 1.4rem;
    margin-bottom: 15px;
    color: #333;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.booking-card .room-type {
    font-size: 0.9rem;
    color: #fff;
    background: #4CAF50;
    padding: 4px 12px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.booking-card p {
    margin: 10px 0;
    font-size: 1rem;
    color: #555;
    line-height: 1.5;
}

.booking-card ul.amenities-list {
    padding-left: 20px;
    list-style: none;
    margin: 5px 0;
}

.booking-card ul.amenities-list li {
    margin-bottom: 5px;
    font-size: 0.95rem;
    color: #444;
}

.booking-card ul.amenities-list li i {
    color: #4CAF50;
    margin-right: 5px;
}

/* Counter styling */
.counter {
    font-weight: bold;
    color: #222;
}

/* Booking Status */
.booking-status {
    padding: 5px 12px;
    border-radius: 12px;
    font-size: 0.95rem;
    font-weight: 600;
    text-transform: capitalize;
    color: #fff;
}

.status-approved {
    background-color: #4CAF50;
}

.status-pending {
    background-color: #FFC107;
}

.status-rejected {
    background-color: #F44336;
}

/* Invoice Button */
.invoice-section {
    margin-top: 20px;
}

.download-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    background: #4CAF50;
    color: #fff;
    padding: 10px 18px;
    border-radius: 10px;
    font-weight: 500;
    transition: background 0.3s;
}

.download-btn:hover {
    background: #45a049;
}

.download-btn i {
    font-size: 1rem;
}

/* Responsive */
@media (max-width: 768px) {
    .user-card {
        flex-direction: column;
        text-align: center;
    }

    .user-card img {
        margin-bottom: 15px;
    }
}


    </style>

    <div class="profile-container">

        <!-- User Info -->
        <div class="user-card">
            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}">
            @endif
            <div>
                <h3>{{ $user->name }}</h3>
                <p>{{ $user->email }}</p>
                @if($user->phone)
                    <p>Phone: {{ $user->phone }}</p>
                @endif
            </div>
        </div>

        <!-- Bookings -->
        <h2 class="section-title">My Bookings</h2>

        <div class="booking-grid">
            @forelse($bookings as $booking)
                <div class="booking-card">

                    <h3>{{ $booking->room->room_title }}
                        <span class="room-type">
                            <i class="fas fa-bed"></i> {{ ucfirst($booking->room->room_type) }}
                        </span>
                    </h3>

                    <p>{!! Str::limit($booking->room->desc, 150) !!}</p>

                    <p><b>Room Price:</b> PKR <span class="counter">{{ number_format($booking->room->price) }}</span></p>

                    <!-- Amenities -->
                    <p><b>Amenities:</b>
                        @if($booking->room && $booking->room->amenities->count() > 0)
                            <ul class="amenities-list">
                                @php $amenities_total = 0; @endphp
                                @foreach($booking->room->amenities as $amenity)
                                    <li><i class="fas fa-check-circle"></i>{{ $amenity->name }} - PKR {{ number_format($amenity->price) }}</li>
                                    @php $amenities_total += $amenity->price; @endphp
                                @endforeach
                            </ul>
                        @else
                            None
                            @php $amenities_total = 0; @endphp
                        @endif
                    </p>

                    <p><b>Total Payment:</b> PKR <span class="counter">{{ number_format($booking->room->price + $amenities_total) }}</span></p>

                    <!-- Status -->
                    @php
                        $status_class = match($booking->status) {
                            'approved' => 'status-approved',
                            'pending' => 'status-pending',
                            'rejected' => 'status-rejected',
                            default => 'status-pending'
                        };
                    @endphp
                    <p><b>Status:</b> 
                        <span class="booking-status {{ $status_class }}">{{ ucfirst($booking->status) }}</span>
                    </p>

                    <p><b>Booking Dates:</b> {{ \Carbon\Carbon::parse($booking->startdate)->format('d M Y') }} 
                        - {{ \Carbon\Carbon::parse($booking->enddate)->format('d M Y') }}</p>

                    <!-- Invoice Section -->
                    <div class="invoice-section">
                        {{-- <p class="invoice-title"><b>Download Invoice</b></p> --}}
                        <a href="{{ route('booking.invoice', $booking->id) }}" target="_blank" class="download-btn">
                            <i class="fas fa-file-invoice"></i>Download Invoice
                        </a>
                    </div>

                </div>
            @empty
                <p>No bookings found.</p>
            @endforelse
        </div>

    </div>

    <!-- FontAwesome for Icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

</x-app-layout>
