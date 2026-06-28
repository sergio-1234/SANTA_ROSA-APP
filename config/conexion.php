<?php
// santarosa/config/conexion.php
require_once 'config.php';

class Conexion {
    private $conexion;

    public function conectar() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            // Configuramos PDO para que reporte errores y use un modo de obtención de datos limpio
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            
            $this->conexion = new PDO($dsn, DB_USER, DB_PASS, $opciones);
            return $this->conexion;
            
        } catch (PDOException $e) {
            // Si hay error, detenemos la ejecución y mostramos el mensaje
            die("Error crítico de conexión a la base de datos: " . $e->getMessage());
        }
    }
}
?>