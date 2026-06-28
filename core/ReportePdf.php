<?php
// santarosa/core/ReportePdf.php

// Asumimos que descargaste FPDF y lo ubicaste en la carpeta vendor/fpdf/
require_once '../vendor/fpdf/fpdf.php';

class ReportePdf extends FPDF {
    
    // Cabecera de página
    function Header() {
        // Logo de la Librería (Asegúrate de tener un logo.png en la carpeta img)
        // Si no existe, puedes comentar esta línea por ahora
        // $this->Image('../public/img/logo.png', 10, 8, 33);
        
        // Arial bold 15
        $this->SetFont('Arial', 'B', 18);
        // Movernos a la derecha
        $this->Cell(50);
        // Título
        $this->Cell(90, 10, utf8_decode('Librería Santa Rosa C.A.'), 0, 1, 'C');
        
        $this->SetFont('Arial', '', 10);
        $this->Cell(50);
        $this->Cell(90, 6, utf8_decode('RIF: J-12345678-9 | 48 años de experiencia'), 0, 1, 'C');
        $this->Cell(50);
        $this->Cell(90, 6, utf8_decode('Papelería, Oficina y Artículos Escolares'), 0, 1, 'C');
        
        // Salto de línea
        $this->Ln(10);
    }

    // Pie de página
    function Footer() {
        // Posición: a 1,5 cm del final
        $this->SetY(-15);
        // Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        // Número de página
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}
?>