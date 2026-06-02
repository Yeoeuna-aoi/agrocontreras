<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroContreras — Crear Cuenta</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .slideshow { position: fixed; inset: 0; z-index: 0; }

        .slide {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
        }

        .slide.active { opacity: 1; }
        .slide:nth-child(1) { background-image: url('/images/agro-bg1.png'); }
        .slide:nth-child(2) { background-image: url('/images/agro-bg2.png'); }
        .slide:nth-child(3) { background-image: url('/images/agro-bg3.png'); }
        .slide:nth-child(4) { background-image: url('/images/agro-bg4.png'); }

        .overlay {
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, rgba(0,40,10,0.62) 0%, rgba(10,60,20,0.55) 100%);
            z-index: 1;
        }

        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            padding: 16px;
        }

        .card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 24px 70px rgba(0,0,0,0.35), 0 4px 18px rgba(0,0,0,0.20);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #2e7d32, #66bb6a);
            padding: 30px 32px 22px;
            text-align: center;
        }

        .brand-icon {
            width: 62px;
            height: 62px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            border: 2px solid rgba(255,255,255,0.35);
        }

        .brand-icon i { font-size: 26px; color: #fff; }
        .brand-name { font-size: 1.55rem; font-weight: 700; color: #fff; }

        .brand-sub {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.82);
            font-weight: 400;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .slide-dots {
            display: flex;
            justify-content: center;
            gap: 6px;
            margin-top: 14px;
        }

        .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: rgba(255,255,255,0.35);
            transition: background 0.4s, transform 0.4s;
        }

        .dot.active { background: #fff; transform: scale(1.35); }

        .card-body { padding: 28px 32px 24px; }

        .card-body h5 {
            font-size: 0.95rem;
            font-weight: 500;
            color: #666;
            margin-bottom: 22px;
        }

        .alert-error {
            background: #fdecea;
            border-left: 4px solid #e53935;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 18px;
            font-size: 0.855rem;
            color: #c62828;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .field-group { margin-bottom: 16px; }

        .field-wrapper {
            display: flex;
            align-items: center;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            background: #fafafa;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .field-wrapper:focus-within {
            border-color: #66bb6a;
            box-shadow: 0 0 0 3px rgba(102,187,106,0.15);
            background: #fff;
        }

        .field-icon {
            width: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #bbb;
            font-size: 14px;
            flex-shrink: 0;
            transition: color 0.2s;
        }

        .field-wrapper:focus-within .field-icon { color: #4caf50; }

        .field-wrapper input {
            flex: 1;
            border: none;
            background: transparent;
            padding: 13px 14px 13px 0;
            font-size: 0.9rem;
            font-family: 'Poppins', sans-serif;
            color: #333;
            outline: none;
        }

        .field-wrapper input::placeholder { color: #bbb; }

        .error-field {
            color: #e53935;
            font-size: 0.75rem;
            margin-top: -10px;
            margin-bottom: 10px;
            padding-left: 4px;
        }

        .login-link {
            text-align: right;
            margin-bottom: 20px;
        }

        .login-link a {
            font-size: 0.75rem;
            color: #999;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 500;
            transition: color 0.2s;
        }

        .login-link a:hover { color: #4caf50; }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #e65100, #ffa726);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 0.9rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
            box-shadow: 0 4px 16px rgba(230,81,0,0.32);
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 22px rgba(230,81,0,0.42);
        }

        .btn-login:active { transform: translateY(0); }

        .card-footer {
            text-align: center;
            padding: 12px 32px 18px;
            font-size: 0.72rem;
            color: #ccc;
            border-top: 1px solid #f5f5f5;
        }
    </style>
</head>
<body>

<div class="slideshow">
    <div class="slide active"></div>
    <div class="slide"></div>
    <div class="slide"></div>
    <div class="slide"></div>
</div>
<div class="overlay"></div>

<div class="login-wrapper">
    <div class="card">

        <div class="card-header">
            <div class="brand-icon">
                <i class="fas fa-seedling"></i>
            </div>
            <div class="brand-name">AgroContreras</div>
            <div class="brand-sub">Manager</div>
            <div class="slide-dots">
                <div class="dot active"></div>
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>
        </div>

        <div class="card-body">
            <h5>Crear nueva cuenta</h5>

            @if(session('error'))
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('register.web') }}" method="POST">
                @csrf

                <div class="field-group">
                    <div class="field-wrapper">
                        <div class="field-icon"><i class="fas fa-user"></i></div>
                        <input type="text" name="name"
                               placeholder="Nombre completo"
                               value="{{ old('name') }}" required>
                    </div>
                </div>
                @error('name')
                    <div class="error-field"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror

                <div class="field-group">
                    <div class="field-wrapper">
                        <div class="field-icon"><i class="fas fa-envelope"></i></div>
                        <input type="email" name="email"
                               placeholder="Correo electrónico"
                               value="{{ old('email') }}" required>
                    </div>
                </div>
                @error('email')
                    <div class="error-field"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror

                <div class="field-group">
                    <div class="field-wrapper">
                        <div class="field-icon"><i class="fas fa-lock"></i></div>
                        <input type="password" name="password"
                               placeholder="Contraseña (mín. 6 caracteres)" required>
                    </div>
                </div>
                @error('password')
                    <div class="error-field"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror

                <div class="field-group">
                    <div class="field-wrapper">
                        <div class="field-icon"><i class="fas fa-lock"></i></div>
                        <input type="password" name="password_confirmation"
                               placeholder="Confirmar contraseña" required>
                    </div>
                </div>

                <div class="login-link">
                    <a href="{{ route('login.form') }}">
                        <i class="fas fa-arrow-left"></i> ¿Ya tienes cuenta? Inicia sesión
                    </a>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-user-plus"></i> Crear Cuenta
                </button>
            </form>
        </div>

        <div class="card-footer">
            AgroContreras &copy; {{ date('Y') }} — Sistema de Gestión Agrícola
        </div>

    </div>
</div>

<script>
    const slides = document.querySelectorAll('.slide');
    const dots   = document.querySelectorAll('.dot');
    let current  = 0;

    function nextSlide() {
        slides[current].classList.remove('active');
        dots[current].classList.remove('active');
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
        dots[current].classList.add('active');
    }

    setInterval(nextSlide, 10000);
</script>

</body>
</html>
