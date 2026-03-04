<!DOCTYPE html>
<html>
<head>
  <base href="/public">
    @include('admin.css')

    <style>
/* Page background already dark */
body {
    background-color: #22252A;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #fff;
}

/* Center the form container */
.page-content {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 90vh;
    padding: 30px;
}

/* Form card for dark theme */
.form-card {
    background-color: #22252A;
    padding: 40px 50px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(255,255,255,0.05);
    width: 600px; /* wider for horizontal layout */
    color: #fff;
}

.form-card h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #fff;
}

/* Horizontal form styling */
.form-group {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
}

.form-group label {
    flex: 0 0 150px; /* fixed width for label */
    font-weight: 600;
    color: #ccc;
}

.form-group input,
.form-group select,
.form-group textarea {
    flex: 1;
    padding: 10px 12px;
    border: 1px solid #444;
    border-radius: 8px;
    background-color: #22252A;
    color: #fff;
    font-size: 14px;
    transition: 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 6px rgba(0,123,255,0.5);
    background-color: #111;
}

.btn-primary {
    width: 100%;
    background-color: #e94949;
    color: white;
    padding: 12px;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-primary:hover {
    background-color: #0056b3;
}

/* Responsive */
@media(max-width: 700px) {
    .form-card {
        width: 90%;
        padding: 30px 20px;
    }

    .form-group {
        flex-direction: column;
        align-items: flex-start;
    }

    .form-group label {
        margin-bottom: 5px;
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
        <div class="form-card">
            <h2>Add Room</h2>
            <form  action="{{route('updatee',$data->id)}}" method="Post" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label>Room Title</label>
        <input type="text" name="title"  value="{{$data->room_title}}" >
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="desc" >
{{$data->desc}}

        </textarea>
    </div>

    <div class="form-group">
        <label>Price</label>
        <input type="number" name="price" value="{{$data->price}}" >
    </div>

    <div class="form-group">
        <label>Room Type</label>
        <select name="type">
          <option >{{$data->room_type}}</option>
            <option  value="Regular">Regular</option>
            <option value="Premium">Premium</option>
            <option value="Deluxe">Deluxe</option>
        </select>
    </div>

    <div class="form-group">
        <label>Free Wifi</label>
        <select name="wifi">
          <option >{{$data->wifi}}</option>
            <option  value="yes">Yes</option>
            <option value="no">No</option>
        </select>
    </div>

<div class="form-group">
        <label>Current Image</label>
        <img   width="400" src="/room/{{$data->image}}" alt="Something went wrong">
    </div>


    <div class="form-group">
        <label>Upload Image</label>
        <input type="file" name="img" >
    </div>

    <input class="btn btn-primary" type="submit" value="Update Room">
</form>
        </div>
    </div>

    @include('admin.js')
</body>
</html>
