<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #c3ecef, #f9f4f4);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            background-color: #fffafc;
            padding: 2rem;
        }
        .card-title {
            color: #6c63ff;
            text-align: center;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        .btn-primary {
            background-color: #6c63ff;
            border-color: #6c63ff;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background-color: #574fda;
            border-color: #574fda;
        }
        label {
            font-weight: 500;
        }
        .form-control:focus {
            border-color: #6c63ff;
            box-shadow: 0 0 5px rgba(108,99,255,0.5);
        }
        .alert {
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }
        .register-link {
            color: #6c63ff;
            text-decoration: none;
        }
        .register-link:hover {
            text-decoration: underline;
            color: #574fda;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card">
                    <h4 class="card-title">Login</h4>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif

                    <form action="{{ route('login.submit') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mt-2">Login</button>
                    </form>

                    <p class="text-center mt-3 text-muted" style="font-size: 0.9rem;">
                        Belum punya akun?
                        <a href="{{ route('register.create') }}" class="register-link">Daftar</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
