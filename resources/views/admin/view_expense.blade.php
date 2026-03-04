{{-- <!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .alert-success {
            padding: 10px 15px;
            background-color: #d4edda;
            color: #155724;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.05);
        }

        table thead tr {
            background-color: #007bff;
            color: #fff;
            text-align: center;
        }

        table thead th {
            padding: 12px;
        }

        table tbody td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        table tbody tr:hover {
            background-color: #e2f0ff;
        }

        button {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            background-color: #007bff;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .page-content {
            padding: 20px;
        }

    </style>
  </head>
  <body>
    <header class="header">   
      @include('admin.header')
    </header>
    @include('admin.sidebar')

    <div class="page-content">
        <div class="container-fluid">

            <h2>All Monthly Expenses</h2>

            @if(session('message'))
                <div class="alert-success">
                    {{ session('message') }}
                </div>
            @endif

            <table>
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Gas</th>
                        <th>Water</th>
                        <th>Wifi</th>
                        <th>Electricity</th>
                        <th>Maintenance</th>
                        <th>Furniture Repair</th>
                        <th>Laundry</th>
                        <th>Service Charges</th>
                        <th>Housekeeping</th>
                        <th>Salaries</th>
                        <th>Staff Bonus</th>
                        <th>Security</th>
                        <th>Marketing</th>
                        <th>Taxes</th>
                        <th>Other</th>
                        <th>Total Expense</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $exp)
                    <tr>
                        <td>{{ $exp->month }}</td>
                        <td>{{ $exp->gas }}</td>
                        <td>{{ $exp->water }}</td>
                        <td>{{ $exp->wifi }}</td>
                        <td>{{ $exp->electricity }}</td>
                        <td>{{ $exp->maintenance }}</td>
                        <td>{{ $exp->furniture_repair }}</td>
                        <td>{{ $exp->laundry_expense }}</td>
                        <td>{{ $exp->service_charges }}</td>
                        <td>{{ $exp->housekeeping_items }}</td>
                        <td>{{ $exp->salaries }}</td>
                        <td>{{ $exp->staff_bonus }}</td>
                        <td>{{ $exp->security_expense }}</td>
                        <td>{{ $exp->marketing_expense }}</td>
                        <td>{{ $exp->taxes }}</td>
                        <td>{{ $exp->other }}</td>
                        <td>
                            {{
                                $exp->gas +
                                $exp->water +
                                $exp->wifi +
                                $exp->electricity +
                                $exp->maintenance +
                                $exp->furniture_repair +
                                $exp->laundry_expense +
                                $exp->service_charges +
                                $exp->housekeeping_items +
                                $exp->salaries +
                                $exp->staff_bonus +
                                $exp->security_expense +
                                $exp->marketing_expense +
                                $exp->taxes +
                                $exp->other
                            }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

    @include('admin.js')
  </body>

</html> --}}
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

        /* Page container */
        .page-content {
            padding: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Alert */
        .alert-success {
            padding: 10px 15px;
            background-color: #d4edda;
            color: #155724;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            text-align: center;
        }

        /* Table wrapper for scroll */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            min-width: 1200px; /* ensures table doesn't shrink too much */
        }

        table thead tr {
            background: #007bff;
            color: #fff;
            text-align: center;
        }

        table thead th, table tbody td {
            padding: 12px;
            text-align: center;
        }

        table tbody tr:nth-child(even) {
            background: #f2f2f2;
        }

        table tbody tr:hover {
            background: #e2f0ff;
            transition: 0.2s;
        }

        /* Action Buttons */
        .action-btn {
            padding: 6px 14px;
            min-width: 70px;
            border: none;
            border-radius: 4px;
            color: #fff;
            cursor: pointer;
            font-size: 14px;
            margin: 2px 0;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: 0.3s;
        }

        .edit-btn { background-color: #28a745; }
        .edit-btn:hover { background-color: #218838; }

        .delete-btn { background-color: #dc3545; }
        .delete-btn:hover { background-color: #c82333; }

        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .table-responsive { overflow-x: auto; }
        }

        @media (max-width: 768px) {
            .page-content { padding: 15px; }
            .action-btn { width: 48%; margin: 2px 1%; }
        }

    </style>
</head>
<body>
    @include('admin.header')
    @include('admin.sidebar')

    <div class="page-content">
        <h2>All Monthly Expenses</h2>

        @if(session('message'))
            <div class="alert-success">{{ session('message') }}</div>
        @endif

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Gas</th>
                        <th>Water</th>
                        <th>Wifi</th>
                        <th>Electricity</th>
                        <th>Maintenance</th>
                        <th>Furniture Repair</th>
                        <th>Laundry</th>
                        <th>Service Charges</th>
                        <th>Housekeeping</th>
                        <th>Salaries</th>
                        <th>Staff Bonus</th>
                        <th>Security</th>
                        <th>Marketing</th>
                        <th>Taxes</th>
                        <th>Other</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $exp)
                    <tr>
                        <td>{{ $exp->month }}</td>
                        <td>{{ $exp->gas }}</td>
                        <td>{{ $exp->water }}</td>
                        <td>{{ $exp->wifi }}</td>
                        <td>{{ $exp->electricity }}</td>
                        <td>{{ $exp->maintenance }}</td>
                        <td>{{ $exp->furniture_repair }}</td>
                        <td>{{ $exp->laundry_expense }}</td>
                        <td>{{ $exp->service_charges }}</td>
                        <td>{{ $exp->housekeeping_items }}</td>
                        <td>{{ $exp->salaries }}</td>
                        <td>{{ $exp->staff_bonus }}</td>
                        <td>{{ $exp->security_expense }}</td>
                        <td>{{ $exp->marketing_expense }}</td>
                        <td>{{ $exp->taxes }}</td>
                        <td>{{ $exp->other }}</td>
                        <td>
                            {{ 
                                $exp->gas +
                                $exp->water +
                                $exp->wifi +
                                $exp->electricity +
                                $exp->maintenance +
                                $exp->furniture_repair +
                                $exp->laundry_expense +
                                $exp->service_charges +
                                $exp->housekeeping_items +
                                $exp->salaries +
                                $exp->staff_bonus +
                                $exp->security_expense +
                                $exp->marketing_expense +
                                $exp->taxes +
                                $exp->other
                            }}
                        </td>
                        <td>
                            <a href="{{ route('editexpense', $exp->id) }}" class="action-btn edit-btn">Edit</a>
                            <a href="{{ route('deleteexpense', $exp->id) }}" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this expense?')">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    @include('admin.js')
</body>
</html>

