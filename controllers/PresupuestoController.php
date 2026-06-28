<?php
// santarosa/controllers/PresupuestoController.php

require_once '../core/ControladorBase.php';
require_once '../models/PresupuestoModel.php';
require_once '../models/TasaCambioModel.php';
require_once '../config/conexion.php';
require_once '../core/ReportePdf.php';

class PresupuestoController extends ControladorBase {
    
    /**
     * Registra una nueva cotización a partir del contenido actual del carrito de compras.
     */
    public function generar() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        
        if (empty($_SESSION['carrito']) || !isset($_SESSION['usuario_id'])) {
            header("Location: index.php?c=Auth&a=index");
            exit;
        }

        $conexionDb = (new Conexion())->conectar();
        $presupuestoModel = new PresupuestoModel($conexionDb);
        $tasaCambioModel = new TasaCambioModel();
        
        $tasaActiva = $tasaCambioModel->obtenerTasaActiva();
        $tasa_bcv_id = $tasaActiva ? $tasaActiva['id'] : 1;
        $monto_bcv = $tasaActiva ? $tasaActiva['monto_bcv'] : 0.00;
        
        $usuario_id = $_SESSION['usuario_id']; 

        // 1. Obtener los datos completos del cliente logueado para plasmar en el PDF
        $stmtUser = $conexionDb->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmtUser->execute([$usuario_id]);
        $cliente = $stmtUser->fetch(PDO::FETCH_ASSOC);

        // 2. Cálculos financieros detallados (Base exenta, Base imponible e IVA)
        $subtotal_exento = 0.00;
        $subtotal_gravado = 0.00;
        
        foreach ($_SESSION['carrito'] as $item) {
            $subtotal_item = $item['precio_usd'] * $item['cantidad'];
            if ($item['impuesto_porcentaje'] > 0) {
                $subtotal_gravado += $subtotal_item;
            } else {
                $subtotal_exento += $subtotal_item;
            }
        }
        
        $iva = $subtotal_gravado * 0.16;
        $total_usd = $subtotal_exento + $subtotal_gravado + $iva;
        $total_bs = $total_usd * $monto_bcv;

        // 3. Registrar en la Base de Datos
        $presupuesto_id = $presupuestoModel->registrarPresupuesto(
            $usuario_id, 
            $tasa_bcv_id, 
            $subtotal_exento, 
            $subtotal_gravado, 
            $iva, 
            $total_usd, 
            $_SESSION['carrito']
        );

