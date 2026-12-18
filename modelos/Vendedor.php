<?php
class Vendedor {
    private $conexion;
    public function __construct($conexion) { $this->conexion = $conexion; }

    public function listarDisponibles($administradorId) {
        $sql = "SELECT u.id,u.nombre,u.email,u.telefono,u.activo,
                       COUNT(DISTINCT CASE WHEN c.creado_por=? THEN vc.id END) campanias_propias
                FROM usuarios u
                LEFT JOIN vendedores_campanias vc ON vc.vendedor_id=u.id
                LEFT JOIN campanias c ON c.id=vc.campania_id
                WHERE u.rol='VENDEDOR'
                  AND NOT EXISTS (
                    SELECT 1 FROM vendedores_campanias otra
                    INNER JOIN campanias ca ON ca.id=otra.campania_id
                    WHERE otra.vendedor_id=u.id AND otra.estado='ACTIVO'
                      AND ca.estado='ACTIVA' AND ca.creado_por<>?
                  )
                GROUP BY u.id ORDER BY u.nombre";
        $stmt=$this->conexion->prepare($sql); $stmt->bind_param('ii',$administradorId,$administradorId); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function asignaciones($administradorId) {
        $sql = "SELECT vc.id,vc.estado,vc.observacion,u.nombre vendedor,c.nombre campania,c.estado campania_estado
                FROM vendedores_campanias vc
                INNER JOIN usuarios u ON u.id=vc.vendedor_id
                INNER JOIN campanias c ON c.id=vc.campania_id
                WHERE c.creado_por=? ORDER BY vc.id DESC";
        $stmt=$this->conexion->prepare($sql); $stmt->bind_param('i',$administradorId); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function asignar($vendedor, $campania, $administradorId) {
        $sqlOtro = "SELECT COUNT(*) total FROM vendedores_campanias vc INNER JOIN campanias c ON c.id=vc.campania_id
                    WHERE vc.vendedor_id=? AND vc.estado='ACTIVO' AND c.estado='ACTIVA' AND c.creado_por<>?";
        $stmt=$this->conexion->prepare($sqlOtro); $stmt->bind_param('ii',$vendedor,$administradorId); $stmt->execute();
        if ((int)$stmt->get_result()->fetch_assoc()['total'] > 0) throw new Exception('El vendedor ya está asignado a una campaña activa de otro administrador.');

        $sql = "INSERT INTO vendedores_campanias(vendedor_id,campania_id,estado,observacion)
                SELECT u.id,c.id,'ACTIVO',NULL FROM usuarios u INNER JOIN campanias c ON c.id=?
                WHERE u.id=? AND u.rol='VENDEDOR' AND u.activo=1 AND c.creado_por=? AND c.estado='ACTIVA'";
        $stmt=$this->conexion->prepare($sql); $stmt->bind_param('iii',$campania,$vendedor,$administradorId);
        if (!$stmt->execute() || $stmt->affected_rows===0) throw new Exception('No se pudo realizar la asignación.');
        return true;
    }

    public function cambiarEstado($id, $estado, $observacion, $administradorId) {
        if($estado==='ACTIVO'){
            $sql="SELECT vc.vendedor_id FROM vendedores_campanias vc INNER JOIN campanias c ON c.id=vc.campania_id WHERE vc.id=? AND c.creado_por=?";
            $stmt=$this->conexion->prepare($sql);$stmt->bind_param('ii',$id,$administradorId);$stmt->execute();$fila=$stmt->get_result()->fetch_assoc();
            if(!$fila)throw new Exception('La asignación no te pertenece.');
            $vendedorId=(int)$fila['vendedor_id'];
            $sql="SELECT COUNT(*) total FROM vendedores_campanias otra INNER JOIN campanias ca ON ca.id=otra.campania_id WHERE otra.vendedor_id=? AND otra.estado='ACTIVO' AND ca.estado='ACTIVA' AND ca.creado_por<>?";
            $stmt=$this->conexion->prepare($sql);$stmt->bind_param('ii',$vendedorId,$administradorId);$stmt->execute();
            if((int)$stmt->get_result()->fetch_assoc()['total']>0)throw new Exception('No se puede reactivar: el vendedor participa en una campaña activa de otro administrador.');
        }
        $sql = 'UPDATE vendedores_campanias vc INNER JOIN campanias c ON c.id=vc.campania_id SET vc.estado=?,vc.observacion=? WHERE vc.id=? AND c.creado_por=?';
        $stmt=$this->conexion->prepare($sql); $stmt->bind_param('ssii',$estado,$observacion,$id,$administradorId);
        return $stmt->execute();
    }

    public function opcionesAsignacion($usuarioId, $administradorId=0, $soloActivas=true) {
        $sql = "SELECT vc.id,vc.campania_id,u.nombre vendedor,c.nombre campania,c.descripcion
                FROM vendedores_campanias vc INNER JOIN usuarios u ON u.id=vc.vendedor_id
                INNER JOIN campanias c ON c.id=vc.campania_id WHERE vc.estado='ACTIVO'";
        if ($soloActivas) $sql .= " AND c.estado='ACTIVA'";
        if ($usuarioId>0) {
            $stmt=$this->conexion->prepare($sql.' AND u.id=? ORDER BY c.nombre');
            $stmt->bind_param('i',$usuarioId); $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        $stmt=$this->conexion->prepare($sql.' AND c.creado_por=? ORDER BY c.nombre,u.nombre');
        $stmt->bind_param('i',$administradorId); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function campaniasDelVendedor($vendedorId) {
        $sql = 'SELECT vc.estado,vc.observacion,c.nombre,c.descripcion,c.fecha_inicio,c.fecha_fin,c.estado campania_estado
                FROM vendedores_campanias vc INNER JOIN campanias c ON c.id=vc.campania_id
                WHERE vc.vendedor_id=? ORDER BY vc.id DESC';
        $stmt=$this->conexion->prepare($sql); $stmt->bind_param('i',$vendedorId); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function historial($vendedorId,$estado,$texto,$desde,$hasta) {
        $buscar='%'.$texto.'%';
        $sql="SELECT c.nombre,c.fecha_inicio,c.fecha_fin,c.estado,
                COALESCE((SELECT SUM(d.cantidad) FROM detalle_ventas d INNER JOIN ventas v ON v.id=d.venta_id WHERE v.vendedor_campania_id=vc.id),0) productos_vendidos,
                COALESCE((SELECT SUM(p.monto) FROM pagos p INNER JOIN ventas v ON v.id=p.venta_id WHERE v.vendedor_campania_id=vc.id),0) recaudado
              FROM vendedores_campanias vc INNER JOIN campanias c ON c.id=vc.campania_id
              WHERE vc.vendedor_id=? AND c.estado IN ('ACTIVA','CERRADA')
                AND (?='' OR c.estado=?) AND (?='' OR c.nombre LIKE ?)
                AND (?='' OR c.fecha_inicio>=?) AND (?='' OR c.fecha_fin<=?)
              ORDER BY c.fecha_inicio DESC,c.id DESC";
        $stmt=$this->conexion->prepare($sql);
        $stmt->bind_param('issssssss',$vendedorId,$estado,$estado,$texto,$buscar,$desde,$desde,$hasta,$hasta);
        $stmt->execute();return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
