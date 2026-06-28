<?php
// santarosa/models/PedidoModel.php
class PedidoModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Registra un nuevo pedido y sus detalles bajo una transacción segura de PDO.
     */
    public function registrarPedido($usuario_id, $tasa_bcv_id, $subtotal_exento, $subtotal_gravado, $iva, $total_usd, $detalles) {
        try {
            $this->db->beginTransaction();

            $sql = "INSERT INTO pedidos (usuario_id, tasa_bcv_id, subtotal_exento_usd, subtotal_gravado_usd, impuesto_iva_usd, total_general_usd, estatus, fecha_pedido, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, 'en_preparacion', NOW(), NOW())";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$usuario_id, $tasa_bcv_id, $subtotal_exento, $subtotal_gravado, $iva, $total_usd]);
            $pedido_id = $this->db->lastInsertId();

            $sqlDetalle = "INSERT INTO pedido_detalle (pedido_id, codigo_producto, cantidad, precio_unitario_usd, iva_porcentaje_aplicado, created_at) 
                           VALUES (?, ?, ?, ?, ?, NOW())";
            $stmtDetalle = $this->db->prepare($sqlDetalle);

            foreach ($detalles as $codigo => $item) {
                $stmtDetalle->execute([
                    $pedido_id, 
                    $codigo, 
                    $item['cantidad'], 
                    $item['precio_usd'], 
                    $item['impuesto_porcentaje']
                ]);
            }

            $this->db->commit();
            return $pedido_id;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Obtiene el listado histórico de pedidos de un usuario específico.
     */
    public function obtenerPedidosPorUsuario($usuario_id) {
        try {
            $sql = "SELECT p.*, t.monto_bcv as tasa_historica 
                    FROM pedidos p
                    INNER JOIN tasa_cambio t ON p.tasa_bcv_id = t.id
                    WHERE p.usuario_id = ? 
                    ORDER BY p.fecha_pedido DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$usuario_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Obtiene la cabecera y el detalle histórico de un pedido para redibujar su PDF original.
     */
    public function obtenerPedidoConDetalles($pedido_id, $usuario_id) {
        try {
            $sql = "SELECT p.*, t.monto_bcv 
                    FROM pedidos p
                    INNER JOIN tasa_cambio t ON p.tasa_bcv_id = t.id
                    WHERE p.id = ? AND p.usuario_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$pedido_id, $usuario_id]);
            $cabecera = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$cabecera) return false;

            $sqlDetalle = "SELECT pd.codigo_producto, pd.cantidad, pd.precio_unitario_usd as precio_usd, pr.nombre 
                           FROM pedido_detalle pd
                           INNER JOIN productos pr ON pd.codigo_producto = pr.codigo_interno
                           WHERE pd.pedido_id = ?";
            $stmtDetalle = $this->db->prepare($sqlDetalle);
            $stmtDetalle->execute([$pedido_id]);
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