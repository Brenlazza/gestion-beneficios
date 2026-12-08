<?php
class Pago {
    private $conexion;
    public function __construct($conexion) { $this->conexion=$conexion; }

    public function listar($usuarioId=0,$administradorId=0) {
        $sql="SELECT p.*,v.cliente,v.total venta_total,u.nombre vendedor,c.nombre campania,
                    IF(rp.pago_id IS NULL,'PENDIENTE','INCLUIDO') estado_rendicion
              FROM pagos p INNER JOIN ventas v ON v.id=p.venta_id
              INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id
              INNER JOIN usuarios u ON u.id=vc.vendedor_id INNER JOIN campanias c ON c.id=vc.campania_id
              LEFT JOIN rendicion_pagos rp ON rp.pago_id=p.id";
        if($usuarioId>0){$sql.=' WHERE u.id=?';$filtro=$usuarioId;}else{$sql.=' WHERE c.creado_por=?';$filtro=$administradorId;}
        $sql.=' ORDER BY p.id DESC'; $stmt=$this->conexion->prepare($sql);$stmt->bind_param('i',$filtro);$stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function crear($ventaId,$fecha,$monto,$medio,$observacion,$usuarioId=0,$administradorId=0) {
        $sql="SELECT v.total,COALESCE(SUM(p.monto),0) pagado,u.id vendedor_id,c.creado_por
              FROM ventas v INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id
              INNER JOIN usuarios u ON u.id=vc.vendedor_id INNER JOIN campanias c ON c.id=vc.campania_id
              LEFT JOIN pagos p ON p.venta_id=v.id WHERE v.id=? GROUP BY v.id";
        $stmt=$this->conexion->prepare($sql);$stmt->bind_param('i',$ventaId);$stmt->execute();$venta=$stmt->get_result()->fetch_assoc();
        if(!$venta) throw new Exception('La venta no existe.');
        if($usuarioId>0 && (int)$venta['vendedor_id']!==$usuarioId) throw new Exception('La venta seleccionada no te pertenece.');
        if($administradorId>0 && (int)$venta['creado_por']!==$administradorId) throw new Exception('La venta no pertenece a una de tus campañas.');
        $saldo=(float)$venta['total']-(float)$venta['pagado'];
        if($monto<=0 || $monto>$saldo) throw new Exception('El pago debe ser mayor a cero y no puede superar el saldo de $'.number_format($saldo,2,',','.').'.');
        $stmt=$this->conexion->prepare('INSERT INTO pagos(venta_id,fecha_pago,monto,medio_pago,observacion) VALUES(?,?,?,?,?)');
        $stmt->bind_param('isdss',$ventaId,$fecha,$monto,$medio,$observacion); return $stmt->execute();
    }

    public function pendientesDeRendicion($usuarioId=0,$administradorId=0) {
        $sql="SELECT p.id,p.monto,p.fecha_pago,v.cliente,vc.id asignacion_id,c.nombre campania,u.nombre vendedor
              FROM pagos p INNER JOIN ventas v ON v.id=p.venta_id
              INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id
              INNER JOIN usuarios u ON u.id=vc.vendedor_id INNER JOIN campanias c ON c.id=vc.campania_id
              LEFT JOIN rendicion_pagos rp ON rp.pago_id=p.id WHERE rp.pago_id IS NULL";
        if($usuarioId>0){$sql.=' AND u.id=?';$filtro=$usuarioId;}else{$sql.=' AND c.creado_por=?';$filtro=$administradorId;}
        $sql.=' ORDER BY c.nombre,p.fecha_pago,p.id';$stmt=$this->conexion->prepare($sql);$stmt->bind_param('i',$filtro);$stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
