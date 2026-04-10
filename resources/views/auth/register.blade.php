<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Perpustakaan Digital Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #0F172A;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.3), transparent 70%);
            top: -200px; left: -200px;
            animation: floatBg 8s ease-in-out infinite;
        }
        body::after {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.2), transparent 70%);
            bottom: -200px; right: -200px;
            animation: floatBg 10s ease-in-out infinite reverse;
        }
        @keyframes floatBg { 0%, 100% { transform: translate(0) scale(1); } 50% { transform: translate(50px, 30px) scale(1.1); } }

        .register-container { position: relative; z-index: 10; width: 100%; max-width: 500px; padding: 20px; }
        .register-card {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(51, 65, 85, 0.5);
            border-radius: 24px;
            padding: 40px 40px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.4);
            animation: fadeInUp 0.8s ease;
        }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

        .register-brand { text-align: center; margin-bottom: 32px; }
        .register-brand .brand-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, #4F46E5, #7C3AED);
            border-radius: 18px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 30px; color: white; margin-bottom: 16px;
            box-shadow: 0 8px 30px rgba(79, 70, 229, 0.4);
        }
        .register-brand h2 { font-size: 22px; font-weight: 800; color: #F1F5F9; margin-bottom: 4px; }
        .register-brand p { font-size: 14px; color: #64748B; }

        .form-group { position: relative; margin-bottom: 18px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #94A3B8; margin-bottom: 6px; }
        .form-group input, .form-group select {
            width: 100%; padding: 14px 16px 14px 44px;
            background: #0F172A; border: 2px solid #334155; border-radius: 12px;
            color: #F1F5F9; font-size: 14px; font-family: 'Inter', sans-serif;
            transition: all 0.3s;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none; border-color: #4F46E5; box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
        }
        .form-group input::placeholder { color: #475569; }
        .form-group .input-icon {
            position: absolute; left: 16px; bottom: 16px;
            color: #64748B; font-size: 16px;
        }
        .form-group select { padding-left: 44px; appearance: none; }
        .form-group select option { background: #0F172A; color: #F1F5F9; }

        .btn-register {
            width: 100%; padding: 16px;
            background: linear-gradient(135deg, #4F46E5, #7C3AED);
            color: white; border: none; border-radius: 14px;
            font-size: 16px; font-weight: 700; font-family: 'Inter', sans-serif;
            cursor: pointer; transition: all 0.3s;
            margin-top: 8px;
        }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(79, 70, 229, 0.5); }

        .register-footer { text-align: center; margin-top: 24px; color: #64748B; font-size: 14px; }
        .register-footer a { color: #818CF8; text-decoration: none; font-weight: 600; }
        .register-footer a:hover { color: #A5B4FC; }

        .alert-register {
            background: rgba(244, 63, 94, 0.15); border: 1px solid rgba(244, 63, 94, 0.3);
            border-radius: 12px; padding: 14px 18px; color: #F43F5E;
            font-size: 13px; margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <div class="register-brand">
                <div class="brand-icon"><i class="bi bi-person-plus-fill"></i></div>
                <h2>Daftar Anggota</h2>
                <p>Buat akun baru untuk mengakses perpustakaan</p>
            </div>

            @if($errors->any())
                <div class="alert-register">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ url('/register') }}">
                @csrf
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required>
                    <i class="bi bi-person input-icon"></i>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="contoh@email.com" value="{{ old('email') }}" required>
                    <i class="bi bi-envelope input-icon"></i>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <select name="kelas" required>
                        <option value="">Pilih Kelas</option>
                        <option value="X RPL 1" {{ old('kelas') == 'X RPL 1' ? 'selected' : '' }}>X RPL 1</option>
                        <option value="X RPL 2" {{ old('kelas') == 'X RPL 2' ? 'selected' : '' }}>X RPL 2</option>
                        <option value="XI RPL 1" {{ old('kelas') == 'XI RPL 1' ? 'selected' : '' }}>XI RPL 1</option>
                        <option value="XI RPL 2" {{ old('kelas') == 'XI RPL 2' ? 'selected' : '' }}>XI RPL 2</option>
                        <option value="XII RPL 1" {{ old('kelas') == 'XII RPL 1' ? 'selected' : '' }}>XII RPL 1</option>
                        <option value="XII RPL 2" {{ old('kelas') == 'XII RPL 2' ? 'selected' : '' }}>XII RPL 2</option>
                    </select>
                    <i class="bi bi-mortarboard input-icon"></i>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter" required>
                    <i class="bi bi-lock input-icon"></i>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
                    <i class="bi bi-lock-fill input-icon"></i>
                </div>

                <button type="submit" class="btn-register">
                    <i class="bi bi-person-check me-2"></i> Daftar Sekarang
                </button>
            </form>

            <div class="register-footer">
                Sudah punya akun? <a href="{{ url('/login') }}">Masuk</a>
            </div>
        </div>
    </div>
</body>
</html>
