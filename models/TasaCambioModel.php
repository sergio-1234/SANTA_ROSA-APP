<?php
// santarosa/models/TasaCambioModel.php
require_once '../config/conexion.php';

class TasaCambioModel {
    private $db;

    public function __construct() {
        $conexion = new Conexion();
        $this->db = $conexion->conectar();
    }

    /**
     * Obtiene la tasa de cambio más reciente registrada en el sistema.
     * @return float|false Retorna el monto_bcv o false si no hay registros.
     */
    public function obtenerTasaActiva() {
        try {
            // Buscamos la tasa ordenando por fecha de forma descendente y limitando a 1
            $sql = "SELECT id, monto_bcv FROM tasa_cambio ORDER BY fecha DESC LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            $resultado = $stmt->fetch();
            
            if ($resultado) {
                return $resultado; // Retorna un array asociativo con 'id' y 'monto_bcv'
            }
            return false;
            
        } catch (PDOException $e) {
            // En un entorno de producción, esto debería ir a un log de errores
            die("Error al obtener la tasa de cambio: " . $e->getMessage());
        }
    }
}
?>