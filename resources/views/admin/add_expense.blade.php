<!DOCTYPE html>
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

        form {
            background-color: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.05);
            max-width: 900px;
            margin: 20px auto;
        }

        form label {
            display: block;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 5px;
            color: #555;
        }

        form input[type="number"],
        form input[type="month"],
        form input[type="text"],
        form input[type="email"],
        form input[type="date"] {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            transition: 0.3s;
        }

        form input[type="number"]:focus,
        form input[type="month"]:focus,
        form input[type="text"]:focus,
        form input[type="email"]:focus,
        form input[type="date"]:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
        }

        button.btn-primary {
            margin-top: 20px;
            background-color: #007bff;
            color: #fff;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }

        button.btn-primary:hover {
            background-color: #0056b3;
        }

        .container-fluid {
            padding: 30px 20px;
        }

        @media (max-width: 768px) {
            form {
                padding: 15px;
            }
            button.btn-primary {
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
        <div class="container-fluid">

            <h2>Add Monthly Expense</h2>

            <form action="{{ route('storeexpense') }}" method="POST">
                @csrf

                <label>Month (YYYY-MM)</label>
                <input type="month" name="month" required>

                <label>Gas</label>
                <input type="number" name="gas" value="0">

                <label>Water</label>
                <input type="number" name="water" value="0">

                <label>Wifi</label>
                <input type="number" name="wifi" value="0">

                <label>Electricity</label>
                <input type="number" name="electricity" value="0">

                <label>Maintenance</label>
                <input type="number" name="maintenance" value="0">

                <label>Furniture Repair</label>
                <input type="number" name="furniture_repair" value="0">

                <label>Laundry Expense</label>
                <input type="number" name="laundry_expense" value="0">

                <label>Service Charges</label>
                <input type="number" name="service_charges" value="0">

                <label>Housekeeping Items</label>
                <input type="number" name="housekeeping_items" value="0">

                <label>Salaries</label>
                <input type="number" name="salaries" value="0">

                <label>Staff Bonus</label>
                <input type="number" name="staff_bonus" value="0">

                <label>Security Expense</label>
                <input type="number" name="security_expense" value="0">

                <label>Marketing Expense</label>
                <input type="number" name="marketing_expense" value="0">

                <label>Taxes</label>
                <input type="number" name="taxes" value="0">

                <label>Other</label>
                <input type="number" name="other" value="0">

                <button type="submit" class="btn btn-primary">Save Expense</button>
            </form>

        </div>
    </div>

    @include('admin.js')
</body>
</html>
