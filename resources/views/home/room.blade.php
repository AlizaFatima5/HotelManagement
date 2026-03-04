
 <head>
    <base href="/public" >
     @include('home.css')

     
   </head>
@include('home.header')
<br>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="titlepage">
                <h2>Our Room</h2>
                <p>Lorem Ipsum available, but the majority have suffered</p>
            </div>
        </div>
    </div>
<br><br>
    <div class="row"> 
        @foreach($roomdata as $data)
        <div class="col-md-4 col-sm-6">
            <div id="serv_hover" class="room">
                <div class="room_img">
                    <figure><img style="height: 200px;width:350px" src="room/{{$data->image}}" alt="#"/></figure>
                </div>
                <div class="bed_room">
                    <h3>{{ $data->room_title }}</h3>
                    <p style="padding: 10px">{!! Str::limit($data->desc, 100) !!}</p>
                    <a  class="btn btn-primary" href=" {{route('room-details',$data->id)}}">Room Details</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@include('home.footer')