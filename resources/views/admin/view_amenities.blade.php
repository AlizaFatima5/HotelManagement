<!DOCTYPE html>
<html>
  <head> 
   @include('admin.css')
   <style>
    /* ---------------- Table Container ---------------- */
.page-content {
    padding: 30px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
}

/* ---------------- Table Styling ---------------- */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background-color: #f9f9f9; /* light background */
    color: #333;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}

/* Table headers */
table th {
    background-color: #28a745; /* green header */
    color: #fff;
    padding: 15px 20px;
    text-align: left;
    font-weight: 600;
}

/* Table body cells */
table td {
    padding: 12px 18px;
    border-bottom: 1px solid #e0e0e0;
    vertical-align: middle;
    transition: background 0.3s ease, transform 0.2s ease;
}

/* Alternating row colors */
table tr:nth-child(even) {
    background-color: #f1f1f1;
}

/* Hover effect */
table tr:hover {
    background-color: #d4edda;
    transform: scale(1.01);
}

/* Rounded corners for first and last header cells */
table th:first-child {
    border-top-left-radius: 12px;
}
table th:last-child {
    border-top-right-radius: 12px;
}

/* Rounded corners for last row */
table tr:last-child td:first-child {
    border-bottom-left-radius: 12px;
}
table tr:last-child td:last-child {
    border-bottom-right-radius: 12px;
}

/* Responsive table for small devices */
@media (max-width: 768px) {
    table, thead, tbody, th, td, tr {
        display: block;
        width: 100%;
    }
    table tr {
        margin-bottom: 15px;
        background-color: #f9f9f9;
        padding: 12px;
        border-radius: 10px;
    }
    table th {
        display: none;
    }
    table td {
        padding: 10px;
        text-align: right;
        position: relative;
    }
    table td::before {
        content: attr(data-label);
        position: absolute;
        left: 10px;
        width: 50%;
        font-weight: 600;
        text-align: left;
        color: #28a745;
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
        


<table>
    <tr>
        <th>Amenities</th>
        <th>Category</th>
        <th>Price</th>
    </tr>
    @foreach($data as $data)
    <tr>
        <td>{{$data->name}}</td>
        <td>{{$data->category}}</td>
        <td>{{$data->price}}</td>
    </tr>
    @endforeach
</table>


    <!-- JavaScript files-->
    @include('admin.js')
  </body>
</html>