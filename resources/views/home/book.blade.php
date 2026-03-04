<!DOCTYPE html>
<html lang="en">
   <head>
    <base href="/public" >
     @include('home.css')
   </head>
   <!-- body -->
   <body class="main-layout">
      <!-- loader  -->
      <div class="loader_bg">
         <div class="loader"><img src="images/loading.gif" alt="#"/></div>
      </div>
      <!-- end loader -->
      <!-- header -->
      <header>
         <!-- header inner -->
        @include('home.header')
      </header>
         

<style>
    label{
        display:inline-block;
        width: 200px;
    }
    input{
        width: 100%;
    }
</style>

<br><br><br>

      <div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="titlepage">
                <h2>Our Room</h2>
                <p>Lorem Ipsum available, but the majority have suffered</p>
            </div>
        </div>
    </div>

    <div class="row"> 
        
        <div class="col-md-8">
            <div id="serv_hover" class="room">
                <div class="room_img">
                    <figure><img style="height: 300px;width:800px" src="/room/{{$data->image}}" alt="#"/></figure>
                </div>
                <div class="bed_room">
                    <h3>{{$data->room_title}}</h3>
                    <p style="padding: 12px" >{{$data->desc}}</p>
                    <h4>Free wifi: {{$data->wifi}}</h4>
                   <h4>Room Type: {{$data->room_type}}</h4>
                   <h3>Room Price: {{$data->price}}</h3>
                </div>
            </div>
        </div>
  
      
        
<div class="col-md-4">

    <div>
        @if(session()->has('message'))
        <button>
        {{session()->get('message')}}
        </button>
        @endif
    </div>



    @if($errors)
@foreach($errors->all() as $errors)
<li>{{$errors}}</li>
@endforeach
@endif
  <h1>Book Room</h1>

  <form action="{{route('room-booking',$data->id)}}" method="post">
    @csrf
    <div>
        <label for="">Name</label>
        <input type="text" name="name" 
        @if(Auth::id())
        value="{{Auth::user()->name}}"> 
        @endif
    </div>

     <div>
        <label for="">Email</label>
        <input type="email" name="email" 
        @if(Auth::id())
        value="{{Auth::user()->email}}"> 
        @endif
    </div>

     <div>
        <label for="">Phone</label>
        <input type="number" name="phone"
        @if(Auth::id())
        value="{{Auth::user()->phone}}"> 
        @endif
    </div>

     <div>
        <label for="">Start Date</label>
        <input type="date" name="startdate" id="startdate"> 
    </div>

     <div>
        <label for="">End Date</label>
        <input type="date" name="enddate" id="enddate"> 
    </div>
    <div style="padding-top: 20px">
        <input type="submit" value="Boook Room" class="btn btn-primary">
    </div>
    </form>
    </div>



    </div>








    
</div>








      {{-- <footer> --}}
        
      {{-- </footer> --}}
      <!-- end footer -->
      <!-- Javascript files-->
     @include('home.js')
      
   </body>
</html>
@include('home.footer')