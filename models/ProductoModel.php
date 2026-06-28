<?php
// santarosa/models/ProductoModel.php
require_once '../config/conexion.php';

class ProductoModel {
    private $db;

    public function __construct() {
        $conexion = new Conexion();
        $this->db = $conexion->conectar();
    }

    /**
     * Cuenta el total de productos activos (con filtro de búsqueda opcional)
     * para poder calcular el total de páginas.
     */
    public function contarProductosActivos($busqueda = '') {
        try {
            $sql = "SELECT COUNT(*) as total FROM productos p WHERE p.estatus = 'activo'";
            
            // Si el usuario escribió algo en el buscador, lo añadimos a la consulta
            if (!empty($busqueda)) {
                // FIX: Usamos nombres de parámetros distintos para cumplir con PDO estricto
                $sql .= " AND (p.nombre LIKE :busqueda_nombre OR p.codigo_interno LIKE :busqueda_codigo)";
            }
            
            $stmt = $this->db->prepare($sql);
            
            if (!empty($busqueda)) {
                $terminoBusqueda = '%' . $busqueda . '%';
                // Vinculamos el mismo valor a cada parámetro único de forma segura
                $stmt->bindValue(':busqueda_nombre', $terminoBusqueda, PDO::PARAM_STR);
                $stmt->bindValue(':busqueda_codigo', $terminoBusqueda, PDO::PARAM_STR);
            }
            
            $stmt->execute();
            return $stmt->fetch()['total'];
        } catch (PDOException $e) {
            die("Error al contar los productos: " . $e->getMessage());
        }
    }

    /**
     * Obtiene los productos paginados y filtrados.
     */
    public function obtenerProductosPaginados($busqueda = '', $limite = 12, $offset = 0) {
        try {
            $sql = "SELECT 
                        p.codigo_interno, 
                        p.nombre, 
                        p.descripcion, 
                        p.imagen_url, 
                        p.precio_usd, 
                        p.stock, 
                        c.nombre_categoria, 
                        i.nombre_impuesto, 
                        i.porcentaje AS impuesto_porcentaje
                    FROM productos p
                    INNER JOIN categorias c ON p.categoria_id = c.id
                    INNER JOIN impuestos i ON p.impuesto_id = i.id
                    WHERE p.estatus = 'activo'";
            
            // Filtro de búsqueda seguro
            if (!empty($busqueda)) {
                // FIX: Usamos nombres de parámetros distintos para cumplir con PDO estricto
                $sql .= " AND (p.nombre LIKE :busqueda_nombre OR p.codigo_interno LIKE :busqueda_codigo)";
            }
            
            // Agregamos la paginación (LIMIT y OFFSET)
            $sql .= " LIMIT :limite OFFSET :offset";
            
            $stmt = $this->db->prepare($sql);
            
            // Bindeo seguro de variables
            if (!empty($busqueda)) {
                $terminoBusqueda = '%' . $busqueda . '%';
                $stmt->bindValue(':busqueda_nombre', $terminoBusqueda, PDO::PARAM_STR);
                $stmt->bindValue(':busqueda_codigo', $terminoBusqueda, PDO::PARAM_STR);
            }
            
            // Es vital asegurar que el límite y el offset sean enteros para PDO
            $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            
            $stmt->execute();
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            die("Error al consultar los productos: " . $e->getMessage());
        }
    }

    /**
     * Obtiene un producto específico por su código interno (útil para validaciones del carrito).
     */
    public function obtenerProductoPorCodigo($codigo_interno) {
        try {
            $sql = "SELECT 
                        p.codigo_interno, 
                        p.nombre, 
                        p.precio_usd, 
                        i.porcentaje AS impuesto_porcentaje,
                        p.stock
                    FROM productos p
                    INNER JOIN impuestos i ON p.impuesto_id = i.id
                    WHERE p.codigo_interno = :codigo_interno AND p.estatus = 'activo'";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':codigo_interno', $codigo_interno, PDO::PARAM_STR);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            die("Error al consultar el producto: " . $e->getMessage());
        }
    }
}
?>