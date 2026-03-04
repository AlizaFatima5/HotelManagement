<!DOCTYPE html>
<html>
<head>
    <base href="/public">
    @include('admin.css')
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #111; /* Dark background */
            color: #f1f1f1; /* Light text for readability */
            margin: 0;
            padding: 0;
        }

        .page-content {
            padding: 40px 20px;
            max-width: 700px;
            margin: 0 auto;
        }

        h2 {
            text-align: center;
            color: #f1f1f1;
            margin-bottom: 30px;
        }

        /* Alert */
        .alert-success {
            padding: 12px 15px;
            background-color: #28a745;
            color: #fff;
            border-radius: 6px;
            text-align: center;
            margin-bottom: 20px;
        }

        /* Form */
        form {
            background: #1a1a1a; /* Slightly lighter than body */
            padding: 30px 25px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.5);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #ddd;
        }

        .form-group input[type="text"],
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #444;
            border-radius: 6px;
            background-color: #222;
            color: #f1f1f1;
            font-size: 15px;
            transition: 0.3s;
            box-sizing: border-box;
        }

        .form-group input[type="text"]:focus,
        .form-group textarea:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 8px rgba(0,123,255,0.3);
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .btn-primary {
            display: inline-block;
            background-color: #007bff;
            color: #fff;
            padding: 12px 25px;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        @media (max-width: 768px) {
            .page-content {
                padding: 20px 15px;
            }
            .btn-primary {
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
        <h2>Mail sent to {{$data->name}}</h2>

        <br><br><br>
        <form action="{{url('mail',$data->id)}}" method="POST">
            @csrf

            <div class="form-group">
                <label>Greetings</label>
                <input type="text" name="greetings" required>
            </div>

            <div class="form-group">
                <label>Main Body</label>
                <textarea name="body" required></textarea>
            </div>

            <div class="form-group">
                <label>Action Text</label>
                <input type="text" name="action_text" required>
            </div>

            <div class="form-group">
                <label>Action URL</label>
                <input type="text" name="action_url" required>
            </div>

            <div class="form-group">
                <label>End Line</label>
                <input type="text" name="endline" required>
            </div>

            <input class="btn btn-primary" type="submit" value="Send Mail">
        </form>
    </div>

    @include('admin.js')
</body>
</html>
