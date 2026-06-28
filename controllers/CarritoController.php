<?php
// santarosa/controllers/CarritoController.php

require_once '../core/ControladorBase.php';
require_once '../models/ProductoModel.php';

class CarritoController extends ControladorBase {
    
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
    }

    /**
     * Acción asíncrona para agregar productos al carrito
     */
    public function agregar() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (isset($input['codigo_interno']) && isset($input['cantidad'])) {
            $codigo = $input['codigo_interno'];
            $cantidad = (int) $input['cantidad'];
            
            $productoModel = new ProductoModel();
            $producto = $productoModel->obtenerProductoPorCodigo($codigo);
            
            if ($producto) {
                if ($cantidad > $producto['stock']) {
                    echo json_encode(['success' => false, 'message' => 'Stock insuficiente.']);
                    return;
                }

                if (isset($_SESSION['carrito'][$codigo])) {
                    $nuevaCantidad = $_SESSION['carrito'][$codigo]['cantidad'] + $cantidad;
                    if ($nuevaCantidad > $producto['stock']) {
                         echo json_encode(['success' => false, 'message' => 'La cantidad acumulada supera el stock.']);
                         return;
                    }
                    $_SESSION['carrito'][$codigo]['cantidad'] = $nuevaCantidad;
                } else {
                    $_SESSION['carrito'][$codigo] = [
                        'nombre' => $producto['nombre'],
                        'precio_usd' => $producto['precio_usd'],
                        'impuesto_porcentaje' => $producto['impuesto_porcentaje'],
                        'cantidad' => $cantidad
                    ];
                }
                
                $totalItems = count($_SESSION['carrito']);
                echo json_encode(['success' => true, 'message' => 'Agregado', 'total_items' => $totalItems]);
            } else {
                echo json_encode(['success' => false, 'message' => 'El producto no existe.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Datos incompletos.']);
        }
    }

    /**
     * NUEVA ACCIÓN: Elimina un producto específico del carrito de compras
     */
    public function eliminar() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (isset($input['codigo_interno'])) {
            $codigo = $input['codigo_interno'];
            
            // Verificamos si existe en la sesión y lo destruimos
            if (isset($_SESSION['carrito'][$codigo])) {
                unset($_SESSION['carrito'][$codigo]);
                
                $totalItems = count($_SESSION['carrito']);
                echo json_encode(['success' => true, 'total_items' => $totalItems]);
                return;
            }
        }
        
        echo json_encode(['success' => false, 'message' => 'No se pudo eliminar el producto.']);
    }

    /**
     * Acción para mostrar la vista del carrito
     */
    public function ver() {
        require_once '../models/TasaCambioModel.php';
        $tasaCambioModel = new TasaCambioModel();
        $tasaActiva = $tasaCambioModel->obtenerTasaActiva();
        $montoBcv = $tasaActiva ? $tasaActiva['monto_bcv'] : 0;

        $datos = [
            'titulo' => 'Mi Carrito - Librería Santa Rosa',
            'carrito' => $_SESSION['carrito'],
            'tasa_bcv' => $montoBcv
        ];
        
        $this->renderizar('carrito', $datos);
    }
}
?>