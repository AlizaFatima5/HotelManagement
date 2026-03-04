 <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      <nav id="sidebar">
        <!-- Sidebar Header-->
        <div class="sidebar-header d-flex align-items-center">
          <div class="avatar"><img src="admin/img/avatar-6.jpg" alt="..." class="img-fluid rounded-circle"></div>
          <div class="title">
            <h1 class="h5">Mark Stephen</h1>
            <p>Web Designer</p>
          </div>
        </div>
        <!-- Sidebar Navidation Menus--><span class="heading">Main</span>
        <ul class="list-unstyled">
                <li class="active"><a href="index.html"> <i class="icon-home"></i>Home </a></li>
                
                <li><a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse"> <i class="icon-windows"></i>Hotel Rooms </a>
                  <ul id="exampledropdownDropdown" class="collapse list-unstyled ">
                    <li><a href="{{route('create-room')}}">Add Room</a></li>
                    <li><a href="{{route('view-room')}}">View Rooms</a></li>
                    
                  </ul>
                </li>

                <li><a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse"> <i class="icon-windows"></i>Hotel Amenities </a>
                  <ul id="exampledropdownDropdown" class="collapse list-unstyled ">
                    <li><a href="{{url('create_amenities')}}">Add Amenities</a></li>
                    <li><a href="{{'view_amenities'}} ">View Amenities</a></li>  
                  </ul>
                </li>


   <li><a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse"> <i class="icon-windows"></i>Hotel Expenses </a>
                  <ul id="exampledropdownDropdown" class="collapse list-unstyled ">
                    <li><a href="{{url('/add-expense')}}">Add Expense</a></li>
                    <li><a href="{{url('/all-expenses')}} ">View Expense</a></li>  
                  </ul>
                </li>


                  <li ><a href="{{url('bookings')}}"> <i class="icon-home"></i>Bookings </a></li>
                 <li ><a href="{{url('/mygallery')}}"> <i class="icon-home"></i>Gallery </a></li>       
                 <li ><a href="{{url('/message')}}"> <i class="icon-home"></i>Message </a></li> 
                </ul>
      </nav>