        if ($presupuesto_id) {
            $carritoPdf = $_SESSION['carrito'];
            
            // Vaciar el carrito tras el registro exitoso
            unset($_SESSION['carrito']);

            // 4. Generar y descargar el PDF de inmediato
            $this->generarPdf($presupuesto_id, $carritoPdf, $subtotal_exento, $subtotal_gravado, $iva, $total_usd, $total_bs, $monto_bcv, $cliente, date('d/m/Y'));
        } else {
            die("Error crítico: No se pudo registrar la cotización en la base de datos.");
        }
    }

    /**
     * Muestra el historial completo de cotizaciones del cliente autenticado.
     */
    public function historial() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php?c=Auth&a=index");
            exit;
        }

        $conexionDb = (new Conexion())->conectar();
        $presupuestoModel = new PresupuestoModel($conexionDb);
        $tasaCambioModel = new TasaCambioModel();

        $tasaActiva = $tasaCambioModel->obtenerTasaActiva();
        $tasa_bcv_actual_id = $tasaActiva ? $tasaActiva['id'] : 0;

        $cotizaciones = $presupuestoModel->obtenerCotizacionesPorUsuario($_SESSION['usuario_id']);

        $datos = [
            'titulo' => 'Mis Cotizaciones - Librería Santa Rosa',
            'cotizaciones' => $cotizaciones,
            'tasa_actual_id' => $tasa_bcv_actual_id
        ];

        $this->renderizar('presupuesto/historial', $datos);
    }

    /**
     * Carga el contenido de una cotización de vuelta al carrito de compras con precios actualizados.
     */
    public function cargarCotizacion() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $conexionDb = (new Conexion())->conectar();
        $presupuestoModel = new PresupuestoModel($conexionDb);

        $datosCarga = $presupuestoModel->obtenerDetalleParaCargar($id, $_SESSION['usuario_id']);

        if (!$datosCarga) {
            die("Error: La cotización no existe o no tiene los permisos necesarios.");
        }

        if ($datosCarga['cotizacion']['estatus'] === 'convertido') {
            die("Error: Esta cotización ya fue procesada como pedido y no puede modificarse.");
        }

        // Limpiar el carrito de compras actual
        $_SESSION['carrito'] = [];

        // Insertar los productos al carrito con su precio e IVA actual vigentes hoy
        foreach ($datosCarga['detalles_actualizados'] as $row) {
            $_SESSION['carrito'][$row['codigo_producto']] = [
                'nombre' => $row['nombre'],
                'precio_usd' => $row['precio_usd'],
                'impuesto_porcentaje' => $row['impuesto_porcentaje'],
                'cantidad' => $row['cantidad']
            ];
        }

        header("Location: index.php?c=Carrito&a=ver&loaded=1");
        exit;
    }

    /**
     * Recupera una cotización histórica y genera su respectivo PDF con valores originales.
     */
    public function verPdf() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        
        $usuario_id = $_SESSION['usuario_id'] ?? null;
        $presupuesto_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (!$usuario_id || $presupuesto_id <= 0) {
            die("Acceso denegado o parámetros no válidos.");
        }

        $conexionDb = (new Conexion())->conectar();
        $presupuestoModel = new PresupuestoModel($conexionDb);
        
        $datos = $presupuestoModel->obtenerCotizacionConDetalles($presupuesto_id, $usuario_id);
        
        if (!$datos) { 
            die("La cotización solicitada no existe o no pertenece a su usuario."); 
        }

        // Obtener datos del cliente actual para el membrete del PDF
        $stmtUser = $conexionDb->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmtUser->execute([$usuario_id]);
        $cliente = $stmtUser->fetch(PDO::FETCH_ASSOC);

        $itemsFormateados = [];
        $subtotal_exento = 0.00;
        $subtotal_gravado = 0.00;

        // Recuperar los detalles originales del presupuesto histórico
        $sqlDetalle = "SELECT pd.*, pr.nombre 
                       FROM presupuesto_detalle pd
                       INNER JOIN productos pr ON pd.codigo_producto = pr.codigo_interno
                       WHERE pd.presupuesto_id = ?";
        $stmtD = $conexionDb->prepare($sqlDetalle);
        $stmtD->execute([$presupuesto_id]);
        $detallesOriginales = $stmtD->fetchAll(PDO::FETCH_ASSOC);

        foreach($detallesOriginales as $d) {
            $itemsFormateados[$d['codigo_producto']] = [
                'nombre' => $d['nombre'],
                'precio_usd' => $d['precio_unitario_usd'],
                'cantidad' => $d['cantidad'],
                'impuesto_porcentaje' => $d['iva_porcentaje_aplicado']
            ];

            $sub_item = $d['precio_unitario_usd'] * $d['cantidad'];
            if ($d['iva_porcentaje_aplicado'] > 0) {
                $subtotal_gravado += $sub_item;
            } else {
                $subtotal_exento += $sub_item;
            }
        }

        $monto_bcv = $datos['cabecera']['monto_bcv'];
        $iva = $datos['cabecera']['impuesto_iva_usd'];
        $total_usd = $datos['cabecera']['total_general_usd'];
        $total_bs = $total_usd * $monto_bcv;
        $fecha = date('d/m/Y', strtotime($datos['cabecera']['created_at']));

        $this->generarPdf($presupuesto_id, $itemsFormateados, $subtotal_exento, $subtotal_gravado, $iva, $total_usd, $total_bs, $monto_bcv, $cliente, $fecha);
    }

    /**
     * Generador unificado de FPDF para Cotizaciones desglosadas.
     */
    private function generarPdf($id, $items, $subtotal_exento, $subtotal_gravado, $iva, $total_usd, $total_bs, $monto_bcv, $cliente, $fecha_mostrar) {
        $pdf = new ReportePdf();
        $pdf->AliasNbPages();
        $pdf->AddPage();
        
        // Bloque superior de información
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 10, utf8_decode('COTIZACIÓN N°: ' . str_pad($id, 5, "0", STR_PAD_LEFT)), 0, 1, 'R');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 5, 'Fecha de Emision: ' . $fecha_mostrar, 0, 1, 'R');
        $pdf->Cell(0, 5, utf8_decode('Tasa BCV de Cambio: Bs. ' . number_format($monto_bcv, 2, ',', '.')), 0, 1, 'R');
        $pdf->Ln(5);

        // Sección: Membrete de Datos del Cliente (Modificación Requerida)
        $pdf->SetFillColor(245, 245, 245);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 6, utf8_decode('DATOS DEL CLIENTE:'), 0, 1, 'L');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(110, 5, utf8_decode('Razon Social: ' . ($cliente['razon_social'] ?? 'No registrada')), 0, 0, 'L');
        $pdf->Cell(80, 5, utf8_decode('RIF: ' . ($cliente['rif'] ?? 'No registrado')), 0, 1, 'L');
        $pdf->Cell(110, 5, utf8_decode('Contacto: ' . ($cliente['contacto_nombre'] ?? '') . ' ' . ($cliente['contacto_apellido'] ?? '')), 0, 0, 'L');
        $pdf->Cell(80, 5, utf8_decode('Telefono: ' . ($cliente['contacto_telefono'] ?? 'N/A')), 0, 1, 'L');
        $pdf->Cell(0, 5, utf8_decode('Direccion Fiscal: ' . ($cliente['direccion_empresa'] ?? 'N/A')), 0, 1, 'L');
        $pdf->Ln(8);

        // Cabecera de la tabla de productos (Tono azul para diferenciar de pedidos)
        $pdf->SetFillColor(200, 220, 255);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(20, 10, utf8_decode('Código'), 1, 0, 'C', true);
        $pdf->Cell(80, 10, utf8_decode('Producto'), 1, 0, 'C', true);
        $pdf->Cell(25, 10, utf8_decode('Cant.'), 1, 0, 'C', true);
        $pdf->Cell(30, 10, utf8_decode('Precio Unit. $'), 1, 0, 'C', true);
        $pdf->Cell(35, 10, utf8_decode('Subtotal $'), 1, 1, 'C', true);

        // Listar productos cotizados
        $pdf->SetFont('Arial', '', 10);
        foreach ($items as $codigo => $item) {
            $subtotal = $item['precio_usd'] * $item['cantidad'];
            
            // Requerimiento: Adjuntar sufijo (G) si tiene IVA o (E) si es exento en el nombre del producto
            $indicador = ($item['impuesto_porcentaje'] > 0) ? ' (G)' : ' (E)';
            $nombreCompleto = $item['nombre'] . $indicador;
            
            // Evitar desborde recortando el texto a tamaño de celda
            $nombreRecortado = (strlen($nombreCompleto) > 40) ? substr($nombreCompleto, 0, 37) . "..." : $nombreCompleto;
            
            $pdf->Cell(20, 8, utf8_decode($codigo), 1, 0, 'C');
            $pdf->Cell(80, 8, utf8_decode($nombreRecortado), 1, 0, 'L');
            $pdf->Cell(25, 8, number_format($item['cantidad'], 0), 1, 0, 'C');
            $pdf->Cell(30, 8, number_format($item['precio_usd'], 2), 1, 0, 'C');
            $pdf->Cell(35, 8, number_format($subtotal, 2), 1, 1, 'R');
        }

        // Bloque de Totales detallados desglosados en el PDF
        $pdf->Ln(5);
        $pdf->SetFont('Arial', 'B', 10);
        
        $pdf->Cell(130, 6, '', 0, 0);
        $pdf->Cell(30, 6, utf8_decode('Subtotal Exento:'), 0, 0, 'R');
        $pdf->Cell(30, 6, '$ ' . number_format($subtotal_exento, 2), 0, 1, 'R');

        $pdf->Cell(130, 6, '', 0, 0);
        $pdf->Cell(30, 6, utf8_decode('Subtotal Gravado:'), 0, 0, 'R');
        $pdf->Cell(30, 6, '$ ' . number_format($subtotal_gravado, 2), 0, 1, 'R');

        $pdf->Cell(130, 6, '', 0, 0);
        $pdf->Cell(30, 6, utf8_decode('IVA 16%:'), 0, 0, 'R');
        $pdf->Cell(30, 6, '$ ' . number_format($iva, 2), 0, 1, 'R');

        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(130, 7, '', 0, 0);
        $pdf->Cell(30, 7, utf8_decode('TOTAL GENERALUSD:'), 'T', 0, 'R');
        $pdf->Cell(30, 7, '$ ' . number_format($total_usd, 2), 'T', 1, 'R');

        $pdf->Cell(130, 7, '', 0, 0);
        $pdf->Cell(30, 7, utf8_decode('TOTAL GENERAL BS:'), 0, 0, 'R');
        $pdf->Cell(30, 7, 'Bs. ' . number_format($total_bs, 2, ',', '.'), 0, 1, 'R');

        // Descarga directa del archivo
        $pdf->Output('D', 'Cotizacion_SantaRosa_' . $id . '.pdf');
    }
}
?>