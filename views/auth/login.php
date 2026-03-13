<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Academia Gym CR10</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Orbitron:wght@400;700&display=swap"
        rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary: #d5023a;
            --primary-dark: #b00130;
            --accent: #6b001d;
            --bg-dark: #050505;
            --text-light: #f8f9fa;
            --glass: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-light);
            overflow: hidden;
            position: relative;
        }

        /* Hero Background with Overlay */
        .bg-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(135deg, rgba(5, 5, 5, 0.9) 0%, rgba(213, 2, 58, 0.4) 100%),
                url('public/uploads/images/gym_premium_bg.png');
            background-size: cover;
            background-position: center;
            filter: brightness(0.6);
            transition: transform 10s ease-in-out;
        }

        body:hover .bg-overlay {
            transform: scale(1.1);
        }

        /* Glowing Orbs */
        .orb {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.5;
            animation: float 20s infinite alternate;
        }

        .orb-1 {
            background: var(--primary-dark);
            top: -100px;
            right: -100px;
        }

        .orb-2 {
            background: var(--accent);
            bottom: -100px;
            left: -100px;
            animation-delay: -10s;
        }

        @keyframes float {
            0% {
                transform: translate(0, 0) scale(1);
            }

            100% {
                transform: translate(50px, 50px) scale(1.2);
            }
        }

        /* Login Card */
        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
            perspective: 1000px;
        }

        .login-card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            padding: 50px 40px;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            text-align: center;
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
            transform-style: preserve-3d;
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card:hover {
            border-color: rgba(213, 2, 58, 0.3);
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.6), 0 0 20px rgba(213, 2, 58, 0.1);
        }

        /* Logo Styling */
        .logo-wrapper {
            position: relative;
            display: inline-block;
            margin-bottom: 30px;
        }

        .login-logo {
            max-width: 120px;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.1);
            padding: 10px;
            border: 1px solid var(--glass-border);
            transition: transform 0.3s ease;
        }

        .logo-wrapper::after {
            content: '';
            position: absolute;
            inset: -5px;
            border-radius: 25px;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            z-index: -1;
            opacity: 0.3;
            filter: blur(10px);
        }

        /* Typography */
        h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 8px;
            background: linear-gradient(to right, #fff, #ffbccd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        p.subtitle {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
            margin-bottom: 35px;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 20px;
            text-align: left;
            position: relative;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 8px;
            display: block;
            margin-left: 5px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.4);
            width: 18px;
            height: 18px;
            transition: color 0.3s;
        }

        .form-control {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--glass-border);
            color: #fff;
            padding: 12px 15px 12px 45px;
            border-radius: 12px;
            height: 50px;
            transition: all 0.3s;
        }

        .form-control:focus {
            background: rgba(0, 0, 0, 0.4);
            border-color: var(--primary);
            box-shadow: 0 0 15px rgba(213, 2, 58, 0.2);
            color: #fff;
        }

        .form-control:focus+.input-icon {
            color: var(--primary);
        }

        /* Button */
        .btn-login {
            background: linear-gradient(45deg, var(--primary-dark), var(--primary));
            border: none;
            color: #fff;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 14px;
            border-radius: 12px;
            width: 100%;
            margin-top: 15px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(213, 2, 58, 0.4);
            filter: brightness(1.1);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Test Credentials Link */
        .btn-test {
            color: rgba(255, 255, 255, 0.4);
            font-size: 13px;
            text-decoration: none;
            margin-top: 25px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: color 0.3s;
            background: none;
            border: none;
        }

        .btn-test:hover {
            color: var(--primary);
        }

        /* Alert styling */
        .alert {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.2);
            color: #ff6b6b;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 25px;
        }

        /* Modal Customization */
        .modal-content {
            background: #111;
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            color: #fff;
        }

        .modal-header {
            border-bottom: 1px solid var(--glass-border);
            padding: 20px 25px;
        }

        .modal-footer {
            border-top: 1px solid var(--glass-border);
        }

        .list-group-item {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            color: #fff;
            margin-bottom: 10px;
            border-radius: 12px !important;
            transition: transform 0.2s;
        }

        .list-group-item:hover {
            transform: scale(1.02);
            background: rgba(255, 255, 255, 0.08);
        }

        .badge-role {
            font-size: 10px;
            padding: 5px 10px;
            border-radius: 20px;
            text-transform: uppercase;
        }
    </style>
</head>

<body>
    <div class="bg-overlay"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <div class="login-container">
        <div class="login-card">
            <div class="logo-wrapper">
                <img src="public/uploads/logo.webp" alt="Logo" class="login-logo">
            </div>

            <h1>ACADEMIA GYM</h1>
            <p class="subtitle">Evoluciona tu potencial</p>

            <?php if (isset($error)): ?>
            <div class="alert">
                <i data-lucide="alert-circle" class="me-2"
                    style="width: 16px; height: 16px; vertical-align: middle;"></i>
                <?php echo $error; ?>
            </div>
            <?php
endif; ?>

            <form method="POST" action="index.php?action=login">
                <div class="form-group">
                    <label class="form-label">Usuario</label>
                    <div class="input-wrapper">
                        <input type="text" name="username" class="form-control" placeholder="Ingresa tu usuario"
                            required autofocus>
                        <i data-lucide="user" class="input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Contraseña</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        <i data-lucide="lock" class="input-icon"></i>
                    </div>
                </div>

                <button type="submit" name="login" class="btn btn-login">
                    Iniciar Sesión
                </button>
            </form>

            <button type="button" class="btn btn-test" data-bs-toggle="modal" data-bs-target="#credencialesModal">
                <i data-lucide="key" style="width: 16px; height: 16px;"></i>
                Credenciales de prueba
            </button>
        </div>
    </div>

    <!-- Modal Credenciales -->
    <div class="modal fade" id="credencialesModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-orbitron">Acceso Rápido</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="list-group">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold">Administrator</div>
                                <small class="text-muted">admin / admin123</small>
                            </div>
                            <span class="badge-role bg-primary text-dark fw-bold">ADMIN</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold">Super User</div>
                                <small class="text-muted">super / super123</small>
                            </div>
                            <span class="badge-role bg-success text-dark fw-bold">SUPER</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold">Shift Leader</div>
                                <small class="text-muted">jefe / jefe123</small>
                            </div>
                            <span class="badge-role bg-warning text-dark fw-bold">JEFE</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold">Employee</div>
                                <small class="text-muted">empleado / emp123</small>
                            </div>
                            <span class="badge-role bg-secondary text-light fw-bold">STAFF</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        lucide.createIcons();

        // Reveal effect on hover
        const card = document.querySelector('.login-card');
        document.addEventListener('mousemove', (e) => {
            const xAxis = (window.innerWidth / 2 - e.pageX) / 25;
            const yAxis = (window.innerHeight / 2 - e.pageY) / 25;
            card.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
        });

        document.addEventListener('mouseleave', () => {
            card.style.transform = `rotateY(0deg) rotateX(0deg)`;
        });
    </script>
</body>

</html>