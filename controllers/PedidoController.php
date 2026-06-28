<?php
// santarosa/controllers/PedidoController.php

require_once '../core/ControladorBase.php';
require_once '../models/PedidoModel.php';
require_once '../models/TasaCambioModel.php';
require_once '../config/conexion.php';
require_once '../core/ReportePdf.php';

class PedidoController extends ControladorBase {
    
    /**
     * Registra un nuevo pedido a partir del contenido actual del carrito de compras.
     */
    public function generar() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        
        if (empty($_SESSION['carrito']) || !isset($_SESSION['usuario_id'])) {
            header("Location: index.php?c=Auth&a=index");
            exit;
        }

        $conexionDb = (new Conexion())->conectar();
        $pedidoModel = new PedidoModel($conexionDb);
        $tasaCambioModel = new TasaCambioModel();
        
        $tasaActiva = $tasaCambioModel->obtenerTasaActiva();
        $tasa_bcv_id = $tasaActiva ? $tasaActiva['id'] : 1;
        $monto_bcv = $tasaActiva ? $tasaActiva['monto_bcv'] : 0;
        
        $usuario_id = $_SESSION['usuario_id']; 

        // 1. Obtener los datos completos del cliente logueado
        $stmtUser = $conexionDb->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmtUser->execute([$usuario_id]);
        $cliente = $stmtUser->fetch(PDO::FETCH_ASSOC);

        // 2. Cálculos financieros desglosados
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

        // 3. Registrar en Base de Datos de manera segura bajo transacción
        $pedido_id = $pedidoModel->registrarPedido(
            $usuario_id, 
            $tasa_bcv_id, 
            $subtotal_exento, 
            $subtotal_gravado, 
            $iva, 
            $total_usd, 
            $_SESSION['carrito']
        );

