<!DOCTYPE html>
<html lang="en">
   <head>
     @include('home.css')
     <style>
      /* Container for all room cards */
/* Section Heading */
.section-heading {
  font-family: 'Poppins', sans-serif;
  font-size: 2.5rem;
  font-weight: 700;
  text-align: center;
  margin-bottom: 40px;
  color: #333;
  position: relative;
}

/* Optional underline or decorative line */
.section-heading::after {
  content: "";
  display: block;
  width: 80px;
  height: 4px;
  background: linear-gradient(90deg, #36d1dc, #5b86e5);
  margin: 10px auto 0;
  border-radius: 2px;
}

/* Container for all room cards */
.room-cards-container {
  display: flex;
  justify-content: center;
  gap: 40px;
  flex-wrap: nowrap; /* Don’t wrap, side by side */
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
}

/* Make the entire card clickable */
.room-card {
  flex: 1; /* Each card takes equal space */
  display: block; /* Important for <a> wrapping */
  background: #fff;
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
  text-align: center;
  transition: transform 0.4s, box-shadow 0.4s;
  text-decoration: none; /* Remove underline */
  color: inherit; /* Keep text color */
  overflow: hidden;
  cursor: pointer;
}

/* Hover effect */
.room-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 30px rgba(0,0,0,0.3);
}

/* Room Title */
.room-title {
  font-family: 'Poppins', sans-serif;
  font-size: 1.8rem;
  font-weight: 700;
  margin: 20px 0 10px;
  color: #333;
}

/* Room Image */
.room-image img {
  width: 100%;
  height: 220px; /* thoda bada for bigger cards */
  object-fit: cover;
  border-radius: 15px;
  transition: transform 0.4s;
}

/* Image hover zoom */
.room-card:hover .room-image img {
  transform: scale(1.05);
}

/* Room Description */
.room-description {
  font-family: 'Poppins', sans-serif;
  font-size: 1rem;
  color: #555;
  padding: 15px 20px 25px;
}

/* Different border-top for visual accent */
.readystay-card {
  border-top: 5px solid #36d1dc;
}

.dreamroom-card {
  border-top: 5px solid #ff758c;
}

/* Responsive tweaks */
@media screen and (max-width: 900px){
  .room-cards-container {
    flex-wrap: wrap;
    gap: 20px;
  }
  .room-card {
    flex: 1 1 100%;
  }
}


     </style>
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
      <!-- end header inner -->
      <!-- end header -->
      <!-- banner -->
      <section class="banner_main">
    @include('home.banner')    
    </section>
      <!-- end banner -->
      <!-- about -->
      <div class="about">
        @include('home.about')
      </div>
      <!-- end about -->
      <!-- our_room -->
      
      <div class="our_room">
  <!-- Section Heading -->
  <h1 class="section-heading">Select Your Perfect Stay</h1>

  <!-- Room Cards HTML with clickable links -->
  <div class="room-cards-container">
    <!-- ReadyStay Card -->
    <a href="{{url('readyroom')}}" class="room-card readystay-card">
      <h2 class="room-title">ReadyStay</h2>
      <div class="room-image">
        <img src="Ready.jpg" alt="ReadyStay Room">
      </div>
      <p class="room-description">Quickly book a pre-configured room for a hassle-free stay.</p>
    </a>

    <!-- DreamRoom Card -->
    <a href="{{url('dream')}}" class="room-card dreamroom-card">
      <h2 class="room-title">DreamRoom</h2>
      <div class="room-image">
        <img src="Dream.jpg" alt="DreamRoom">
      </div>
      <p class="room-description">Customize your dream stay with extra features and comforts.</p>
    </a>
  </div>
</div>

      <!-- end our_room -->
      <!-- gallery -->
      <div  class="gallery">
       @include('home.gallery')
      </div>
      <!-- end gallery -->
      <!-- blog -->
      <div  class="blog">
        @include('home.blog')
      </div>
      <!-- end blog -->
      <!--  contact -->
      <div class="contact">
         @include('home.contact')
      </div>
      <!-- end contact -->
      <!--  footer -->
      <footer>
         @include('home.footer')
      </footer>
      <!-- end footer -->
      <!-- Javascript files-->
     @include('home.js')
   </body>
</html>