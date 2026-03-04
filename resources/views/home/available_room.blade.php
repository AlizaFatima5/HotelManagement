<head>
    <base href="/public">
    @include('home.css')

    <style>
        body { background: #f6f7fb; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        /* Room Card */
        .room.card {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            transition: all 0.3s ease;
            background: #ffffff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .room.card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(0,0,0,0.15);
        }

        .room_img img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: all 0.3s ease;
        }

        .room_img img:hover { transform: scale(1.06); }

        .row.g-4 { row-gap: 40px !important; }
        .card-body { padding: 1.3rem; }
        .card-title { font-size: 1.28rem; font-weight: 600; margin-bottom: 10px; color: #222; }
        .card-text { font-size: 0.96rem; line-height: 1.5; color: #555; margin-bottom: 15px; }
        .room-price { font-weight: 700; color: #1ca350; font-size: 1.05rem; }

        .form-check-input { cursor: pointer; border-color: #999; }
        .form-check-input:checked { background-color: #007bff; border-color: #007bff; }

        /* Amenities Section */
        .amenities-selection {
            background: #f7f9fc;
            padding: 25px;
            border-radius: 12px;
            margin-top: 30px;
        }

        .amenities-selection h4 { font-size: 1.4rem; font-weight: 600; color: #333; margin-bottom: 20px; }
        .amenities-selection .row.g-3 > div { margin-bottom: 12px; }

        .amenities-selection .form-check {
            background: #ffffff;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid #e6e6e6;
            box-shadow: 0px 1px 3px rgba(0,0,0,0.05);
            transition: 0.3s ease;
        }

        .amenities-selection .form-check:hover {
            background: #fefefe;
            border-color: #dcdcdc;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.08);
        }

        .amenities-selection .form-check-input { width: 18px; height: 18px; cursor: pointer; }
        .amenities-selection .form-check-label { font-size: 0.95rem; color: #444; margin-left: 6px; }

        #grand-total { color: #28a745; font-weight: 700; font-size: 1.2rem; }

        .amenities-selection button.btn-success {
            padding: 8px 18px;
            font-size: 1rem;
            border-radius: 8px;
            transition: 0.3s ease;
        }

        .amenities-selection button.btn-success:hover { background-color: #1f8d3a; }
    </style>
</head>

@include('home.header')

<div class="container my-4">

    <!-- Form wrapping rooms + amenities -->
    <form id="amenities-form" method="POST">
        @csrf
        <input type="hidden" name="room_id" id="selected-room-id" value="">

        <!-- Rooms Grid -->
        <div class="row g-4">
            @forelse($availableRooms as $room)
                <div class="col-md-4 col-sm-6">
                    <div class="room card shadow-sm h-100">
                        <div class="room_img">
                            <img src="room/{{ $room->image }}" class="card-img-top" style="height:200px; object-fit:cover;" alt="{{ $room->room_title }}">
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $room->room_title }}</h5>
                            <p class="card-text">{!! Str::limit($room->desc, 100) !!}</p>
                            <p><b>Room Price:</b> PKR <span class="room-price" data-room-price="{{ $room->price }}">{{ $room->price }}</span></p>

                            <div class="form-check mb-2">
                                <input type="radio" class="form-check-input room-radio" 
                                       name="selected_room" 
                                       data-room-price="{{ $room->price }}" 
                                       data-room-id="{{ $room->id }}" 
                                       id="select-room-{{ $room->id }}">
                                <label class="form-check-label" for="select-room-{{ $room->id }}">Select Room</label>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No rooms available for the selected dates.</p>
                </div>
            @endforelse
        </div>

        <!-- Amenities Selection -->
        <div class="amenities-selection">
            <h4>Select Amenities</h4>
            <div class="row g-3">
                @foreach($amenities as $amenity)
                    <div class="col-6 col-md-3">
                        <div class="form-check">
                            <input class="form-check-input amenity-checkbox" type="checkbox" 
                                   name="amenities[]" value="{{ $amenity->id }}"
                                   data-price="{{ $amenity->price }}"
                                   id="amenity-{{ $amenity->id }}">
                            <label class="form-check-label" for="amenity-{{ $amenity->id }}">
                                {{ $amenity->name }} - PKR {{ $amenity->price }}
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="mt-3"><b>Grand Total (Room + Amenities):</b> PKR <span id="grand-total">0</span></p>
            <button type="submit" class="btn btn-success mt-2">View Room Details</button>
        </div>
    </form>

</div>

@include('home.footer')

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roomRadios = document.querySelectorAll('.room-radio');
    const amenityCheckboxes = document.querySelectorAll('.amenity-checkbox');
    const grandTotalEl = document.getElementById('grand-total');
    const amenitiesForm = document.getElementById('amenities-form');
    const selectedRoomIdInput = document.getElementById('selected-room-id');

    let selectedRoomPrice = 0;
    let selectedRoomId = null;

    function updateGrandTotal() {
        let total = 0;
        if(selectedRoomPrice) total += selectedRoomPrice;
        amenityCheckboxes.forEach(cb => { if(cb.checked) total += parseFloat(cb.dataset.price); });
        grandTotalEl.innerText = total.toFixed(2);
    }

    roomRadios.forEach(radio => {
        radio.addEventListener('change', function(){
            selectedRoomPrice = parseFloat(this.dataset.roomPrice);
            selectedRoomId = this.dataset.roomId;
            selectedRoomIdInput.value = selectedRoomId;

            // Update form action dynamically
            amenitiesForm.action = `/room/${selectedRoomId}/save-amenities`;

            updateGrandTotal();
        });
    });

    amenityCheckboxes.forEach(cb => cb.addEventListener('change', updateGrandTotal));
});
</script>




{{-- <head>
    <base href="/public" >
     @include('home.css')
   </head>

@include('home.header')

<div class="row">
    @forelse($availableRooms as $room)
        <div class="col-md-4 col-sm-6">
            <div id="serv_hover" class="room">
                <div class="room_img">
                    <figure>
                        <img style="height: 200px; width:350px" src="room/{{ $room->image }}" alt="#"/>
                    </figure>
                </div>
                <div class="bed_room">
                    <h3>{{ $room->room_title }}</h3>
                    <p style="padding: 10px">{!! Str::limit($room->desc, 100) !!}</p>
                    <p>Price: {{ $room->price }}</p>
                    <a class="btn btn-primary" href="{{ route('room-details', $room->id) }}">Room Details</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <p>No rooms available for the selected dates.</p>
        </div>
    @endforelse
</div>


@include('home.footer') --}}