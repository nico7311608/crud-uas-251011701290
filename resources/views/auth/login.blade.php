@extends('layouts.app')
@section('title', 'Login Admin')

@push('styles')

\<style>     body {         min-height: 100vh;         background: linear-gradient(135deg, #0d6efd, #6610f2);         background-attachment: fixed;     }      .login-wrapper {         min-height: 85vh;         display: flex;         align-items: center;         justify-content: center;     }      .login-card {         width: 100%;         max-width: 420px;         border: none;         border-radius: 20px;         overflow: hidden;         box-shadow: 0 20px 50px rgba(0,0,0,.2);     }      .login-header {         background: linear-gradient(135deg, #0d6efd, #6610f2);         color: white;         text-align: center;         padding: 35px 20px;     }      .login-icon {         font-size: 65px;         margin-bottom: 10px;     }      .login-header h3 {         font-weight: 700;         margin-bottom: 8px;     }      .login-header p {         margin: 0;         opacity: .8;     }      .login-body {         padding: 35px;         background: white;     }      .form-control {         border-radius: 10px;         padding: 12px;     }      .btn-login {         background: linear-gradient(135deg, #0d6efd, #6610f2);         color: white;         border: none;         border-radius: 10px;         padding: 12px;         font-weight: 600;         transition: .3s;     }      .btn-login\:hover {         color: white;         transform: translateY(-2px);         box-shadow: 0 5px 15px rgba(102,16,242,.3);     } \</style>

@endpush

@section('content')

\<div class="login-wrapper">
&#x20;   \<div class="login-card">

```
    <div class="login-header">
        <div class="login-icon">
            <i class="bi bi-p-square-fill"></i>
        </div>
        <h3>Login Admin</h3>
        <p>Sistem Informasi Parkir Kendaraan</p>
    </div>

    <div class="login-body">

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-person"></i>
                    </span>
                    <input type="text" name="username"
                        value="{{ old('username') }}"
                        class="form-control @error('username') is-invalid @enderror"
                        placeholder="Masukkan username"
                        autofocus>
                </div>
                @error('username')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan password">
                </div>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="alert alert-info small rounded-3">
                <i class="bi bi-info-circle"></i>
                Akun demo: <strong>admin / password123</strong>
            </div>

            <button type="submit" class="btn btn-login w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Login Sekarang
            </button>

            <div class="text-center mt-4">
                <a href="{{ url('/') }}" class="text-decoration-none small">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>

        </form>
    </div>

</div>
```

\</div>

<script>
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key.toLowerCase() === 'p') {
            e.preventDefault();
            alert('Halaman ini tidak dapat dicetak!');
        }
    });
</script>
@endsection
