<?php
// santarosa/views/layouts/header.php
// Iniciamos la sesión de manera segura y preventiva si aún no se ha iniciado
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo) ? $titulo : 'Librería Santa Rosa'; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para Iconos de Oficina -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="bg-light">

<!-- Barra de Navegación -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="fas fa-paperclip me-2"></i> Librería Santa Rosa
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarText">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">
                        <i class="fas fa-store me-1"></i> Catálogo
                    </a>
                </li>
                
                <!-- Botones de Historial: Visibles con total garantía para usuarios logueados -->
                <?php if (isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white px-3" href="index.php?c=Presupuesto&a=historial">
                            <i class="fas fa-file-invoice-dollar me-1 text-warning"></i> Mis Cotizaciones
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white px-3" href="index.php?c=Pedido&a=historial">
                            <i class="fas fa-box me-1 text-warning"></i> Mis Pedidos
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center flex-wrap gap-2 text-white">
                <?php if (isset($_SESSION['usuario_nombre'])): ?>
                    <span class="me-3 small">
                        <i class="fas fa-user-circle me-1 text-light"></i> Hola, <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong>
                    </span>
                <?php endif; ?>

                <!-- Botón de Carrito -->
                <button class="btn btn-light position-relative me-2" id="btn-ver-carrito" onclick="window.location.href='index.php?c=Carrito&a=ver'">
                    <i class="fas fa-shopping-cart text-primary"></i> Carrito
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="contador-carrito">
                        <?php echo isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : '0'; ?>
                    </span>
                </button>

                <!-- Control de Acceso visual de sesión -->
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <a href="index.php?c=Auth&a=logout" class="btn btn-outline-light btn-sm px-3 shadow-sm border-0">
                        <i class="fas fa-sign-out-alt me-1"></i> Salir
                    </a>
                <?php else: ?>
                    <a href="index.php?c=Auth&a=index" class="btn btn-outline-light btn-sm px-3 shadow-sm border-0">
                        <i class="fas fa-sign-in-alt me-1"></i> Ingresar
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Contenedor Principal de Vistas -->
<div class="container">