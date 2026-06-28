<!-- santarosa/views/auth/login.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome para Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            max-width: 950px;
            width: 100%;
            margin: auto;
        }
        .card-login {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .login-brand-side {
            background-color: #111111; /* Fondo negro para el logo */
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
        }
        .login-form-side {
            background-color: #ffffff;
            padding: 50px 40px;
        }
        .btn-login {
            background-color: #0d6efd;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
        }
        .form-control {
            padding: 12px;
            border-radius: 8px;
            border-color: #dee2e6;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
    </style>
</head>
<body>

<div class="container login-container p-3">
    <div class="card card-login">
        <div class="row g-0">
            <!-- Lateral del Logo (Lado Izquierdo) -->
            <div class="col-md-5 login-brand-side d-none d-md-flex flex-column">
                <div class="mb-4">
                    <img src="img/Logo Fondo Negro.jpeg" alt="Logo Librería Santa Rosa" class="img-fluid rounded mb-3 shadow" style="max-height: 180px; object-fit: contain;" onerror="this.onerror=null; this.src='https://via.placeholder.com/200?text=Santa+Rosa'">
                </div>
                <h3 class="fw-bold mb-3">Librería Santa Rosa</h3>
                <!-- Texto Ajustado: Mayor tamaño (fs-5), color claro (text-white-50) y mejor espaciado -->
                <p class="text-white-50 px-4 fs-5" style="line-height: 1.6;">
                    48 años ofreciendo las mejores soluciones en artículos escolares, de oficina y papelería.
                </p>
                <div class="mt-4 text-secondary fs-4">
                    <i class="fas fa-file-invoice me-3"></i> <i class="fas fa-paperclip me-3"></i> <i class="fas fa-pencil-alt"></i>
                </div>
            </div>
            
            <!-- Lateral del Formulario (Lado Derecho) -->
            <div class="col-md-7 login-form-side">
                <div class="d-md-none text-center mb-4">
                    <img src="img/Logo Fondo Negro.jpeg" alt="Logo" class="img-fluid rounded mb-2 shadow-sm" style="max-height: 80px;" onerror="this.onerror=null; this.src='https://via.placeholder.com/80?text=SR'">
                    <h4 class="fw-bold text-dark">Librería Santa Rosa</h4>
                </div>

                <h3 class="fw-bold text-dark mb-2">¡Hola, Bienvenido!</h3>
                <p class="text-muted mb-4">Ingresa a tu cuenta para explorar nuestro catálogo interactivo.</p>

                <!-- Alertas Flash -->
                <?php if ($error): ?>
                    <div class="alert alert-danger d-flex align-items-center py-2" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <div class="small"><?php echo htmlspecialchars($error); ?></div>
                    </div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success d-flex align-items-center py-2" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <div class="small"><?php echo htmlspecialchars($success); ?></div>
                    </div>
                <?php endif; ?>

                <form action="index.php?c=Auth&a=login" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Correo Electrónico</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control border-start-0" placeholder="ejemplo@correo.com" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="recuerdame">
                            <label class="form-check-label text-muted small" for="recuerdame">Recuérdame</label>
                        </div>
                        <a href="index.php?c=Auth&a=recuperarView" class="text-primary text-decoration-none small fw-semibold">¿Olvidaste tu contraseña?</a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-login w-100 text-white shadow-sm mb-3">
                        <i class="fas fa-sign-in-alt me-2"></i>Ingresar al Catálogo
                    </button>
                    
                    <p class="text-center text-muted small mb-0">
                        ¿No tienes una cuenta de cliente? 
                        <a href="index.php?c=Auth&a=registroView" class="text-primary text-decoration-none fw-bold">Regístrate aquí</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>