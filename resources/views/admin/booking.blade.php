<!DOCTYPE html>
<html>
<head>
    @include('admin.css')
    <style>
    /* Container for table */
    .table-container {
        margin: 20px auto;
        width: 98%; /* wider table */
        overflow-x: auto;
        font-family: Arial, sans-serif;
    }

    /* Table styling */
    table.booking-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1000px; /* make it wider */
        table-layout: fixed; /* ensures width distribution */
    }

    table.booking-table th, table.booking-table td {
        border: 1px solid #ccc;
        padding: 6px 10px; /* reduced padding for less height */
        text-align: center;
        vertical-align: middle;
        word-wrap: break-word;
    }

    table.booking-table th {
        background-color: #3498db;
        color: #fff;
        font-weight: bold;
        font-size: 14px;
    }

    table.booking-table tr:nth-child(even) {
        /* background-color: #b2cfeb; */
    }

    table.booking-table tr:hover {
        background-color: #a5d2d8;
    }

    /* Image styling */
    table.booking-table img {
        height: 60px; /* smaller height */
        width: auto;
        border-radius: 5px;
    }

    /* Buttons */
    .btn {
        padding: 3px 8px; /* smaller buttons */
        margin: 2px;
        border-radius: 5px;
        color: #fff;
        text-decoration: none;
        display: inline-block;
        font-size: 0.8rem;
    }

    .btn-danger { background-color: #e74c3c; }
    .btn-success { background-color: #2ecc71; }
    .btn-warning { background-color: #f39c12; color: #fff; }

    /* Price column styling */
    .price-column {
        text-align: left;
        line-height: 1.2; /* reduce spacing */
        font-size: 13px;
    }

    .price-column strong {
        color: #e74c3c;
    }

    /* Responsive: scroll table on small screens */
    @media screen and (max-width: 768px) {
        table.booking-table {
            display: block;
            overflow-x: auto;
        }
    }
</style>

</head>

<body>
<header class="header">   
    @include('admin.header')
</header>
@include('admin.sidebar')

<div class="page-content">
    <div class="table-container">
        <table class="booking-table">
            <thead>
                <tr>
                    <th>Room ID</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Arrival Date</th>
                    <th>Departure Date</th>
                    <th>Status</th>
                    <th>Room Title</th>
                    <th>Pricing</th>
                    <th>Image</th>
                    <th>Delete</th>
                    <th>Status Update</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $booking)
                <tr>
                    <td>{{$booking->room_id}}</td>
                    <td>{{$booking->name}}</td>
                    <td>{{$booking->email}}</td>
                    <td>{{$booking->startdate}}</td>
                    <td>{{$booking->enddate}}</td>
                    <td>
                        @if($booking->status=="Approved")
                            <span style="color: skyblue">Approved</span>
                        @elseif($booking->status=="waiting")
                            <span style="color: orange">Waiting</span>
                        @else
                            <span style="color: red">Rejected</span>
                        @endif
                    </td>
                    <td>{{$booking->room->room_title}}</td>
                    {{-- <td class="price-column">
                        Room: PKR {{$booking->room->price}}<br>
                        Amenities: PKR {{$booking->amenities_total}}<br>
                        <strong>Final: PKR {{$booking->final_total}}</strong>
                    </td> --}}
                    <td class="price-column">
    Room: PKR {{$booking->price}}<br>
    Amenities: PKR {{$booking->amenities_total}}<br>
    <strong>Final: PKR {{$booking->final_total}}</strong>
</td>

                    <td><img src="/room/{{$booking->room->image}}" alt="{{$booking->room->room_title}}"></td>
                    <td>
                        <a onclick="return confirm('Are you sure to delete this?')" 
                           href="{{ url('delete_booking', $booking->id) }}" 
                           class="btn btn-danger">Delete</a>
                    </td>
                    <td>
                        <a class="btn btn-success" href="{{url('approve_book',$booking->id)}}">Approve</a>
                        <a class="btn btn-warning" href="{{url('reject_book',$booking->id)}}">Reject</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@include('admin.js')
</body>
</html>
