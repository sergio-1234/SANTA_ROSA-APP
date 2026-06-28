<!-- santarosa/views/auth/registro.php -->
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
            padding: 40px 0;
        }
        .register-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            background-color: #ffffff;
            overflow: hidden;
        }
        .brand-header {
            background-color: #111111;
            color: #ffffff;
            padding: 25px;
            text-align: center;
        }
        .form-section {
            padding: 40px;
        }
        .form-control, .form-select {
            padding: 10px 12px;
            border-radius: 8px;
        }
        .btn-register {
            background-color: #28a745;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn-register:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="container" style="max-width: 800px;">
    <div class="card register-card">
        <!-- Cabecera institucional -->
        <div class="brand-header">
            <img src="img/Logo Fondo Negro.jpeg" alt="Logo" class="img-fluid rounded-circle mb-2 shadow-sm" style="max-height: 70px;" onerror="this.onerror=null; this.src='https://via.placeholder.com/70?text=SR'">
            <h4 class="mb-0 fw-bold">Registro de Clientes</h4>
            <p class="small text-white-50 mb-0">Únete a nuestra distinguida red comercial de papelería</p>
        </div>

        <div class="form-section">
            <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center py-2" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <div class="small"><?php echo htmlspecialchars($error); ?></div>
                </div>
            <?php endif; ?>

            <form action="index.php?c=Auth&a=registrar" method="POST">
                <h5 class="fw-bold mb-3 text-secondary border-bottom pb-2"><i class="fas fa-id-card me-2"></i>Datos de la Empresa / Razón Social</h5>
                <div class="row mb-3">
                    <!-- Campo RIF Rediseñado con Combobox -->
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label small text-muted fw-bold">RIF Comercial *</label>
                        <div class="input-group">
                            <select name="rif_prefijo" class="form-select text-center fw-bold bg-light" style="max-width: 85px;" required>
                                <option value="J-">J-</option>
                                <option value="V-">V-</option>
                                <option value="E-">E-</option>
                                <option value="G-">G-</option>
                                <option value="P-">P-</option>
                                <option value="R-">R-</option>
                            </select>
                            <input type="text" name="rif_numero" id="rif_numero" class="form-control" placeholder="12345678-9" required>
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;">Ingrese los 9 dígitos numéricos</small>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label small text-muted fw-bold">Razón Social *</label>
                        <input type="text" name="razon_social" class="form-control" placeholder="Nombre Comercial" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small text-muted fw-bold">Dirección Fiscal</label>
                    <textarea name="direccion" class="form-control" rows="2" placeholder="Dirección completa de la oficina o local"></textarea>
                </div>

                <h5 class="fw-bold mb-3 text-secondary border-bottom pb-2 mt-4"><i class="fas fa-user-tie me-2"></i>Información del Contacto</h5>
                <div class="row mb-3">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label small text-muted fw-bold">Nombre del Contacto *</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted fw-bold">Apellido del Contacto *</label>
                        <input type="text" name="apellido" class="form-control" placeholder="Apellido" required>
                    </div>
                </div>

                <div class="row mb-4">
                    <!-- Campo Teléfono Rediseñado con Combobox -->
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label small text-muted fw-bold">Teléfono de Contacto</label>
                        <div class="input-group">
                            <select name="tel_prefijo" class="form-select text-center fw-bold bg-light" style="max-width: 95px;">
                                <option value="0414-">0414</option>
                                <option value="0424-">0424</option>
                                <option value="0412-">0412</option>
                                <option value="0422-">0422</option>
                                <option value="0416-">0416</option>
                                <option value="0426-">0426</option>
                                
                            </select>
                            <input type="text" name="tel_numero" id="tel_numero" class="form-control" placeholder="1234567">
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;">Solo 7 dígitos numéricos</small>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label small text-muted fw-bold">Correo Electrónico (Para Login) *</label>
                        <input type="email" name="email" class="form-control" placeholder="correo@empresa.com" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small text-muted fw-bold">Establece tu Contraseña *</label>
                    <input type="password" name="password" class="form-control" placeholder="Mínimo 6 caracteres" required minlength="6">
                </div>

                <div class="d-grid gap-2 mb-3">
                    <button type="submit" class="btn btn-register btn-success text-white shadow-sm">
                        <i class="fas fa-user-plus me-2"></i>Completar Registro
                    </button>
                    <a href="index.php?c=Auth&a=index" class="btn btn-outline-secondary">Cancelar y Volver</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script de Auto-Formateo y Validación en Tiempo Real -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const rifInput = document.getElementById('rif_numero');
    const telInput = document.getElementById('tel_numero');

    // Auto-formateo del RIF: Limita a 9 dígitos numéricos y añade el guion antes del último dígito
    if (rifInput) {
        rifInput.addEventListener('input', function (e) {
            // Elimina inmediatamente cualquier caracter que no sea un número
            let valor = this.value.replace(/\D/g, '');
            
            // Fuerza un máximo estricto de 9 números
            valor = valor.substring(0, 9);
            
            // Auto format: Si el usuario tipeó el último dígito, colocamos el guion visual
            if (valor.length > 8) {
                valor = valor.substring(0, 8) + '-' + valor.substring(8);
            }
            
            this.value = valor;
        });
    }

    // Auto-formateo del Teléfono: Fuerza exclusividad de números y máximo 7 caracteres
    if (telInput) {
        telInput.addEventListener('input', function (e) {
            // Reemplaza letras/símbolos por vacío y corta en 7 caracteres
            this.value = this.value.replace(/\D/g, '').substring(0, 7);
        });
    }
});
</script>

</body>
</html>