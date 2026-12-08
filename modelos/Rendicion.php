<?php
class Rendicion {
    private $conexion;
    public function __construct($conexion) { $this->conexion=$conexion; }

    public function listar($usuarioId=0,$administradorId=0) {
        $sql="SELECT r.*,u.nombre vendedor,c.nombre campania,COUNT(rp.pago_id) cantidad_pagos
              FROM rendiciones r INNER JOIN vendedores_campanias vc ON vc.id=r.vendedor_campania_id
              INNER JOIN usuarios u ON u.id=vc.vendedor_id INNER JOIN campanias c ON c.id=vc.campania_id
              LEFT JOIN rendicion_pagos rp ON rp.rendicion_id=r.id";
        if($usuarioId>0){$sql.=' WHERE u.id=?';$filtro=$usuarioId;}else{$sql.=' WHERE c.creado_por=?';$filtro=$administradorId;}
        $sql.=' GROUP BY r.id ORDER BY r.id DESC';$stmt=$this->conexion->prepare($sql);$stmt->bind_param('i',$filtro);$stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function crear($asignacion,$fecha,$pagoIds,$observacion,$usuarioId=0,$administradorId=0) {
        if(!$pagoIds) throw new Exception('Seleccioná al menos un pago para rendir.');
        $pagoIds=array_values(array_unique(array_map('intval',$pagoIds)));
        $this->conexion->begin_transaction();
        try {
            $total=0;
            foreach($pagoIds as $pagoId){
                $sql="SELECT p.monto,u.id vendedor_id,c.creado_por,vc.id asignacion_id,rp.pago_id ya_rendido
                      FROM pagos p INNER JOIN ventas v ON v.id=p.venta_id
                      INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id
                      INNER JOIN usuarios u ON u.id=vc.vendedor_id INNER JOIN campanias c ON c.id=vc.campania_id
                      LEFT JOIN rendicion_pagos rp ON rp.pago_id=p.id WHERE p.id=? FOR UPDATE";
                $stmt=$this->conexion->prepare($sql);$stmt->bind_param('i',$pagoId);$stmt->execute();$pago=$stmt->get_result()->fetch_assoc();
                if(!$pago || $pago['ya_rendido']) throw new Exception('Uno de los pagos ya no está disponible.');
                if((int)$pago['asignacion_id']!==$asignacion) throw new Exception('Todos los pagos deben pertenecer a la misma campaña y vendedor.');
                if($usuarioId>0 && (int)$pago['vendedor_id']!==$usuarioId) throw new Exception('No podés rendir pagos de otro vendedor.');
                if($administradorId>0 && (int)$pago['creado_por']!==$administradorId) throw new Exception('El pago no pertenece a una de tus campañas.');
                $total+=(float)$pago['monto'];
            }
            $stmt=$this->conexion->prepare('INSERT INTO rendiciones(vendedor_campania_id,fecha_rendicion,monto_declarado,observacion) VALUES(?,?,?,?)');
            $stmt->bind_param('isds',$asignacion,$fecha,$total,$observacion);$stmt->execute();$rendicionId=$this->conexion->insert_id;
            $stmt=$this->conexion->prepare('INSERT INTO rendicion_pagos(rendicion_id,pago_id) VALUES(?,?)');
            foreach($pagoIds as $pagoId){$stmt->bind_param('ii',$rendicionId,$pagoId);$stmt->execute();}
            $this->conexion->commit();return true;
        }catch(Exception $e){$this->conexion->rollback();throw $e;}
    }

    public function cambiarEstado($id,$estado,$administradorId) {
        $sql='UPDATE rendiciones r INNER JOIN vendedores_campanias vc ON vc.id=r.vendedor_campania_id INNER JOIN campanias c ON c.id=vc.campania_id SET r.estado=? WHERE r.id=? AND c.creado_por=?';
        $stmt=$this->conexion->prepare($sql);$stmt->bind_param('sii',$estado,$id,$administradorId);
        return $stmt->execute() && $stmt->affected_rows>0;
    }
}
