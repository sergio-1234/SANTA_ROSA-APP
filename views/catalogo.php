<!-- santarosa/views/catalogo.php -->
<?php include 'layouts/header.php'; ?>

<!-- Contenedor del Catálogo Principal -->
<div class="container py-2">
    <!-- Encabezado del catálogo, Barra de Búsqueda y Tasa BCV -->
    <div class="row align-items-center mb-4 g-3">
        <div class="col-lg-4 col-md-12">
            <h2 class="text-secondary mb-0 fw-bold">
                <i class="fas fa-boxes text-primary me-2"></i>Catálogo de Productos
            </h2>
        </div>
        
        <!-- BARRA DE BÚSQUEDA -->
        <div class="col-lg-5 col-md-7">
            <form action="index.php" method="GET" class="m-0">
                <!-- Mantener el controlador y la acción del Framework MVC en GET -->
                <input type="hidden" name="c" value="Catalogo">
                <input type="hidden" name="a" value="index">
                
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-white border-primary text-primary">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" name="buscar" class="form-control border-primary" 
                           placeholder="Buscar por nombre o código interno..." 
                           value="<?php echo htmlspecialchars($busqueda ?? ''); ?>">
                    <?php if(!empty($busqueda)): ?>
                        <a href="index.php?c=Catalogo&a=index" class="btn btn-outline-secondary" title="Limpiar búsqueda">
                            <i class="fas fa-times"></i>
                        </a>
                    <?php endif; ?>
                    <button class="btn btn-primary px-4" type="submit">Buscar</button>
                </div>
            </form>
        </div>

        <!-- Tasa del Día -->
        <div class="col-lg-3 col-md-5 text-end">
            <div class="alert alert-info d-flex align-items-center justify-content-center py-2 mb-0 border-info shadow-sm">
                <i class="fas fa-exchange-alt me-2 fs-5"></i> 
                <span><strong>Tasa BCV:</strong> Bs. <?php echo number_format($tasa_bcv, 2, ',', '.'); ?></span>
            </div>
        </div>
    </div>

    <!-- Indicador de Búsqueda Activa -->
    <?php if (!empty($busqueda)): ?>
        <div class="alert alert-light border border-secondary text-center mb-4 py-2">
            <i class="fas fa-info-circle text-secondary me-2"></i>
            Resultados de búsqueda para: <strong class="text-primary">"<?php echo htmlspecialchars($busqueda); ?>"</strong> 
            <span class="badge bg-secondary ms-2"><?php echo $total_productos; ?> encontrados</span>
        </div>
    <?php endif; ?>

    <!-- Cuadrícula de Productos -->
    <div class="row">
        <?php if (!empty($productos)): ?>
            <?php foreach ($productos as $producto): ?>
                <?php 
                    $precio_usd = $producto['precio_usd'];
                    $precio_bs = $precio_usd * $tasa_bcv;
                ?>
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card h-100 shadow-sm border-0 card-producto">
                        <!-- Identificadores superiores -->
                        <div class="d-flex justify-content-between align-items-center p-3 pb-0">
                            <span class="badge bg-dark">Cod: <?php echo htmlspecialchars($producto['codigo_interno']); ?></span>
                            <?php if ($producto['impuesto_porcentaje'] > 0): ?>
                                <span class="badge bg-warning text-dark"><i class="fas fa-plus me-1"></i>IVA 16%</span>
                            <?php else: ?>
                                <span class="badge bg-success"><i class="fas fa-check me-1"></i>Exento</span>
                            <?php endif; ?>
                        </div>

                        <!-- Imagen del producto con protección antibucle -->
                        <div class="text-center p-3">
                            <img src="img/<?php echo htmlspecialchars($producto['imagen_url']); ?>" 
                                 class="img-fluid rounded" 
                                 style="max-height: 180px; object-fit: contain; width: 100%;"
                                 alt="<?php echo htmlspecialchars($producto['nombre']); ?>" 
                                 onerror="this.onerror=null; this.src='https://via.placeholder.com/300x250?text=Papeleria+Santa+Rosa'">
                        </div>
                        
                        <div class="card-body d-flex flex-column pt-0">
                            <h6 class="card-title fw-bold text-dark text-truncate mb-1" title="<?php echo htmlspecialchars($producto['nombre']); ?>">
                                <?php echo htmlspecialchars($producto['nombre']); ?>
                            </h6>
                            <p class="card-text small text-muted flex-grow-1 mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo htmlspecialchars($producto['descripcion']); ?>
                            </p>
                            
                            <!-- Precios -->
                            <div class="mb-3 bg-light p-2 rounded text-center border">
                                <h4 class="text-primary fw-bold mb-0">$<?php echo number_format($precio_usd, 2); ?></h4>
                                <span class="text-secondary small fw-semibold">Equivale a: Bs. <?php echo number_format($precio_bs, 2, ',', '.'); ?></span>
                            </div>
                            
                            <!-- Controles de cantidad (Spinner manual/botones) -->
                            <div class="mt-auto">
                                <div class="input-group mb-2 shadow-sm">
                                    <button class="btn btn-outline-secondary btn-minus" type="button" data-codigo="<?php echo $producto['codigo_interno']; ?>">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" 
                                           class="form-control text-center input-cantidad" 
                                           id="cantidad-<?php echo $producto['codigo_interno']; ?>" 
                                           value="1" min="1" max="<?php echo $producto['stock']; ?>">
                                    <button class="btn btn-outline-secondary btn-plus" type="button" data-codigo="<?php echo $producto['codigo_interno']; ?>">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <button class="btn btn-primary w-100 btn-agregar shadow-sm" 
                                        data-codigo="<?php echo $producto['codigo_interno']; ?>">
                                    <i class="fas fa-shopping-basket me-2"></i>Agregar al Carrito
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 py-5">
                <div class="card text-center shadow-sm border-0 py-5 bg-white">
                    <div class="card-body">
                        <i class="fas fa-search-minus fa-4x text-muted mb-3"></i>
                        <h4 class="text-secondary fw-bold">No se encontraron artículos</h4>
                        <p class="text-muted">No existen productos que coincidan con la búsqueda actual o no hay existencias disponibles.</p>
                        <a href="index.php?c=Catalogo&a=index" class="btn btn-primary px-4 mt-2">
                            <i class="fas fa-sync-alt me-2"></i>Ver catálogo completo
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- CONTROLES DE PAGINACIÓN BOOTSTRAP -->
    <?php if (isset($total_paginas) && $total_paginas > 1): ?>
        <div class="row mt-4">
            <div class="col-12">
                <nav aria-label="Navegación de páginas del catálogo">
                    <ul class="pagination justify-content-center shadow-sm d-inline-flex border rounded p-1 bg-white" style="display: flex; width: fit-content; margin: 0 auto;">
                        
                        <!-- Botón Anterior -->
                        <li class="page-item <?php echo ($pagina_actual <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link border-0 text-primary" href="index.php?c=Catalogo&a=index&buscar=<?php echo urlencode($busqueda); ?>&pagina=<?php echo $pagina_actual - 1; ?>" aria-label="Anterior">
                                <span aria-hidden="true"><i class="fas fa-chevron-left me-1"></i>Anterior</span>
                            </a>
                        </li>
                        
                        <!-- Números de Página -->
                        <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                            <li class="page-item mx-1 <?php echo ($pagina_actual == $i) ? 'active' : ''; ?>">
                                <a class="page-link rounded-circle border-0 text-center d-flex align-items-center justify-content-center" 
                                   style="width: 38px; height: 38px; <?php echo ($pagina_actual == $i) ? 'background-color: #0d6efd; color: white;' : 'color: #0d6efd;'; ?>"
                                   href="index.php?c=Catalogo&a=index&buscar=<?php echo urlencode($busqueda); ?>&pagina=<?php echo $i; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <!-- Botón Siguiente -->
                        <li class="page-item <?php echo ($pagina_actual >= $total_paginas) ? 'disabled' : ''; ?>">
                            <a class="page-link border-0 text-primary" href="index.php?c=Catalogo&a=index&buscar=<?php echo urlencode($busqueda); ?>&pagina=<?php echo $pagina_actual + 1; ?>" aria-label="Siguiente">
                                <span aria-hidden="true">Siguiente<i class="fas fa-chevron-right ms-1"></i></span>
                            </a>
                        </li>
                        
                    </ul>
                </nav>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'layouts/footer.php'; ?>