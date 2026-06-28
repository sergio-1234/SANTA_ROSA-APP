<!-- santarosa/views/pedido/historial.php -->
<?php include '../views/layouts/header.php'; ?>

<div class="container py-3">
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="text-secondary fw-bold">
                <i class="fas fa-box text-primary me-2"></i>Mis Pedidos Hechos
            </h2>
            <p class="text-muted small">Consulte y descargue el PDF original de las órdenes que ha enviado para despacho.</p>
        </div>
        <div class="col-auto">
            <a href="index.php" class="btn btn-primary btn-sm px-3 shadow-sm">
                <i class="fas fa-arrow-left me-1"></i>Volver al Catálogo
            </a>
        </div>
    </div>

    <!-- Tabla del Historial de Pedidos -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center py-3" style="width: 100px;">N° Pedido</th>
                            <th class="py-3">Fecha de Envío</th>
                            <!-- Columnas de Subtotal e IVA eliminadas según solicitud -->
                            <th class="text-end py-3">Total ($)</th>
                            <th class="text-end py-3">Total (Bs)</th>
                            <th class="text-center py-3">Estatus Pedido</th>
                            <th class="text-center py-3" style="width: 150px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pedidos)): ?>
                            <?php foreach ($pedidos as $ped): 
                                $total_bs = $ped['total_general_usd'] * $ped['tasa_historica'];
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-dark">
                                    #<?php echo str_pad($ped['id'], 5, "0", STR_PAD_LEFT); ?>
                                </td>
                                <td>
                                    <i class="far fa-clock text-muted me-2"></i>
                                    <?php echo date('d/m/Y h:i A', strtotime($ped['fecha_pedido'])); ?>
                                </td>
                                <td class="text-end fw-bold text-primary">
                                    $<?php echo number_format($ped['total_general_usd'], 2); ?>
                                </td>
                                <td class="text-end fw-semibold text-secondary">
                                    Bs. <?php echo number_format($total_bs, 2, ',', '.'); ?>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        // Clasificar estatus y asignar badge correcto de Bootstrap
                                        switch ($ped['estatus']) {
                                            case 'en_preparacion':
                                                echo '<span class="badge bg-warning text-dark"><i class="fas fa-boxes me-1"></i>En Preparación</span>';
                                                break;
                                            case 'pendiente_pago':
                                                echo '<span class="badge bg-secondary"><i class="fas fa-hand-holding-usd me-1"></i>Pendiente Pago</span>';
                                                break;
                                            case 'pagado':
                                                echo '<span class="badge bg-success"><i class="fas fa-check-double me-1"></i>Pagado</span>';
                                                break;
                                            case 'entregado':
                                                echo '<span class="badge bg-info text-dark"><i class="fas fa-truck-moving me-1"></i>Entregado</span>';
                                                break;
                                            case 'cancelado':
                                                echo '<span class="badge bg-danger"><i class="fas fa-times me-1"></i>Cancelado</span>';
                                                break;
                                            default:
                                                echo '<span class="badge bg-light text-dark">Sin estatus</span>';
                                                break;
                                        }
                                    ?>
                                </td>
                                <td class="text-center">
                                    <a href="index.php?c=Pedido&a=verPdf&id=<?php echo $ped['id']; ?>" 
                                       class="btn btn-outline-primary btn-sm shadow-sm px-3" title="Descargar PDF original">
                                        <i class="fas fa-file-pdf me-1"></i> Ver PDF
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <!-- Ajustamos el colspan a 6 para que coincida con las nuevas columnas -->
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-shopping-basket fa-3x mb-3 d-block text-secondary"></i>
                                    <h5>No posee pedidos registrados en su cuenta</h5>
                                    <p class="small">Agregue artículos de oficina, proceda al carrito y seleccione la opción "Generar Pedido" para iniciar su compra.</p>
                                    <a href="index.php" class="btn btn-primary btn-sm px-4 mt-2">Ir a comprar</a>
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