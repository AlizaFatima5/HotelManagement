<base href="/public">
<!DOCTYPE html>
<html>
<head>
    @include('admin.css')

    <style>
        body { font-family: Arial,sans-serif; background:#f4f6f9; }
        h2 { color:#333; margin-bottom:20px; }
        form { background:#fff; padding:25px; border-radius:8px; box-shadow:0 0 15px rgba(0,0,0,0.05); max-width:900px; margin:20px auto; }
        form label { display:block; font-weight:bold; margin-top:15px; margin-bottom:5px; color:#555; }
        form input[type="number"], form input[type="month"] { width:100%; padding:8px 12px; border:1px solid #ccc; border-radius:4px; }
        form input:focus { border-color:#007bff; outline:none; box-shadow:0 0 5px rgba(0,123,255,0.3); }
        button.btn-primary { margin-top:20px; background:#007bff; color:#fff; padding:10px 18px; border:none; border-radius:5px; cursor:pointer; font-size:16px; }
        button.btn-primary:hover { background:#0056b3; }
    </style>
</head>
<body>
    @include('admin.header')
    @include('admin.sidebar')

    <div class="page-content">
        <div class="container-fluid">
            <h2>Edit Expense</h2>

            <form action="{{ route('updateexpense', $expense->id) }}" method="POST">
                @csrf
                <label>Month (YYYY-MM)</label>
                <input type="month" name="month" value="{{ $expense->month }}" required>
                <label>Gas</label>
                <input type="number" name="gas" value="{{ $expense->gas }}">
                <label>Water</label>
                <input type="number" name="water" value="{{ $expense->water }}">
                <label>Wifi</label>
                <input type="number" name="wifi" value="{{ $expense->wifi }}">
                <label>Electricity</label>
                <input type="number" name="electricity" value="{{ $expense->electricity }}">
                <label>Maintenance</label>
                <input type="number" name="maintenance" value="{{ $expense->maintenance }}">
                <label>Furniture Repair</label>
                <input type="number" name="furniture_repair" value="{{ $expense->furniture_repair }}">
                <label>Laundry Expense</label>
                <input type="number" name="laundry_expense" value="{{ $expense->laundry_expense }}">
                <label>Service Charges</label>
                <input type="number" name="service_charges" value="{{ $expense->service_charges }}">
                <label>Housekeeping Items</label>
                <input type="number" name="housekeeping_items" value="{{ $expense->housekeeping_items }}">
                <label>Salaries</label>
                <input type="number" name="salaries" value="{{ $expense->salaries }}">
                <label>Staff Bonus</label>
                <input type="number" name="staff_bonus" value="{{ $expense->staff_bonus }}">
                <label>Security Expense</label>
                <input type="number" name="security_expense" value="{{ $expense->security_expense }}">
                <label>Marketing Expense</label>
                <input type="number" name="marketing_expense" value="{{ $expense->marketing_expense }}">
                <label>Taxes</label>
                <input type="number" name="taxes" value="{{ $expense->taxes }}">
                <label>Other</label>
                <input type="number" name="other" value="{{ $expense->other }}">
                <button type="submit" class="btn btn-primary">Update Expense</button>
            </form>
        </div>
    </div>

    @include('admin.js')
</body>
</html>
