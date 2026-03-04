<!DOCTYPE html>
<html>
<head>
    @include('admin.css')
    <style>
        /* ---------------- Page Content ---------------- */
        .page-content {
            padding: 30px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        /* Page Header */
        .page-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 25px;
            color: #28a745;
        }

        /* Gallery Images Container */
        .gallery-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        /* Each Image Card */
        .gallery-card {
            position: relative;
            width: 200px;
            height: 150px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: #fff;
        }

        .gallery-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.3s ease;
        }

        .gallery-card:hover img {
            transform: scale(1.05);
        }

        .gallery-card a.btn-danger {
            position: absolute;
            top: 8px;
            right: 8px;
            padding: 4px 8px;
            font-size: 0.8rem;
            border-radius: 6px;
            background-color: #dc3545;
            color: #fff;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .gallery-card a.btn-danger:hover {
            background-color: #c82333;
        }

        /* Upload Form */
        .gallery-form {
            margin-top: 30px;
            max-width: 400px;
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }

        .gallery-form label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #444;
        }

        .gallery-form input[type="file"] {
            display: block;
            width: 100%;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            font-size: 0.95rem;
        }

        .gallery-form input[type="submit"] {
            background-color: #28a745;
            color: #fff;
            padding: 10px 18px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: 0.3s ease;
            width: 100%;
        }

        .gallery-form input[type="submit"]:hover {
            background-color: #218838;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .gallery-container {
                justify-content: center;
            }
            .gallery-card {
                width: 45%;
                height: 130px;
            }
            .gallery-form {
                width: 100%;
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
        <div class="page-header">
            <div class="container-fluid">
                <h1>Gallery</h1>

                <!-- Gallery Images -->
                <div class="gallery-container">
                    @foreach($data as $data)
                    <div class="gallery-card">
                        <img src="/gallery/{{$data->image}}" alt="">
                        <a onclick="return confirm('Are you Sure to delete this ?')" class="btn btn-danger" href="{{url('image_delete',$data->id)}}">Delete</a>
                    </div>
                    @endforeach
                </div>

                <!-- Upload Form -->
                <form class="gallery-form" action="{{url('upload_gallery')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label for="">Upload Image</label>
                        <input type="file" name="image" id="" required>
                    </div>
                    <div>
                        <input class="btn btn-primary" type="submit" value="Submit">
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- JavaScript files-->
    @include('admin.js')
</body>
</html>




{{-- <!DOCTYPE html>
<html>
  <head> 
   @include('admin.css')
   <style>
    
   </style>
  </head>
  <body>
    <header class="header">   
      @include('admin.header')
    </header>
   @include('admin.sidebar')
      <!-- Sidebar Navigation end-->
      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">

            <h1>Gallery</h1>

@foreach($data as $data)
<img src="/gallery/{{$data->image}}" alt="">
<a     onclick="return confirm('Are you Sure to delete this ?')"  class="btn btn-danger" href="{{url('image_delete',$data->id)}}">Delete</a>
@endforeach

            <form action="{{url('upload_gallery')}}"  method="post" enctype="multipart/form-data">
@csrf

                <div>
                    <label for="">Upload Image</label>
                    <input type="file" name="image" id="">
                </div>
                <div>
                    <input  class="btn btn-primary" type="submit" value="submit">
                </div>
            </form>

        
    <!-- JavaScript files-->
    @include('admin.js')
  </body>
</html> --}}