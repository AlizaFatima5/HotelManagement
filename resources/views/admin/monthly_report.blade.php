




 <!DOCTYPE html>
<html>
<head>
    @include('admin.css')
    <style>
        body { font-family: Arial, sans-serif; background-color: #f9f9f9; }
        h2 { color: #333; margin-bottom: 20px; }
        table { width:100%; border-collapse: collapse; background:#fff; margin-bottom:20px; box-shadow:0 0 10px rgba(0,0,0,0.05);}
        table thead { background:#007bff; color:#fff; }
        table thead th, table tbody td { padding:10px; text-align:center; border:1px solid #ddd; }
        table tbody tr:nth-child(even){ background:#f2f2f2; }
        table tbody tr:hover { background:#e2f0ff; }
        .summary { background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.05); margin-bottom:20px; }
        form { margin-bottom:20px; }
        form input[type="month"] { padding:8px; border-radius:4px; border:1px solid #ccc; margin-right:10px; }
        form button { padding:8px 12px; background:#007bff; color:#fff; border:none; border-radius:4px; cursor:pointer; }
        form button:hover { background:#0056b3; }
    </style>
</head>
<body>
    @include('admin.header')
    @include('admin.sidebar')

    <div class="page-content">
        <div class="container-fluid">

            <h2>Monthly Report - {{ $month }}</h2>

            <form method="GET" action="{{ route('monthly.report') }}">
                <label>Select Month:</label>
                <input type="month" name="month" value="{{ $month }}">
                <button type="submit">View</button>
            </form>

            <div class="summary">
                <h3>Summary</h3>
                <ul>
                    <li>Total Approved Bookings: <strong>{{ $bookings->count() }}</strong></li>
                    <li>Total Revenue: <strong>{{ $totalRevenue }}</strong></li>
                    <li>Total Expenses: <strong>{{ $totalExpense }}</strong></li>
                    <li>Profit: <strong>{{ $profit }}</strong></li>
                </ul>
            </div>

            <h3>Bookings</h3>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Room ID</th>
                        <th>Status</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $b)
                    <tr>
                        <td>{{ $b->name }}</td>
                        <td>{{ $b->email }}</td>
                        <td>{{ $b->phone }}</td>
                        <td>{{ $b->room_id }}</td>
                        <td>{{ $b->status }}</td>
                        <td>{{ $b->startdate }}</td>
                        <td>{{ $b->enddate }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <h3>Expenses</h3>
            @if($expense)
            <table>
                <thead>
                    <tr style="background-color:#28a745; color:#fff;">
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
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $expense->gas }}</td>
                        <td>{{ $expense->water }}</td>
                        <td>{{ $expense->wifi }}</td>
                        <td>{{ $expense->electricity }}</td>
                        <td>{{ $expense->maintenance }}</td>
                        <td>{{ $expense->furniture_repair }}</td>
                        <td>{{ $expense->laundry_expense }}</td>
                        <td>{{ $expense->service_charges }}</td>
                        <td>{{ $expense->housekeeping_items }}</td>
                        <td>{{ $expense->salaries }}</td>
                        <td>{{ $expense->staff_bonus }}</td>
                        <td>{{ $expense->security_expense }}</td>
                        <td>{{ $expense->marketing_expense }}</td>
                        <td>{{ $expense->taxes }}</td>
                        <td>{{ $expense->other }}</td>
                    </tr>
                </tbody>
            </table>
            @else
                <p>No expenses recorded for this month.</p>
            @endif

        </div>
    </div>

    @include('admin.js')
</body>
</html> 
