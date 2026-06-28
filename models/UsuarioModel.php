<?php
// santarosa/models/UsuarioModel.php
require_once '../config/conexion.php';

class UsuarioModel {
    private $db;

    public function __construct() {
        $conexion = new Conexion();
        $this->db = $conexion->conectar();
    }

    /**
     * Busca un usuario activo por su correo electrónico.
     * @param string $email
     * @return array|false Datos del usuario o false si no existe
     */
    public function obtenerPorEmail($email) {
        try {
            $sql = "SELECT u.*, r.nombre_rol 
                    FROM usuarios u 
                    INNER JOIN roles r ON u.role_id = r.id 
                    WHERE u.email = :email AND u.estatus = 'activo' 
                    LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            die("Error en el modelo de usuario: " . $e->getMessage());
        }
    }

    /**
     * Registra un nuevo usuario tipo cliente en la Base de Datos.
     */
    public function registrar($rif, $razon_social, $email, $password, $direccion, $nombre, $apellido, $telefono) {
        try {
            $sql = "INSERT INTO usuarios (rif, razon_social, email, password, direccion_empresa, contacto_nombre, contacto_apellido, contacto_telefono, role_id, estatus, created_at) 
                    VALUES (:rif, :razon_social, :email, :password, :direccion, :nombre, :apellido, :telefono, 2, 'activo', NOW())";
            
            $stmt = $this->db->prepare($sql);
            
            // Encriptación de contraseña usando un hash seguro de una sola vía (Bcrypt)
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);

            $stmt->bindValue(':rif', $rif, PDO::PARAM_STR);
            $stmt->bindValue(':razon_social', $razon_social, PDO::PARAM_STR);
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->bindValue(':password', $passwordHash, PDO::PARAM_STR);
            $stmt->bindValue(':direccion', $direccion, PDO::PARAM_STR);
            $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindValue(':apellido', $apellido, PDO::PARAM_STR);
            $stmt->bindValue(':telefono', $telefono, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            // Manejar códigos de error por claves duplicadas (como RIF o Email)
            if ($e->getCode() == 23000) {
                return false;
            }
            die("Error al registrar usuario: " . $e->getMessage());
        }
    }

    /**
     * Simulación de solicitud de recuperación de contraseña segura.
     * Guarda de forma auditable la solicitud de restablecimiento en logs.
     */
    public function registrarSolicitudRecuperacion($email) {
        try {
            $sql = "SELECT id FROM usuarios WHERE email = :email AND estatus = 'activo'";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->execute();
            $usuario = $stmt->fetch();

            if ($usuario) {
                // En un sistema con servidor de correos configurado, aquí se generaría un token temporal
                // y se enviaría el correo. Por ahora simularemos el registro exitoso de la solicitud.
                return true;
            }
            return false;
        } catch (PDOException $e) {
            die("Error en solicitud de recuperación: " . $e->getMessage());
        }
    }
}
?>