<?php
// santarosa/controllers/CatalogoController.php

require_once '../core/ControladorBase.php';
require_once '../models/ProductoModel.php';
require_once '../models/TasaCambioModel.php';

class CatalogoController extends ControladorBase {
    
    public function index() {
        $productoModel = new ProductoModel();
        $tasaCambioModel = new TasaCambioModel();
        
        $tasaActiva = $tasaCambioModel->obtenerTasaActiva();
        $montoBcv = $tasaActiva ? $tasaActiva['monto_bcv'] : 0;
        
        // --- LÓGICA DE BÚSQUEDA Y PAGINACIÓN ---
        
        // 1. Recoger parámetros GET de forma segura
        $busqueda = isset($_GET['buscar']) ? trim(htmlspecialchars($_GET['buscar'])) : '';
        $pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
        if ($pagina_actual < 1) { $pagina_actual = 1; }
        
        // 2. Definir 12 productos a mostrar por página (Ajustado según tu petición)
        $productos_por_pagina = 12; 
        
        // 3. Calcular los datos matemáticos para MySQL
        $total_productos = $productoModel->contarProductosActivos($busqueda);
        $total_paginas = ceil($total_productos / $productos_por_pagina);
        $offset = ($pagina_actual - 1) * $productos_por_pagina;
        
        // Evitar que el offset sea negativo si la búsqueda no trae resultados
        if ($offset < 0) $offset = 0;

        // 4. Obtener los productos de la página actual
        $productos = $productoModel->obtenerProductosPaginados($busqueda, $productos_por_pagina, $offset);
        
        // --- PREPARAR LOS DATOS PARA LA VISTA ---
        $datos = [
            'titulo' => 'Catálogo - Librería Santa Rosa',
            'productos' => $productos,
            'tasa_bcv' => $montoBcv,
            'busqueda' => $busqueda,
            'pagina_actual' => $pagina_actual,
            'total_paginas' => $total_paginas,
            'total_productos' => $total_productos
        ];
        
        $this->renderizar('catalogo', $datos);
    }
}
?>