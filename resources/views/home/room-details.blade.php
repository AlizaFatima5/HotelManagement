<!DOCTYPE html>
<html lang="en">
<head>
    <base href="/public">
    @include('home.css')

    <style>
        /* ---------------- Main Container ---------------- */
.container.my-4 {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 15px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
}

/* ---------------- Room Card ---------------- */
.room.card {
    border: none;
    border-radius: 12px;
    overflow: hidden;
    background-color: #ffffff;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.room.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
}

.room_img img {
    width: 100%;
    height: 300px;
    object-fit: cover;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
}

/* ---------------- Room Info ---------------- */
.room .card-body h3 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 10px;
    color: #222;
}

.room .card-body h4 {
    font-size: 1.1rem;
    margin-bottom: 8px;
    color: #555;
}

.room .card-body p {
    font-size: 0.95rem;
    color: #555;
    line-height: 1.6;
    margin-bottom: 15px;
}

.room .card-body hr {
    border-top: 1px solid #eee;
    margin: 15px 0;
}

.room .card-body ul {
    list-style: disc inside;
    padding-left: 15px;
}

.room .card-body li {
    font-size: 0.95rem;
    margin-bottom: 6px;
    color: #555;
}

/* ---------------- Final Price ---------------- */
.room .card-body h3:last-child {
    color: #28a745;
    font-weight: 700;
    font-size: 1.3rem;
}

/* ---------------- Booking Form Container ---------------- */
.col-md-4 {
    position: relative;
    z-index: 1;
}

.col-md-4 form {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.col-md-4 form:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

/* ---------------- Booking Form Header ---------------- */
.col-md-4 h3 {
    font-size: 1.4rem;
    font-weight: 600;
    margin-bottom: 20px;
    color: #222;
    text-align: center;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
}

/* ---------------- Form Fields ---------------- */
.col-md-4 form .mb-2 {
    margin-bottom: 18px;
}

.col-md-4 label {
    display: block;
    font-weight: 500;
    margin-bottom: 6px;
    color: #444;
}

.col-md-4 input[type="text"],
.col-md-4 input[type="email"],
.col-md-4 input[type="number"],
.col-md-4 input[type="date"],
.col-md-4 select {
    width: 100%;
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    box-sizing: border-box;
    background-color: #fafafa;
}

.col-md-4 input[type="text"]:focus,
.col-md-4 input[type="email"]:focus,
.col-md-4 input[type="number"]:focus,
.col-md-4 input[type="date"]:focus,
.col-md-4 select:focus {
    border-color: #28a745;
    outline: none;
    background-color: #fff;
    box-shadow: 0 0 10px rgba(40, 167, 69, 0.2);
}

/* ---------------- Submit Button ---------------- */
.col-md-4 input[type="submit"] {
    background-color: #28a745;
    color: #fff;
    padding: 12px 18px;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    transition: 0.3s ease;
    width: 100%;
}

.col-md-4 input[type="submit"]:hover {
    background-color: #218838;
}

/* ---------------- Alerts ---------------- */
.alert {
    padding: 10px 15px;
    border-radius: 8px;
    font-size: 0.95rem;
    margin-bottom: 15px;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
}

/* ---------------- Responsive ---------------- */
@media (max-width: 768px) {
    .room_img img {
        height: 250px;
    }
    .col-md-4 {
        margin-top: 30px;
    }
}

    </style>
</head>
<body class="main-layout">

<!-- loader -->
<div class="loader_bg">
    <div class="loader"><img src="images/loading.gif" alt="#"/></div>
</div>
<!-- end loader -->

<!-- header -->
<header>
    @include('home.header')
</header>

<style>
    label {
        display: inline-block;
        width: 150px;
    }
    input, select {
        width: 100%;
    }
</style>

<div class="container my-4">

    <div class="row">
        <!-- Room Details + Amenities -->
        <div class="col-md-8">
            <div class="room card shadow-sm mb-4">
                <div class="room_img">
                    <img style="height: 300px; width: 100%; object-fit: cover;" src="/room/{{ $data->image }}" alt="{{ $data->room_title }}">
                </div>
                <div class="card-body">
                    <h3>{{ $data->room_title }}</h3>
                    <p style="padding: 12px">{{ $data->desc }}</p>
                    <h4>Free WiFi: {{ $data->wifi }}</h4>
                    <h4>Room Type: {{ $data->room_type }}</h4>
                    <h3>Room Price: PKR {{ $data->price }}</h3>

                    <hr>
                    <h4>Selected Amenities:</h4>
                    @if($selectedAmenities->count() > 0)
                        <ul>
                            @foreach($selectedAmenities as $amenity)
                                <li>
                                    {{ $amenity->name }} - PKR {{ $amenity->pivot->amenity_price }}
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p>No amenities selected for this room.</p>
                    @endif

                    <hr>
                    <h3>
                        Final Price: PKR {{ $data->price + $selectedAmenities->sum('pivot.amenity_price') }}
                    </h3>
                </div>
            </div>
        </div>

        <!-- Booking Form -->
        <div class="col-md-4">
            @if(session()->has('message'))
                <div class="alert alert-success">{{ session()->get('message') }}</div>
            @endif

            @if($errors->any())
                <ul class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <h3>Book Room</h3>
            <form action="{{ route('room-booking', $data->id) }}" method="post">
                @csrf
                <div class="mb-2">
                    <label for="">Name</label>
                    <input type="text" name="name" @if(Auth::id()) value="{{ Auth::user()->name }}" @endif>
                </div>
                <div class="mb-2">
                    <label for="">Email</label>
                    <input type="email" name="email" @if(Auth::id()) value="{{ Auth::user()->email }}" @endif>
                </div>
                <div class="mb-2">
                    <label for="">Phone</label>
                    <input type="number" name="phone" @if(Auth::id()) value="{{ Auth::user()->phone }}" @endif>
                </div>
                <div class="mb-2">
                    <label for="">Start Date</label>
                    <input type="date" name="startdate">
                </div>
                <div class="mb-2">
                    <label for="">End Date</label>
                    <input type="date" name="enddate">
                </div>
                <div class="mt-3">
                    <input type="submit" value="Book Room" class="btn btn-primary w-100">
                </div>
            </form>
        </div>
    </div>
</div>

@include('home.footer')
@include('home.js')

</body>
</html>
