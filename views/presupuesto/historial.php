<!-- santarosa/views/presupuesto/historial.php -->
<?php include '../views/layouts/header.php'; ?>

<div class="container py-3">
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="text-secondary fw-bold">
                <i class="fas fa-file-invoice-dollar text-primary me-2"></i>Mis Cotizaciones
            </h2>
            <p class="text-muted small">Consulte, descargue o cargue sus cotizaciones registradas para generar compras actualizadas.</p>
        </div>
        <div class="col-auto">
            <a href="index.php" class="btn btn-primary btn-sm px-3 shadow-sm">
                <i class="fas fa-arrow-left me-1"></i>Volver al Catálogo
            </a>
        </div>
    </div>

    <!-- Tabla de registros -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center py-3" style="width: 100px;">N° Cotización</th>
                            <th class="py-3">Fecha de Emisión</th>
                            <th class="text-end py-3">Total ($)</th>
                            <th class="text-end py-3">Total (Bs)</th>
                            <th class="text-center py-3">Estatus Cotización</th>
                            <th class="text-center py-3" style="width: 250px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($cotizaciones)): ?>
                            <?php foreach ($cotizaciones as $cot): 
                                // Determinar vigencia comparando el ID de tasa con el ID de la tasa activa actual
                                $esVigente = ($cot['tasa_bcv_id'] == $tasa_actual_id);
                                $total_bs_historico = $cot['total_general_usd'] * $cot['tasa_historica'];
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-dark">
                                    #<?php echo str_pad($cot['id'], 5, "0", STR_PAD_LEFT); ?>
                                </td>
                                <td>
                                    <i class="far fa-calendar-alt text-muted me-2"></i>
                                    <?php echo date('d/m/Y h:i A', strtotime($cot['created_at'])); ?>
                                </td>
                                <td class="text-end fw-bold text-primary">
                                    $<?php echo number_format($cot['total_general_usd'], 2); ?>
                                </td>
                                <td class="text-end text-secondary fw-semibold">
                                    Bs. <?php echo number_format($total_bs_historico, 2, ',', '.'); ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($cot['estatus'] === 'convertido'): ?>
                                        <span class="badge bg-info"><i class="fas fa-sync me-1"></i>Convertido</span>
                                    <?php elseif ($esVigente): ?>
                                        <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Vigente</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i>Vencido</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group gap-1">
                                        <!-- Ver PDF histórico -->
                                        <a href="index.php?c=Presupuesto&a=verPdf&id=<?php echo $cot['id']; ?>" 
                                           class="btn btn-outline-primary btn-sm shadow-sm" title="Descargar PDF Original">
                                            <i class="fas fa-file-pdf"></i> PDF
                                        </a>

                                        <!-- Cargar / Editar Cotización con precios del día -->
                                        <?php if ($cot['estatus'] !== 'convertido'): ?>
                                            <a href="index.php?c=Presupuesto&a=cargarCotizacion&id=<?php echo $cot['id']; ?>" 
                                               class="btn btn-success btn-sm text-white shadow-sm" 
                                               onclick="return confirm('¿Seguro que desea cargar esta cotización? Esto reemplazará los productos actuales en su carrito por los ítems de esta cotización actualizados a precios de hoy.');">
                                                <i class="fas fa-cart-arrow-down"></i> Cargar / Editar
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-secondary btn-sm shadow-sm" disabled title="Convertido a pedido">
                                                <i class="fas fa-lock"></i> No Editable
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3 d-block text-secondary"></i>
                                    <h5>No posee cotizaciones registradas</h5>
                                    <p class="small">Vaya al catálogo interactivo y agregue productos de papelería al carrito para cotizar.</p>
                                    <a href="index.php" class="btn btn-primary btn-sm px-4 mt-2">Cotizar ahora</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../views/layouts/footer.php'; ?>