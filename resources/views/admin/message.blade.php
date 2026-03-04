<!DOCTYPE html>
<html>
<head>
   @include('admin.css')
   <style>
       body {
           font-family: Arial, sans-serif;
           background-color: #f4f6f9;
           margin: 0;
           padding: 0;
       }

       .page-content {
           padding: 40px 20px;
           max-width: 1200px;
           margin: 0 auto;
       }

       h2 {
           text-align: center;
           color: #333;
           margin-bottom: 30px;
       }

       /* Table Styles */
       .table_deg {
           width: 100%;
           border-collapse: collapse;
           background-color: #fff;
           box-shadow: 0 4px 20px rgba(0,0,0,0.1);
           border-radius: 10px;
           overflow: hidden;
           margin: 20px 0;
       }

       .table_deg thead tr {
           background-color: #007bff;
           color: #fff;
           text-align: center;
           font-weight: bold;
       }

       .table_deg th,
       .table_deg td {
           padding: 12px 15px;
           text-align: center;
           border-bottom: 1px solid #e0e0e0;
       }

       .table_deg tbody tr:nth-child(even) {
           background-color: #f9f9f9;
       }

       .table_deg tbody tr:hover {
           background-color: #e2f0ff;
           transition: 0.2s;
       }

       /* Button */
       .btn-success {
           background-color: #28a745;
           color: #fff;
           padding: 6px 12px;
           border: none;
           border-radius: 5px;
           cursor: pointer;
           font-size: 14px;
           text-decoration: none;
           transition: 0.3s;
           display: inline-block;
       }

       .btn-success:hover {
           background-color: #218838;
       }

       /* Responsive */
       @media (max-width: 768px) {
           .table_deg, .table_deg thead, .table_deg tbody, .table_deg th, .table_deg td, .table_deg tr {
               display: block;
           }

           .table_deg thead tr {
               display: none;
           }

           .table_deg tbody td {
               position: relative;
               padding-left: 50%;
               text-align: left;
               border-bottom: 1px solid #ddd;
           }

           .table_deg tbody td::before {
               content: attr(data-label);
               position: absolute;
               left: 15px;
               font-weight: bold;
               color: #333;
           }

           .btn-success {
               width: 100%;
               text-align: center;
               margin-top: 5px;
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
        <h2>All Messages</h2>

        <table class="table_deg">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Message</th>
                    <th>Send Email</th>
                </tr>
            </thead>
            <tbody>
                @foreach($msg as $m)
                <tr>
                    <td data-label="Name">{{$m->name}}</td>
                    <td data-label="Email">{{$m->email}}</td>
                    <td data-label="Phone">{{$m->phone}}</td>
                    <td data-label="Message">{{$m->message}}</td>
                    <td data-label="Send Email">
                        <a href="{{url('send_email',$m->id)}}" class="btn btn-success">Send Mail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @include('admin.js')
</body>
</html>
