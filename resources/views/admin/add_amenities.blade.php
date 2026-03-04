<!DOCTYPE html>
<html>
  <head> 
   @include('admin.css')
   <style>
    body{
      background-color: black;
    }
    /* ---------------- Container ---------------- */
.page-content {
    padding: 30px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
    max-width: 600px;
    margin: 50px auto;
    background-color: #252222;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

/* ---------------- Form Title ---------------- */
.page-content h1 {
    font-size: 1.8rem;
    font-weight: 700;
    color: #28a745;
    margin-bottom: 25px;
    text-align: center;
}

/* ---------------- Form Groups ---------------- */
.form-group {
    margin-bottom: 20px;
}

/* Labels */
.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #555;
}

/* Inputs and Selects */
.form-group input[type="text"],
.form-group input[type="number"],
.form-group select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    box-sizing: border-box;
}

/* Focus Effect */
.form-group input:focus,
.form-group select:focus {
    border-color: #28a745;
    outline: none;
    box-shadow: 0 0 8px rgba(40,167,69,0.2);
}

/* Submit Button */
button[type="submit"] {
    display: block;
    width: 100%;
    padding: 12px;
    font-size: 1rem;
    font-weight: 600;
    color: #fff;
    background-color: #28a745;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
}

button[type="submit"]:hover {
    background-color: #218838;
    transform: translateY(-2px);
}

/* ---------------- Responsive ---------------- */
@media (max-width: 768px) {
    .page-content {
        padding: 20px;
        margin: 30px 15px;
    }
}

   </style>
  </head>
  <body>
    <header class="header">   
      @include('admin.header')
    </header>
   @include('admin.sidebar')
      <!-- Sidebar Navigation end-->
{{-- @include('admin.body') --}}
      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">
        
            <br><br><br>
            <h1>Add Amenities</h1>


<form action="{{ route('add_amenity') }}" method="POST">
        @csrf

        <!-- Amenity Name -->
        <div class="form-group mb-3">
            <label for="name">Amenity Name</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Amenity Name" required>
        </div>

        <!-- Category -->
        <div class="form-group mb-3">
            <label for="category">Category</label>
            <select name="category" id="category" class="form-control" required>
                <option value="">-- Select Category --</option>
                <option value="Utilities">Utilities</option>
                <option value="Food">Food</option>
                <option value="Comfort">Comfort</option>
                <option value="Luxury">Luxury</option>
                <option value="Entertainment">Entertainment</option>
            </select>
        </div>

        <!-- Price -->
        <div class="form-group mb-3">
            <label for="price">Price</label>
            <input type="number" name="price" id="price" class="form-control" placeholder="Enter Price" min="0" step="0.01" required>
        </div>

        <button type="submit" class="btn btn-success">Add Amenity</button>
    </form>


    <!-- JavaScript files-->
    @include('admin.js')
  </body>
</html>