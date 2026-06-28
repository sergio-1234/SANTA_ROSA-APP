<?php
// santarosa/core/ControladorBase.php

class ControladorBase {
    
    // Método centralizado para renderizar las vistas
    public function renderizar($vista, $datos = []) {
        // La función extract convierte las claves del array en variables 
        // Ejemplo: ['productos' => $array] pasa a ser $productos en la vista
        extract($datos);
        
        // Las vistas se cargarán desde la carpeta views
        $rutaVista = "../views/" . $vista . ".php";
        
        if (file_exists($rutaVista)) {
            require_once $rutaVista;
        } else {
            die("Error MVC: La vista solicitada '$vista' no existe en el directorio.");
        }
    }
}
?>