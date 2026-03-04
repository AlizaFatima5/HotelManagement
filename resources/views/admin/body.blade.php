<!DOCTYPE html>
<html>
<head>
    @include('admin.css')
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #f4f6f9; 
            margin:0; padding:0; 
        }

        h2 { 
            color: #333; 
            margin-bottom: 20px; 
            font-weight: 600; 
        }

        .page-content { padding: 20px; }

        .container-fluid { max-width: 1200px; margin:auto; padding:0 15px; }

        /* Dashboard Boxes */
        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .dashboard-box {
            background: linear-gradient(135deg, #1e3c72, #2a5298); /* nicer gradient */
            color: #fff;
            padding: 30px 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .dashboard-box h3 { font-size: 20px; font-weight: 600; margin-bottom: 10px; }
        .dashboard-box p { font-size: 32px; font-weight: 700; margin:0; }

        .dashboard-box::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: rgba(255,255,255,0.08);
            transform: rotate(45deg);
        }

        .dashboard-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
        }

        /* Month Selection Form */
        form {
            margin-bottom:25px;
            display:flex;
            flex-wrap: wrap;
            align-items:center;
            gap:10px;
        }

        form input[type="month"] { 
            padding:10px; 
            border-radius:6px; 
            border:1px solid #ccc; 
            font-size:16px;
        }

        form button { 
            padding:10px 18px; 
            background:#1e3c72; 
            color:#fff; 
            border:none; 
            border-radius:6px; 
            cursor:pointer;
            font-weight:600;
            transition: background 0.3s ease;
        }

        form button:hover { background:#2a5298; }

        /* Summary Box */
        .summary { 
            background:#fff; 
            padding:25px; 
            border-radius:12px; 
            box-shadow:0 10px 20px rgba(0,0,0,0.05); 
            margin-bottom:30px; 
        }

        .summary h3 { font-weight:600; margin-bottom:15px; color:#1e3c72; }
        .summary ul { list-style:none; padding:0; }
        .summary ul li { font-size:16px; padding:6px 0; color:#555; }

        /* Table Styling */
        .table-responsive { overflow-x: auto; margin-bottom: 30px; }

        table { 
            width:100%; 
            border-collapse: collapse; 
            background:#fff; 
            border-radius:10px;
            overflow:hidden;
            min-width: 1000px; 
        }

        table thead { background:#1e3c72; color:#fff; font-weight:600; }
        table thead th, table tbody td { padding:12px; text-align:center; border-bottom:1px solid #eee; }
        table tbody tr:nth-child(even){ background:#f9f9f9; }
        table tbody tr:hover { background:#d0e4ff; transform: scale(1.01); transition: all 0.2s ease; }

        /* Expenses Table Header */
        .expenses-table thead { background:#28a745; color:#fff; }
    </style>
</head>
<body>
    @include('admin.header')
    @include('admin.sidebar')

    <div class="page-content">
        <div class="container-fluid">

            <h2>Dashboard - Monthly Report</h2>


<br><br>
            <!-- Month Selection Form -->
            <form method="GET" action="{{ route('monthly.report') }}">
                <label>Select Month:</label>
                <input type="month" name="month" value="{{ $month ?? date('Y-m') }}">
                <button type="submit">View Report</button>
            </form>
            <br>
            <br>
            <!-- Top Metrics Dashboard -->
            <div class="dashboard">
                <div class="dashboard-box">
                    <h3>Total Rooms</h3>
                    <p>{{ $totalRooms ?? 0 }}</p>
                </div>
                <div class="dashboard-box">
                    <h3>Total Bookings</h3>
                    <p>{{ $totalBookings ?? 0 }}</p>
                </div>
                <div class="dashboard-box">
                    <h3>Approved Bookings</h3>
                    <p>{{ $bookings->count() ?? 0 }}</p>
                </div>
                <div class="dashboard-box">
                    <h3>Total Amenities</h3>
                    <p>{{ $totalAmenities ?? 0 }}</p>
                </div>
                <div class="dashboard-box">
                    <h3>Total Revenue</h3>
                    <p>{{ $totalRevenue ?? 0 }}</p>
                </div>
                <div class="dashboard-box">
                    <h3>Total Expenses</h3>
                    <p>{{ $totalExpense ?? 0 }}</p>
                </div>
                <div class="dashboard-box">
                    <h3>Profit</h3>
                    <p>{{ $profit ?? 0 }}</p>
                </div>
            </div>

            

            <!-- Summary -->
            <div class="summary">
                <h3>Summary</h3>
                <ul>
                    <li>Total Approved Bookings: <strong>{{ $bookings->count() ?? 0 }}</strong></li>
                    <li>Total Revenue: <strong>{{ $totalRevenue ?? 0 }}</strong></li>
                    @if($expense)
                        <li>Total Expenses: <strong>{{ $totalExpense ?? 0 }}</strong></li>
                        <li>Profit: <strong>{{ $profit ?? 0 }}</strong></li>
                    @else
                        <li>No expenses recorded for this month.</li>
                    @endif
                </ul>
            </div>

            <!-- Bookings Table -->
            <h3>Bookings Details</h3>
            @if($bookings->count() > 0)
            <div class="table-responsive">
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
                            <th>Total Price</th>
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
                            <td>{{ $b->final_total }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
                <p>No approved bookings for this month.</p>
            @endif

            <!-- Expenses Table -->
            <h3>Expenses Details</h3>
            @if($expense)
            <div class="table-responsive">
                <table class="expenses-table">
                    <thead>
                        <tr>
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
            </div>
            @else
                <p>No expenses recorded for this month.</p>
            @endif

        </div>
    </div>

    @include('admin.js')
</body>
</html>





{{-- <!DOCTYPE html>
<html>
<head>
    @include('admin.css')
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #f4f6f9; 
            margin:0; 
            padding:0; 
        }

        h2 { 
            color: #333; 
            margin-bottom: 20px; 
            font-weight: 600; 
        }

        .page-content {
            padding: 20px;
        }

        .container-fluid {
            max-width: 1200px;
            margin: auto;
            padding: 0 15px;
        }

        /* Dashboard Boxes */
        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .dashboard-box {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: #fff;
            padding: 30px 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .dashboard-box h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .dashboard-box p {
            font-size: 32px;
            font-weight: 700;
            margin:0;
        }

        .dashboard-box::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: rgba(255,255,255,0.1);
            transform: rotate(45deg);
        }

        .dashboard-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.25);
        }

        /* Monthly Form */
        form {
            margin-bottom:25px;
            display:flex;
            flex-wrap: wrap;
            align-items:center;
            gap:10px;
        }

        form input[type="month"] { 
            padding:10px; 
            border-radius:6px; 
            border:1px solid #ccc; 
            font-size:16px;
        }

        form button { 
            padding:10px 18px; 
            background:#2575fc; 
            color:#fff; 
            border:none; 
            border-radius:6px; 
            cursor:pointer;
            font-weight:600;
            transition: background 0.3s ease;
        }

        form button:hover { 
            background:#6a11cb; 
        }

        /* Summary */
        .summary { 
            background:#fff; 
            padding:25px; 
            border-radius:12px; 
            box-shadow:0 10px 20px rgba(0,0,0,0.05); 
            margin-bottom:30px; 
        }

        .summary h3 {
            font-weight:600;
            margin-bottom:15px;
            color:#2575fc;
        }

        .summary ul {
            list-style:none;
            padding:0;
        }

        .summary ul li {
            font-size:16px;
            padding:6px 0;
            color:#555;
        }

        /* Table Styling */
        .table-responsive {
            overflow-x: auto;
            margin-bottom: 30px;
        }

        table { 
            width:100%; 
            border-collapse: collapse; 
            background:#fff; 
            border-radius:10px;
            overflow:hidden;
            min-width: 1000px; /* ensures table is scrollable on small screens */
        }

        table thead { 
            background:#2575fc; 
            color:#fff; 
            font-weight:600;
        }

        table thead th, table tbody td { 
            padding:12px; 
            text-align:center; 
            border-bottom:1px solid #eee;
        }

        table tbody tr:nth-child(even){ 
            background:#f9f9f9; 
        }

        table tbody tr:hover { 
            background:#e0f0ff; 
            transform: scale(1.01);
            transition: all 0.2s ease;
        }

        /* Expenses Table */
        .expenses-table th { background:#28a745; color:#fff; }
    </style>
</head>
<body>
    @include('admin.header')
    @include('admin.sidebar')

    <div class="page-content">
        <div class="container-fluid">

            <h2>Dashboard</h2>
            <div class="dashboard">
                <div class="dashboard-box">
                    <h3>Total Rooms</h3>
                    <p>{{ $totalRooms ?? 0 }}</p>
                </div>
                <div class="dashboard-box">
                    <h3>Total Bookings</h3>
                    <p>{{ $totalBookings ?? 0 }}</p>
                </div>
                <div class="dashboard-box">
                    <h3>Approved Bookings</h3>
                    <p>{{ $bookings->count() ?? 0 }}</p>
                </div>
                <div class="dashboard-box">
                    <h3>Total Amenities</h3>
                    <p>{{ $totalAmenities ?? 0 }}</p>
                </div>
            </div>

            <h2>Monthly Report - {{ $month ?? date('Y-m') }}</h2>

            <form method="GET" action="{{ route('monthly.report') }}">
                <label>Select Month:</label>
                <input type="month" name="month" value="{{ $month ?? date('Y-m') }}">
                <button type="submit">View</button>
            </form>

            <div class="summary">
                <h3>Summary</h3>
                <ul>
                    <li>Total Approved Bookings: <strong>{{ $bookings->count() ?? 0 }}</strong></li>
                    @if($expense)
                        <li>Total Expenses: <strong>{{ $totalExpense }}</strong></li>
                        <li>Profit: <strong>{{ $profit }}</strong></li>
                    @else
                        <li>No expenses recorded for this month.</li>
                    @endif
                </ul>
            </div>

            <h3>Bookings</h3>
            <div class="table-responsive">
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
            </div>

            <h3>Expenses</h3>
            @if($expense)
            <div class="table-responsive">
                <table class="expenses-table">
                    <thead>
                        <tr>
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
            </div>
            @else
                <p>No expenses recorded for this month.</p>
            @endif

        </div>
    </div>

    @include('admin.js')
</body>
</html> --}}
