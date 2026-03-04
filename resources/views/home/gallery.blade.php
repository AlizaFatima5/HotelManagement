  <head>
   <style>
   /* ---------------- Gallery Section ---------------- */
.titlepage h2 {
    font-size: 2rem;
    font-weight: 700;
    text-transform: uppercase;
    color: #222;
    text-align: center;
    margin-bottom: 30px;
    position: relative;
}

/* Optional underline for the title */
.titlepage h2::after {
    content: '';
    display: block;
    width: 60px;
    height: 3px;
    background-color: #28a745;
    margin: 10px auto 0;
    border-radius: 2px;
}

/* Gallery grid */
.gallery_img {
    overflow: hidden;
    border-radius: 12px;
    margin-bottom: 20px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

.gallery_img figure {
    margin: 0;
    overflow: hidden;
    border-radius: 12px;
}

.gallery_img img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    display: block;
    transition: transform 0.5s ease, filter 0.3s ease;
}

/* Hover effect */
.gallery_img:hover img {
    transform: scale(1.1);
    filter: brightness(0.9);
}

.gallery_img:hover {
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
}

/* Responsive adjustments */
@media (max-width: 992px) {
    .gallery_img img {
        height: 200px;
    }
}

@media (max-width: 768px) {
    .gallery_img img {
        height: 180px;
    }
}

@media (max-width: 576px) {
    .gallery_img img {
        height: 150px;
    }
}
</style>
  </head>
  <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage">
                     <h2>gallery</h2>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-md-3 col-sm-6">
                  <div class="gallery_img">
                     <figure><img src="images/gallery1.jpg" alt="#"/></figure>
                  </div>
               </div>
               <div class="col-md-3 col-sm-6">
                  <div class="gallery_img">
                     <figure><img src="images/gallery2.jpg" alt="#"/></figure>
                  </div>
               </div>
               <div class="col-md-3 col-sm-6">
                  <div class="gallery_img">
                     <figure><img src="images/gallery3.jpg" alt="#"/></figure>
                  </div>
               </div>
               <div class="col-md-3 col-sm-6">
                  <div class="gallery_img">
                     <figure><img src="images/gallery4.jpg" alt="#"/></figure>
                  </div>
               </div>
               <div class="col-md-3 col-sm-6">
                  <div class="gallery_img">
                     <figure><img src="images/gallery5.jpg" alt="#"/></figure>
                  </div>
               </div>
               <div class="col-md-3 col-sm-6">
                  <div class="gallery_img">
                     <figure><img src="images/gallery6.jpg" alt="#"/></figure>
                  </div>
               </div>
               <div class="col-md-3 col-sm-6">
                  <div class="gallery_img">
                     <figure><img src="images/gallery7.jpg" alt="#"/></figure>
                  </div>
               </div>
               @foreach($g as $g)
               <div class="col-md-3 col-sm-6">
                  <div class="gallery_img">

                     <figure><img src="/gallery/{{$g->image}}" alt="#"/></figure>
                  </div>
               </div>
               @endforeach
            </div>
         </div>