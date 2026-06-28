<?php
// santarosa/controllers/AuthController.php

require_once '../core/ControladorBase.php';
require_once '../models/UsuarioModel.php';

class AuthController extends ControladorBase {
    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new UsuarioModel();
    }

    /**
     * Renderiza la vista de Login
     */
    public function index() {
        // Si el usuario ya está autenticado, lo redirige al catálogo directamente
        if (isset($_SESSION['usuario_id'])) {
            header("Location: index.php?c=Catalogo&a=index");
            exit;
        }

        $datos = [
            'titulo' => 'Ingresar - Librería Santa Rosa',
            'error' => $_SESSION['auth_error'] ?? null,
            'success' => $_SESSION['auth_success'] ?? null
        ];

        // Limpiar mensajes flash de sesión
        unset($_SESSION['auth_error'], $_SESSION['auth_success']);

        $this->renderizar('auth/login', $datos);
    }

    /**
     * Procesa la solicitud de Inicio de Sesión
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?c=Auth&a=index");
            exit;
        }

        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $password = trim($_POST['password'] ?? '');

        if (!$email || empty($password)) {
            $_SESSION['auth_error'] = "Por favor ingrese credenciales válidas.";
            header("Location: index.php?c=Auth&a=index");
            exit;
        }

        $usuario = $this->usuarioModel->obtenerPorEmail($email);

        if ($usuario && password_verify($password, $usuario['password'])) {
            // Regeneración preventiva de ID de sesión contra Session Hijacking
            session_regenerate_id(true);

            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['contacto_nombre'] . " " . $usuario['contacto_apellido'];
            $_SESSION['usuario_rol'] = $usuario['nombre_rol'];
            $_SESSION['usuario_email'] = $usuario['email'];

            header("Location: index.php?c=Catalogo&a=index");
            exit;
        } else {
            $_SESSION['auth_error'] = "El correo electrónico o la contraseña son incorrectos.";
            header("Location: index.php?c=Auth&a=index");
            exit;
        }
    }

    /**
     * Renderiza la vista de Registro
     */
    public function registroView() {
        $datos = [
            'titulo' => 'Registrarse - Librería Santa Rosa',
            'error' => $_SESSION['auth_error'] ?? null
        ];
        unset($_SESSION['auth_error']);
        $this->renderizar('auth/registro', $datos);
    }

    /**
     * Procesa el Registro de un nuevo Cliente
     */
    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?c=Auth&a=registroView");
            exit;
        }

        // Sanitización y validaciones de Inputs
        $rif = strtoupper(trim($_POST['rif'] ?? ''));
        $razon_social = htmlspecialchars(trim($_POST['razon_social'] ?? ''));
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $password = trim($_POST['password'] ?? '');
        $direccion = htmlspecialchars(trim($_POST['direccion'] ?? ''));
        $nombre = htmlspecialchars(trim($_POST['nombre'] ?? ''));
        $apellido = htmlspecialchars(trim($_POST['apellido'] ?? ''));
        $telefono = htmlspecialchars(trim($_POST['telefono'] ?? ''));

        // Validaciones de negocio
        if (empty($rif) || empty($razon_social) || !$email || strlen($password) < 6 || empty($nombre) || empty($apellido)) {
            $_SESSION['auth_error'] = "Por favor complete todos los campos requeridos de forma correcta. La contraseña debe tener al menos 6 caracteres.";
            header("Location: index.php?c=Auth&a=registroView");
            exit;
        }

        $resultado = $this->usuarioModel->registrar($rif, $razon_social, $email, $password, $direccion, $nombre, $apellido, $telefono);

        if ($resultado) {
            $_SESSION['auth_success'] = "¡Registro completado con éxito! Ya puedes iniciar sesión.";
            header("Location: index.php?c=Auth&a=index");
            exit;
        } else {
            $_SESSION['auth_error'] = "El RIF o el Correo Electrónico ya se encuentran registrados en el sistema.";
            header("Location: index.php?c=Auth&a=registroView");
            exit;
        }
    }

    /**
     * Renderiza la vista de Recuperación de Contraseña
     */
    public function recuperarView() {
        $datos = [
            'titulo' => 'Recuperar Contraseña - Librería Santa Rosa',
            'error' => $_SESSION['auth_error'] ?? null,
            'success' => $_SESSION['auth_success'] ?? null
        ];
        unset($_SESSION['auth_error'], $_SESSION['auth_success']);
        $this->renderizar('auth/recuperar', $datos);
    }

    /**
     * Procesa la solicitud de recuperación
     */
    public function recuperar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?c=Auth&a=recuperarView");
            exit;
        }

        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);

        if (!$email) {
            $_SESSION['auth_error'] = "Por favor, introduzca una dirección de correo válida.";
            header("Location: index.php?c=Auth&a=recuperarView");
            exit;
        }

        $solicitud = $this->usuarioModel->registrarSolicitudRecuperacion($email);

        if ($solicitud) {
            $_SESSION['auth_success'] = "Si el correo existe en nuestra plataforma, se ha enviado un enlace con las instrucciones para restablecer su contraseña.";
        } else {
            // Por razones de seguridad (Enumeración de usuarios), siempre mostramos el mismo mensaje de éxito
            $_SESSION['auth_success'] = "Si el correo existe en nuestra plataforma, se ha enviado un enlace con las instrucciones para restablecer su contraseña.";
        }
        
        header("Location: index.php?c=Auth&a=recuperarView");
        exit;
    }

    /**
     * Destruye la sesión de usuario de manera segura
     */
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        header("Location: index.php?c=Auth&a=index");
        exit;
    }
}
?>