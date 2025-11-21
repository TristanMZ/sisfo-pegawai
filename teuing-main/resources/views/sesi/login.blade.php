<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-card {
            background: white;
            border-radius: 30px;
            padding: 60px 50px;
            box-shadow: 0 25px 70px rgba(0,0,0,0.3);
            max-width: 450px;
            width: 100%;
        }

        .login-title {
            text-align: center;
            margin-bottom: 40px;
            color: #5a5a5a;
            font-weight: 400;
            font-size: 28px;
        }

        .form-control {
            border-radius: 50px;
            padding: 18px 25px;
            border: none;
            background-color: #e8f0fe;
            font-size: 15px;
            margin-bottom: 25px;
        }

        .form-control:focus {
            outline: none;
            background-color: #d9e7fc;
            box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.1);
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border: none;
            padding: 18px;
            font-weight: 500;
            border-radius: 50px;
            color: white;
            font-size: 16px;
            margin-top: 15px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(78, 115, 223, 0.5);
        }

        .alert {
            border-radius: 15px;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h3 class="login-title">Selamat Datang</h3>
        
        @if(Session::has('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif

        @if(Session::has('error'))
            <div class="alert alert-danger">
                {{ Session::get('error') }}
            </div>
        @endif

        <form action="/login" method="POST">
    @csrf
    <input type="email" class="form-control" name="email" 
           placeholder="admin@gmail.com" 
           value="{{ Session::get('email') }}" required>
    
    <input type="password" class="form-control" name="password" 
           placeholder="•••••" required>

    <button type="submit" class="btn-login">Login</button>
</form>
</body>
</html>