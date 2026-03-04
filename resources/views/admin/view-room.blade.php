<!DOCTYPE html>
<html>
  <head> 
   @include('admin.css')
   <style>
/* Table Container */
/* ---------------- Table Container ---------------- */
.page-content {
    padding: 30px;
    display: flex;
    flex-direction: column;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* ---------------- Table ---------------- */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background-color: #fff;
    color: #333;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    font-size: 0.95rem;
    table-layout: fixed; /* important for consistent column widths */
}

/* ---------------- Table headers ---------------- */
table th {
    background-color: #28a745;
    color: #fff;
    padding: 12px 15px;
    text-align: left;
    font-weight: 600;
    border-bottom: 2px solid #e2e2e2;
}

/* Column widths */
table th:nth-child(1), table td:nth-child(1) { width: 12%; }
table th:nth-child(2), table td:nth-child(2) { width: 35%; word-wrap: break-word; }
table th:nth-child(3), table td:nth-child(3) { width: 8%; }
table th:nth-child(4), table td:nth-child(4) { width: 8%; }
table th:nth-child(5), table td:nth-child(5) { width: 10%; }
table th:nth-child(6), table td:nth-child(6) { width: 10%; }
table th:nth-child(7), table td:nth-child(7) { width: 12%; }
table th:nth-child(8), table td:nth-child(8) { width: 5%; }
table th:nth-child(9), table td:nth-child(9) { width: 5%; }

/* ---------------- Table body ---------------- */
table td {
    padding: 10px 12px;
    border-bottom: 1px solid #e2e2e2;
    vertical-align: middle;
    height: auto;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: normal; /* allow wrapping */
    transition: all 0.3s ease;
}

/* Alternating row colors */
table tr:nth-child(even) { background-color: #f9f9f9; }

/* Hover effect */
table tr:hover {
    background-color: #d1e7dd;
    transform: scale(1.01);
}

/* Images */
table img {
    width: 80px;
    height: 50px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #ccc;
}

/* Buttons */
table .btn {
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 500;
    text-decoration: none;
    transition: 0.3s ease;
}

.btn-danger { background-color: #dc3545; color: #fff; border: none; }
.btn-danger:hover { background-color: #b02a37; }
.btn-warning { background-color: #ffc107; color: #212529; border: none; }
.btn-warning:hover { background-color: #e0a800; }

/* Rounded corners */
table th:first-child { border-top-left-radius: 12px; }
table th:last-child { border-top-right-radius: 12px; }
table tr:last-child td:first-child { border-bottom-left-radius: 12px; }
table tr:last-child td:last-child { border-bottom-right-radius: 12px; }

/* ---------------- Responsive ---------------- */
@media (max-width: 768px) {
    table, thead, tbody, th, td, tr { display: block; width: 100%; }
    table tr { margin-bottom: 15px; background-color: #fff; padding: 15px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
    table th { display: none; }
    table td { padding: 10px 15px; text-align: right; position: relative; white-space: normal; }
    table td::before { content: attr(data-label); position: absolute; left: 15px; width: 50%; font-weight: 600; text-align: left; color: #555; }
    table td img { width: 100%; height: auto; border-radius: 6px; }
}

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

<table>
    <tr>
        <th>Room Title</th>
        <th>Description</th>
        <th>Price</th>
        <th>Wifi</th>
        <th>Room-Type</th>
           <th>Room-Category</th>
        <th>Image</th>
    <th>Delete</th>
    <th>Update</th>

    </tr>
    @foreach($data as $data)
    <tr>
        <td>{{$data->room_title}}</td>
        <td>{{$data->desc}}</td>
        <td>{{$data->price}}</td>
        <td>{{$data->wifi}}</td>
        <td> {{$data->room_type}}</td>
        <td>{{$data->room_category}}</td>
        <td><img src="room/{{$data->image}}" alt=""></td>
        <td><a  onclick="return confirm('Are you sure to delete this') "  class="btn btn-danger"href="{{route('del',$data->id)}}">Delete</a></td>
   <td><a  class="btn btn-warning"href="{{route('edit',$data->id)}}">Update</a></td>
    </tr>
    @endforeach
</table>



          </div>
        </div>
    </div>
        
    <!-- JavaScript files-->
    @include('admin.js')
  </body>
</html>