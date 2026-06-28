<?php
// santarosa/models/PresupuestoModel.php

class PresupuestoModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Registra una nueva cotización y sus detalles dentro de una transacción segura de PDO.
     */
    public function registrarPresupuesto($usuario_id, $tasa_bcv_id, $subtotal_exento, $subtotal_gravado, $iva, $total_usd, $detalles) {
        try {
            $this->db->beginTransaction();

            // Insertamos en la tabla presupuestos con estatus 'vigente'
            $sql = "INSERT INTO presupuestos (usuario_id, tasa_bcv_id, subtotal_exento_usd, subtotal_gravado_usd, impuesto_iva_usd, total_general_usd, estatus, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, 'vigente', NOW())";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$usuario_id, $tasa_bcv_id, $subtotal_exento, $subtotal_gravado, $iva, $total_usd]);
            $presupuesto_id = $this->db->lastInsertId();

            // Insertamos el detalle de los productos cotizados
            $sqlDetalle = "INSERT INTO presupuesto_detalle (presupuesto_id, codigo_producto, cantidad, precio_unitario_usd, iva_porcentaje_aplicado) 
                           VALUES (?, ?, ?, ?, ?)";
            $stmtDetalle = $this->db->prepare($sqlDetalle);

            foreach ($detalles as $codigo => $item) {
                $stmtDetalle->execute([
                    $presupuesto_id, 
                    $codigo, 
                    $item['cantidad'], 
                    $item['precio_usd'], 
                    $item['impuesto_porcentaje']
                ]);
            }

            $this->db->commit();
            return $presupuesto_id;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Obtiene todas las cotizaciones históricas de un usuario específico.
     */
    public function obtenerCotizacionesPorUsuario($usuario_id) {
        try {
            $sql = "SELECT p.*, t.monto_bcv as tasa_historica 
                    FROM presupuestos p
                    INNER JOIN tasa_cambio t ON p.tasa_bcv_id = t.id
                    WHERE p.usuario_id = ? 
                    ORDER BY p.created_at DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$usuario_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Obtiene la cotización y cruza datos con la tabla de productos activa 
     * para re-cargar el carrito actualizando precios e impuestos.
     */
    public function obtenerDetalleParaCargar($presupuesto_id, $usuario_id) {
        try {
            $sqlCheck = "SELECT estatus, tasa_bcv_id FROM presupuestos WHERE id = ? AND usuario_id = ?";
            $stmtCheck = $this->db->prepare($sqlCheck);
            $stmtCheck->execute([$presupuesto_id, $usuario_id]);
            $cotizacion = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if (!$cotizacion) return false;

            // Cruzamos con la tabla productos para obtener valores vigentes hoy
            $sql = "SELECT 
                        pd.codigo_producto, 
                        pd.cantidad,
                        pr.nombre,
                        pr.precio_usd,
                        pr.stock,
                        i.porcentaje as impuesto_porcentaje,
                        pr.estatus as producto_estatus
                    FROM presupuesto_detalle pd
                    INNER JOIN productos pr ON pd.codigo_producto = pr.codigo_interno
                    INNER JOIN impuestos i ON pr.impuesto_id = i.id
                    WHERE pd.presupuesto_id = ? AND pr.estatus = 'activo'";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$presupuesto_id]);
            
            return [
                'cotizacion' => $cotizacion,
                'detalles_actualizados' => $stmt->fetchAll(PDO::FETCH_ASSOC)
            ];
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Obtiene la cotización con los precios HISTÓRICOS guardados en su momento para el PDF original.
     */
    public function obtenerCotizacionConDetalles($presupuesto_id, $usuario_id) {
        try {
            $sql = "SELECT p.*, t.monto_bcv 
                    FROM presupuestos p
                    INNER JOIN tasa_cambio t ON p.tasa_bcv_id = t.id
                    WHERE p.id = ? AND p.usuario_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$presupuesto_id, $usuario_id]);
            $cabecera = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$cabecera) return false;

            // Detalles guardados en la tabla histórica de la cotización
            $sqlDetalle = "SELECT pd.codigo_producto, pd.cantidad, pd.precio_unitario_usd as precio_usd, pr.nombre 
                           FROM presupuesto_detalle pd
                           INNER JOIN productos pr ON pd.codigo_producto = pr.codigo_interno
                           WHERE pd.presupuesto_id = ?";
            $stmtDetalle = $this->db->prepare($sqlDetalle);
            $stmtDetalle->execute([$presupuesto_id]);
            $detalles = $stmtDetalle->fetchAll(PDO::FETCH_ASSOC);

            return [
                'cabecera' => $cabecera, 
                'detalles' => $detalles
            ];
        } catch (Exception $e) {
            return false;
        }
    }
}
?>