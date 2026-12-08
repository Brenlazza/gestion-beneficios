<?php
class Venta {
    private $conexion;
    public function __construct($conexion) { $this->conexion = $conexion; }

    public function listar($usuarioId=0, $administradorId=0) {
        $sql = "SELECT v.*,u.nombre vendedor,c.nombre campania,p.nombre producto,d.cantidad,
                       COALESCE(SUM(pg.monto),0) pagado,(v.total-COALESCE(SUM(pg.monto),0)) saldo
                FROM ventas v INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id
                INNER JOIN usuarios u ON u.id=vc.vendedor_id INNER JOIN campanias c ON c.id=vc.campania_id
                INNER JOIN detalle_ventas d ON d.venta_id=v.id INNER JOIN productos p ON p.id=d.producto_id
                LEFT JOIN pagos pg ON pg.venta_id=v.id";
        if ($usuarioId>0) { $sql.=' WHERE u.id=?'; $filtro=$usuarioId; }
        else { $sql.=' WHERE c.creado_por=?'; $filtro=$administradorId; }
        $sql.=' GROUP BY v.id,d.id ORDER BY v.id DESC';
        $stmt=$this->conexion->prepare($sql); $stmt->bind_param('i',$filtro); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function opcionesPago($usuarioId=0, $administradorId=0) {
        $sql = "SELECT v.id,v.cliente,v.total,c.nombre campania,u.nombre vendedor,
                       COALESCE(SUM(p.monto),0) pagado,(v.total-COALESCE(SUM(p.monto),0)) saldo
                FROM ventas v INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id
                INNER JOIN usuarios u ON u.id=vc.vendedor_id INNER JOIN campanias c ON c.id=vc.campania_id
                LEFT JOIN pagos p ON p.venta_id=v.id";
        if ($usuarioId>0) { $sql.=' WHERE u.id=?'; $filtro=$usuarioId; }
        else { $sql.=' WHERE c.creado_por=?'; $filtro=$administradorId; }
        $sql.=' GROUP BY v.id HAVING saldo>0 ORDER BY v.id DESC';
        $stmt=$this->conexion->prepare($sql); $stmt->bind_param('i',$filtro); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function crear($asignacion,$productoId,$fecha,$cliente,$telefono,$cantidad) {
        $this->conexion->begin_transaction();
        try {
            $stmt=$this->conexion->prepare("SELECT p.precio,p.stock_actual,p.campania_id,vc.campania_id asignacion_campania
                FROM productos p INNER JOIN vendedores_campanias vc ON vc.id=?
                WHERE p.id=? AND p.activo=1 AND vc.estado='ACTIVO' FOR UPDATE");
            $stmt->bind_param('ii',$asignacion,$productoId); $stmt->execute(); $producto=$stmt->get_result()->fetch_assoc();
            if(!$producto || $producto['campania_id']!=$producto['asignacion_campania']) throw new Exception('El producto no pertenece a la campaña seleccionada.');
            if($cantidad<1 || $producto['stock_actual']<$cantidad) throw new Exception('No hay stock suficiente.');
            $total=$producto['precio']*$cantidad;
            $stmt=$this->conexion->prepare('INSERT INTO ventas(vendedor_campania_id,fecha_venta,cliente,telefono_cliente,total) VALUES(?,?,?,?,?)');
            $stmt->bind_param('isssd',$asignacion,$fecha,$cliente,$telefono,$total); $stmt->execute(); $ventaId=$this->conexion->insert_id;
            $stmt=$this->conexion->prepare('INSERT INTO detalle_ventas(venta_id,producto_id,cantidad,precio_unitario,subtotal) VALUES(?,?,?,?,?)');
            $stmt->bind_param('iiidd',$ventaId,$productoId,$cantidad,$producto['precio'],$total); $stmt->execute();
            $stmt=$this->conexion->prepare('UPDATE productos SET stock_actual=stock_actual-? WHERE id=?');
            $stmt->bind_param('ii',$cantidad,$productoId); $stmt->execute(); $this->conexion->commit(); return true;
        } catch(Exception $e) { $this->conexion->rollback(); throw $e; }
    }

    public function entregar($id,$administradorId) {
        $hoy=date('Y-m-d');
        $sql="UPDATE ventas v INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id INNER JOIN campanias c ON c.id=vc.campania_id SET v.estado_entrega='ENTREGADA',v.fecha_entrega=? WHERE v.id=? AND c.creado_por=?";
        $stmt=$this->conexion->prepare($sql); $stmt->bind_param('sii',$hoy,$id,$administradorId);
        return $stmt->execute() && $stmt->affected_rows>0;
    }
}
