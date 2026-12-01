<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaundryKu - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-primary: #1565C0;
            --color-bg: #F4F6F8;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--color-bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .login-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            width: 100%;
            max-width: 420px;
            padding: 2.5rem 2rem;
        }

        .login-title {
            color: var(--color-primary);
            font-weight: 700;
            font-size: 1.6rem;
            text-align: center;
            margin-bottom: 1.75rem;
        }

        .form-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #4A5568;
            margin-bottom: 0.4rem;
        }

        .form-control {
            border: 1px solid #CBD5E0;
            border-radius: 8px;
            padding: 0.65rem 0.9rem;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.15);
        }

        .btn-login {
            background-color: var(--color-primary);
            color: #ffffff;
            font-weight: 600;
            padding: 0.75rem;
            border-radius: 8px;
            border: none;
            width: 100%;
            margin-top: 1rem;
            transition: background-color 0.2s;
        }

        .btn-login:hover {
            background-color: #0D47A1;
            color: #ffffff;
        }

        .demo-hint {
            background: #E3F2FD;
            border-radius: 8px;
            padding: 0.75rem;
            margin-top: 1.5rem;
            font-size: 0.82rem;
            color: #1565C0;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h2 class="login-title">LaundryKu - Login</h2>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2 px-3 small" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small" role="alert">
                {{ $errors->first() }}
                <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username', 'admin') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" value="admin" required>
            </div>

            <button type="submit" class="btn btn-login">
                Masuk
            </button>
        </form>

        <div class="demo-hint">
            <i class="bi bi-info-circle me-1"></i> Akun bawaan: Username <strong>admin</strong> | Password <strong>admin</strong>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
