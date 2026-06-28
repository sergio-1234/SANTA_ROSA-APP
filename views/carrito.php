<!-- santarosa/views/carrito.php -->
<?php include 'layouts/header.php'; ?>

<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="text-secondary fw-bold"><i class="fas fa-shopping-cart text-primary me-2"></i> Mi Carrito</h2>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <div class="alert alert-info d-inline-block py-2 mb-0 border-info shadow-sm">
            <i class="fas fa-exchange-alt me-2"></i> <strong>Tasa BCV:</strong> Bs. <?php echo number_format($tasa_bcv, 2, ',', '.'); ?>
        </div>
    </div>
</div>

<?php if (isset($_GET['loaded']) && $_GET['loaded'] == '1'): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-check-circle me-2"></i> <strong>¡Cotización cargada!</strong> Los productos se han actualizado a los precios y tasas vigentes de hoy.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (!empty($carrito)): ?>
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3 ps-3">Código</th>
                            <th class="py-3">Producto</th>
                            <th class="text-center py-3">Precio Unit. ($)</th>
                            <th class="text-center py-3">Cantidad</th>
                            <th class="text-end py-3">Subtotal ($)</th>
                            <th class="text-center py-3 pe-3">Quitar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $subtotal_exento = 0;
                        $subtotal_gravado = 0;
                        
                        foreach ($carrito as $codigo => $item): 
                            $precio_total_item = $item['precio_usd'] * $item['cantidad'];
                            
                            if ($item['impuesto_porcentaje'] > 0) {
                                $subtotal_gravado += $precio_total_item;
                            } else {
                                $subtotal_exento += $precio_total_item;
                            }
                        ?>
                        <tr>
                            <td class="ps-3"><span class="badge bg-secondary"><?php echo htmlspecialchars($codigo); ?></span></td>
                            <td class="fw-semibold text-dark">
                                <?php echo htmlspecialchars($item['nombre']); ?>
                                <?php if ($item['impuesto_porcentaje'] > 0): ?>
                                    <span class="badge bg-warning text-dark ms-2" style="font-size: 0.7em;">IVA <?php echo number_format($item['impuesto_porcentaje'], 0); ?>%</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">$<?php echo number_format($item['precio_usd'], 2); ?></td>
                            <td class="text-center fw-bold text-primary"><?php echo $item['cantidad']; ?></td>
                            <td class="text-end fw-bold">$<?php echo number_format($precio_total_item, 2); ?></td>
                            <td class="text-center pe-3">
                                <button class="btn btn-outline-danger btn-sm btn-eliminar" data-codigo="<?php echo htmlspecialchars($codigo); ?>" title="Quitar del carrito">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Cálculos Totales -->
    <?php 
        $iva = $subtotal_gravado * 0.16;
        $total_general = $subtotal_exento + $subtotal_gravado + $iva;
        $total_general_bs = $total_general * $tasa_bcv;
    ?>
    <div class="row justify-content-end mb-5">
        <div class="col-md-6 col-lg-5">
            <div class="card border-primary shadow">
                <div class="card-header bg-primary text-white text-center fw-bold">
                    Resumen de Compra
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2 text-muted">
                        <span>Base Exenta:</span>
                        <span>$<?php echo number_format($subtotal_exento, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 text-muted">
                        <span>Base Imponible:</span>
                        <span>$<?php echo number_format($subtotal_gravado, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 text-danger">
                        <span>IVA (16%):</span>
                        <span>$<?php echo number_format($iva, 2); ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-bold fs-5 text-dark">Total a Pagar ($):</span>
                        <span class="fw-bold fs-5 text-primary">$<?php echo number_format($total_general, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between text-secondary">
                        <span class="fw-bold">Equivalente (Bs):</span>
                        <span class="fw-bold">Bs. <?php echo number_format($total_general_bs, 2, ',', '.'); ?></span>
                    </div>
                    
                    <div class="mt-4 d-grid gap-3">
                        <button type="button" class="btn btn-outline-primary py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCotizacion">
                            <i class="fas fa-file-pdf me-2"></i> Generar Cotización
                        </button>
                        <button type="button" class="btn btn-success py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalPedido">
                            <i class="fas fa-check-circle me-2"></i> Generar Pedido
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modales de Confirmación -->
    <div class="modal fade" id="modalCotizacion" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-primary">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-file-invoice me-2"></i> Confirmar Cotización</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fas fa-info-circle text-primary fs-1 mb-3"></i>
                    <p class="fs-5">Se generará un Pdf con su cotización detallada</p>
                </div>
                <div class="modal-footer justify-content-center border-0 pb-4">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Volver</button>
                    <!-- NUEVO: Agregado target="_blank" y el temporizador en JavaScript para redirigir -->
                    <a href="index.php?c=Presupuesto&a=generar" target="_blank" onclick="setTimeout(function(){ window.location.href='index.php'; }, 1500);" class="btn btn-primary px-4">Continuar y Descargar</a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalPedido" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-success">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-box me-2"></i> Confirmar Pedido</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fas fa-truck text-success fs-1 mb-3"></i>
                    <p class="fs-5 mb-1">Su pedido será enviado a Librería Santa Rosa</p>
                    <p class="text-muted small">Nos pondremos en contacto con usted para el despacho y facturación.</p>
                </div>
                <div class="modal-footer justify-content-center border-0 pb-4">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Volver</button>
                    <!-- NUEVO: Agregado target="_blank" y el temporizador en JavaScript para redirigir -->
                    <a href="index.php?c=Pedido&a=generar" target="_blank" onclick="setTimeout(function(){ window.location.href='index.php'; }, 1500);" class="btn btn-success px-4">Procesar Pedido</a>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <div class="card border-0 shadow-sm py-5 mt-4">
        <div class="card-body text-center">
            <i class="fas fa-shopping-basket fa-4x text-muted mb-3"></i>
            <h4 class="text-secondary fw-bold">Tu carrito está vacío</h4>
            <p class="text-muted">Aún no has agregado productos de papelería u oficina.</p>
            <a href="index.php" class="btn btn-primary mt-3 px-4 shadow-sm"><i class="fas fa-store me-2"></i>Volver al Catálogo</a>
        </div>
    </div>
<?php endif; ?>

<?php include 'layouts/footer.php'; ?>