        if ($pedido_id) {
            $carritoPdf = $_SESSION['carrito'];
            
            unset($_SESSION['carrito']); 

            // Notificación silenciosa por cURL a Telegram para el administrador
            $this->notificarTelegram($pedido_id, $total_usd, $total_bs);

            // Generar y descargar el PDF del pedido en tiempo real
            $this->generarPdf($pedido_id, $carritoPdf, $subtotal_exento, $subtotal_gravado, $iva, $total_usd, $total_bs, $monto_bcv, $cliente, 'en_preparacion', date('d/m/Y'));
        } else {
            die("Error crítico: No se pudo registrar el pedido.");
        }
    }

    /**
     * Muestra el historial completo de pedidos del cliente autenticado.
     */
    public function historial() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        
        $usuario_id = $_SESSION['usuario_id'] ?? null;
        if (!$usuario_id) {
            header("Location: index.php?c=Auth&a=index");
            exit;
        }

        $conexionDb = (new Conexion())->conectar();
        $pedidoModel = new PedidoModel($conexionDb);
        $pedidos = $pedidoModel->obtenerPedidosPorUsuario($usuario_id);

        $datos = [
            'titulo' => 'Mis Pedidos - Librería Santa Rosa',
            'pedidos' => $pedidos
        ];

        $this->renderizar('pedido/historial', $datos);
    }

    /**
     * Recupera un pedido histórico del usuario y genera su respectivo PDF original desglosado.
     */
    public function verPdf() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        
        $usuario_id = $_SESSION['usuario_id'] ?? null;
        $pedido_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (!$usuario_id || $pedido_id <= 0) {
            die("Acceso denegado o parámetros no válidos.");
        }

        $conexionDb = (new Conexion())->conectar();
        $pedidoModel = new PedidoModel($conexionDb);
        
        $datos = $pedidoModel->obtenerPedidoConDetalles($pedido_id, $usuario_id);
        
        if (!$datos) { 
            die("Error: El pedido solicitado no existe o no tiene autorización."); 
        }

        // Obtener los datos completos del cliente logueado
        $stmtUser = $conexionDb->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmtUser->execute([$usuario_id]);
        $cliente = $stmtUser->fetch(PDO::FETCH_ASSOC);

        // Formatear ítems para el generador con IVA histórico
        $itemsFormateados = [];
        $subtotal_exento = 0.00;
        $subtotal_gravado = 0.00;

        // Recuperar los detalles con el IVA histórico aplicado
        $sqlDetalle = "SELECT pd.*, pr.nombre 
                       FROM pedido_detalle pd
                       INNER JOIN productos pr ON pd.codigo_producto = pr.codigo_interno
                       WHERE pd.pedido_id = ?";
        $stmtD = $conexionDb->prepare($sqlDetalle);
        $stmtD->execute([$pedido_id]);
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
        $fecha = date('d/m/Y', strtotime($datos['cabecera']['fecha_pedido']));
        $estatus = $datos['cabecera']['estatus'];

        $this->generarPdf($pedido_id, $itemsFormateados, $subtotal_exento, $subtotal_gravado, $iva, $total_usd, $total_bs, $monto_bcv, $cliente, $estatus, $fecha);
    }

    /**
     * Realiza una petición asíncrona HTTP POST usando cURL a la API de Telegram.
     */
    private function notificarTelegram($pedido_id, $total_usd, $total_bs) {
        $token = TELEGRAM_BOT_TOKEN;
        $chat_id = TELEGRAM_CHAT_ID;
        
        if ($token === 'TU_TOKEN_AQUI' || empty($token)) return; 

        $mensaje = "🛒 <b>¡NUEVO PEDIDO RECIBIDO!</b>\n\n";
        $mensaje .= "<b>ID Pedido:</b> #000{$pedido_id}\n";
        $mensaje .= "<b>Total USD:</b> $" . number_format($total_usd, 2) . "\n";
        $mensaje .= "<b>Total Bs:</b> Bs. " . number_format($total_bs, 2) . "\n";
        $mensaje .= "<b>Estatus:</b> En Preparación\n\n";
        $mensaje .= "Librería Santa Rosa 📎";

        $url = "https://api.telegram.org/bot{$token}/sendMessage";
        $data = [
            'chat_id' => $chat_id,
            'text' => $mensaje,
            'parse_mode' => 'HTML'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 3); 
        curl_exec($ch);
        curl_close($ch);
    }

    /**
     * Generador unificado de FPDF para Notas de Pedido de la Librería.
     */
    private function generarPdf($id, $items, $subtotal_exento, $subtotal_gravado, $iva, $total_usd, $total_bs, $monto_bcv, $cliente, $estatus, $fecha_mostrar) {
        $pdf = new ReportePdf();
        $pdf->AliasNbPages();
        $pdf->AddPage();
        
        // Bloque del identificador del documento
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 10, utf8_decode('NOTA DE PEDIDO N°: ' . str_pad($id, 5, "0", STR_PAD_LEFT)), 0, 1, 'R');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 5, 'Fecha de Emision: ' . $fecha_mostrar, 0, 1, 'R');
        $pdf->Cell(0, 5, 'Estatus: ' . strtoupper(str_replace('_', ' ', $estatus)), 0, 1, 'R');
        $pdf->Cell(0, 5, utf8_decode('Tasa BCV utilizada: Bs. ' . number_format($monto_bcv, 2, ',', '.')), 0, 1, 'R');
        $pdf->Ln(5);

        // Sección: Datos del Cliente
        $pdf->SetFillColor(245, 245, 245);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 6, utf8_decode('DATOS DEL CLIENTE:'), 0, 1, 'L');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(110, 5, utf8_decode('Cliente / Razón Social: ' . $cliente['razon_social']), 0, 0, 'L');
        $pdf->Cell(80, 5, utf8_decode('RIF: ' . $cliente['rif']), 0, 1, 'L');
        $pdf->Cell(110, 5, utf8_decode('Contacto: ' . $cliente['contacto_nombre'] . ' ' . $cliente['contacto_apellido']), 0, 0, 'L');
        $pdf->Cell(80, 5, utf8_decode('Teléfono: ' . $cliente['contacto_telefono']), 0, 1, 'L');
        $pdf->Cell(0, 5, utf8_decode('Dirección Fiscal: ' . $cliente['direccion_empresa']), 0, 1, 'L');
        $pdf->Ln(8);

        // Cabecera de la tabla de productos
        $pdf->SetFillColor(210, 245, 210); 
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(20, 10, utf8_decode('Código'), 1, 0, 'C', true);
        $pdf->Cell(80, 10, utf8_decode('Producto'), 1, 0, 'C', true);
        $pdf->Cell(25, 10, utf8_decode('Cant.'), 1, 0, 'C', true);
        $pdf->Cell(30, 10, utf8_decode('Precio Unit. $'), 1, 0, 'C', true);
        $pdf->Cell(35, 10, utf8_decode('Subtotal $'), 1, 1, 'C', true);

        // Filas del listado de productos comprados
        $pdf->SetFont('Arial', '', 10);
        foreach ($items as $codigo => $item) {
            $subtotal = $item['precio_usd'] * $item['cantidad'];
            
            // Agregar indicador (G) si es gravado o (E) si es exento
            $indicador = ($item['impuesto_porcentaje'] > 0) ? ' (G)' : ' (E)';
            $nombreCompleto = $item['nombre'] . $indicador;

            $nombreFinal = (strlen($nombreCompleto) > 40) ? substr($nombreCompleto, 0, 37) . "..." : $nombreCompleto;
            
            $pdf->Cell(20, 8, utf8_decode($codigo), 1, 0, 'C');
            $pdf->Cell(80, 8, utf8_decode($nombreFinal), 1, 0, 'L');
            $pdf->Cell(25, 8, number_format($item['cantidad'], 0), 1, 0, 'C');
            $pdf->Cell(30, 8, number_format($item['precio_usd'], 2), 1, 0, 'C');
            $pdf->Cell(35, 8, number_format($subtotal, 2), 1, 1, 'R');
        }

        // Totales desglosados en el PDF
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
        $pdf->Cell(30, 7, utf8_decode('TOTAL GENERAL USD:'), 'T', 0, 'R');
        $pdf->Cell(30, 7, '$ ' . number_format($total_usd, 2), 'T', 1, 'R');

        $pdf->Cell(130, 7, '', 0, 0);
        $pdf->Cell(30, 7, utf8_decode('TOTAL GENERAL BS:'), 0, 0, 'R');
        $pdf->Cell(30, 7, 'Bs. ' . number_format($total_bs, 2, ',', '.'), 0, 1, 'R');

        // Nota oficial al pie de página del Pedido
        $pdf->Ln(12);
        $pdf->SetFont('Arial', 'I', 9);
        $pdf->SetTextColor(80, 80, 80);
        $pdf->MultiCell(0, 5, utf8_decode("Tan pronto su pedido esté preparado le estaremos contactando. Gracias por su compra."), 0, 'C');

        // Forzar descarga directa del navegador
        $pdf->Output('D', 'Pedido_SantaRosa_' . $id . '.pdf');
    }
}
?>