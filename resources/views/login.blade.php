<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Java Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
       body { 
    background-color: #EAF0E4;
    height: 100vh; 
    display: flex;
    justify-content: center;
    align-items: center; 
    margin: 0;
    }

    html, body {
        overflow: hidden;
    }

    .login-container {
        width: 380px;
        background: #D1EDD5;
        padding: 25px 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        margin: 0;
    }

    .logo {
        width: 80px;
        border-radius: 50%;
        margin-bottom: 15px;
    }

    .btn-success { 
        background-color: #3A6357; 
        border: none; 
        width: 100%; 
    }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">
        </div>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" name="username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" required>
            </div>

            <button type="submit" class="btn btn-success">Login</button>
        </form>

        <div class="mt-3 text-center">
            <p>Login hanya untuk admin</p>
            <a href="/" class="text-decoration-none">Kembali Ke Home 🏠</a>
        </div>
    </div>
</body>
</html>
