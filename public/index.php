<?php
// santarosa/public/index.php

session_start();
require_once '../config/config.php';

// Capturar Controlador y Acción
$controlador = isset($_GET['c']) ? $_GET['c'] : 'Catalogo';
$accion = isset($_GET['a']) ? $_GET['a'] : 'index';

// --- MIDDLEWARE DE AUTENTICACIÓN (SEGURIDAD) ---
// Rutas que se permiten sin estar logueado
$rutasPublicas = [
    'Auth' => ['index', 'login', 'registroView', 'registrar', 'recuperarView', 'recuperar']
];

$esRutaPublica = isset($rutasPublicas[$controlador]) && in_array($accion, $rutasPublicas[$controlador]);

if (!isset($_SESSION['usuario_id']) && !$esRutaPublica) {
    // Si no está logueado y la ruta no es pública, lo obliga a ir al Login
    header("Location: index.php?c=Auth&a=index");
    exit;
}
// ----------------------------------------------

$nombreControlador = $controlador . 'Controller';
$archivoControlador = '../controllers/' . $nombreControlador . '.php';

if (file_exists($archivoControlador)) {
    require_once $archivoControlador;
    $instancia = new $nombreControlador();
    if (method_exists($instancia, $accion)) {
        $instancia->$accion();
    } else {
        die("Error 404: La acción solicitada no existe.");
    }
} else {
    die("Error 404: El controlador '$nombreControlador' no fue encontrado.");
}
?>