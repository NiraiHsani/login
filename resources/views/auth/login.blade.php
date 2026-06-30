<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Logistik SPPG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 900px;
            width: 90%;
        }
        .login-left {
            padding: 60px 40px;
        }
        .login-right {
            padding: 60px 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
            margin-bottom: 15px;
        }
        .form-control-lg {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 15px;
        }
        .form-control-lg:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 15px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            color: white;
        }
        .btn-login:hover {
            opacity: 0.9;
            color: white;
        }
        @media (max-width: 768px) {
            .login-right {
                display: none;
            }
            .login-left {
                padding: 40px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="row g-0">
            <div class="col-md-6 login-left">
                <div class="logo">
                    <div class="logo-icon">🍽️</div>
                    <h3 class="mt-3">Sistem Logistik SPPG</h3>
                    <p class="text-muted">Silakan login untuk melanjutkan</p>
                </div>
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text" name="username" 
                               class="form-control form-control-lg @error('username') is-invalid @enderror" 
                               placeholder="Masukkan username" 
                               value="{{ old('username') }}" 
                               required autofocus>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" 
                               class="form-control form-control-lg @error('password') is-invalid @enderror" 
                               placeholder="Masukkan password" 
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-login">🔐 LOGIN</button>
                    
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            Default: <code>akuntansi/123</code>, <code>logistik/123</code>, <code>pimpinan/123</code>
                        </small>
                    </div>
                </form>
            </div>
            <div class="col-md-6 login-right d-none d-md-flex">
                <div>
                    <h2 class="fw-bold">Selamat Datang!</h2>
                    <p class="mt-3">Sistem Logistik SPPG</p>
                    <p>Kelola rencana, penerimaan, penggunaan, dan laporan dengan mudah</p>
                    <div class="mt-4">
                        <div class="mb-2">👔 <strong>Pimpinan</strong> - Approval & Laporan</div>
                        <div class="mb-2">💼 <strong>Akuntansi</strong> - Rencana & Laporan</div>
                        <div class="mb-2">📦 <strong>Logistik</strong> - Penerimaan & Penggunaan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>