<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $booking->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #333; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; border-radius: 10px; }
        h1 { font-size: 24px; margin-bottom: 20px; }
        table { width: 100%; line-height: 1.6; text-align: left; border-collapse: collapse; }
        table td, table th { padding: 8px; border: 1px solid #ddd; }
        .total { font-weight: bold; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <h1>Booking Invoice #{{ $booking->id }}</h1>
        <p><b>Customer:</b> {{ $booking->name }}</p>
        <p><b>Email:</b> {{ $booking->email }}</p>
        @if($booking->phone)
        <p><b>Phone:</b> {{ $booking->phone }}</p>
        @endif

        <h3>Room Details</h3>
        <p><b>Room:</b> {{ $booking->room->room_title }}</p>
        <p><b>Price:</b> PKR {{ number_format($booking->room->price) }}</p>

        <h3>Amenities</h3>
        @php $amenities_total = 0; @endphp
        @if($booking->room && $booking->room->amenities->count() > 0)
            <ul>
                @foreach($booking->room->amenities as $amenity)
                    <li>{{ $amenity->name }} - PKR {{ number_format($amenity->price) }}</li>
                    @php $amenities_total += $amenity->price; @endphp
                @endforeach
            </ul>
        @else
            <p>None</p>
        @endif

        <h3>Total Payment</h3>
        <p class="total">PKR {{ number_format($booking->room->price + $amenities_total) }}</p>

        <p><b>Status:</b> {{ ucfirst($booking->status) }}</p>
        <p><b>Booking Dates:</b> {{ \Carbon\Carbon::parse($booking->startdate)->format('d M Y') }} 
        - {{ \Carbon\Carbon::parse($booking->enddate)->format('d M Y') }}</p>
    </div>
</body>
</html>
