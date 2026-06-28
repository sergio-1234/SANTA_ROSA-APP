<!-- santarosa/views/auth/recuperar.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .recovery-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            background-color: #ffffff;
            max-width: 500px;
            width: 100%;
            margin: auto;
            overflow: hidden;
        }
        .recovery-header {
            background-color: #111111;
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .form-section {
            padding: 40px;
        }
        .btn-recovery {
            background-color: #0d6efd;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container p-3">
    <div class="card recovery-card">
        <div class="recovery-header">
            <img src="img/Logo Fondo Negro.jpeg" alt="Logo" class="img-fluid rounded mb-2 shadow" style="max-height: 70px;" onerror="this.onerror=null; this.src='https://via.placeholder.com/70?text=SR'">
            <h4 class="mb-0 fw-bold">¿Olvidó su contraseña?</h4>
            <p class="small text-muted mb-0">Le ayudaremos a recuperar el acceso en un par de pasos</p>
        </div>

        <div class="form-section">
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

            <p class="small text-muted mb-4">Ingrese la dirección de correo registrada en su ficha comercial. Le enviaremos un email estructurado con las instrucciones de restablecimiento de forma silenciosa.</p>

            <form action="index.php?c=Auth&a=recuperar" method="POST">
                <div class="mb-4">
                    <label class="form-label small text-muted">Correo Electrónico Comercial</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control border-start-0" placeholder="ejemplo@correo.com" required>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-recovery text-white shadow-sm">
                        <i class="fas fa-paper-plane me-2"></i>Enviar enlace
                    </button>
                    <a href="index.php?c=Auth&a=index" class="btn btn-outline-secondary">Volver al Login</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>