<?php
class ReporteController {
    private $conexion;
    public function __construct($conexion){$this->conexion=$conexion;}
    public function inicio(){
        requiereAdministrador();$admin=usuarioActual()['id'];
        $sql="SELECT u.nombre vendedor,COUNT(DISTINCT v.id) cantidad,COALESCE(SUM(v.total),0) total FROM usuarios u INNER JOIN vendedores_campanias vc ON vc.vendedor_id=u.id INNER JOIN campanias c ON c.id=vc.campania_id LEFT JOIN ventas v ON v.vendedor_campania_id=vc.id WHERE c.creado_por=? GROUP BY u.id ORDER BY total DESC";$stmt=$this->conexion->prepare($sql);$stmt->bind_param('i',$admin);$stmt->execute();$ventas=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $sql="SELECT c.nombre,
                    COALESCE((SELECT SUM(v.total) FROM ventas v INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id WHERE vc.campania_id=c.id),0) vendido,
                    COALESCE((SELECT SUM(p.monto) FROM pagos p INNER JOIN ventas vp ON vp.id=p.venta_id INNER JOIN vendedores_campanias x ON x.id=vp.vendedor_campania_id WHERE x.campania_id=c.id),0) recaudado
              FROM campanias c WHERE c.creado_por=? ORDER BY c.id DESC";$stmt=$this->conexion->prepare($sql);$stmt->bind_param('i',$admin);$stmt->execute();$campanias=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $sql='SELECT r.estado,COUNT(*) cantidad,COALESCE(SUM(r.monto_declarado),0) total FROM rendiciones r INNER JOIN vendedores_campanias vc ON vc.id=r.vendedor_campania_id INNER JOIN campanias c ON c.id=vc.campania_id WHERE c.creado_por=? GROUP BY r.estado';$stmt=$this->conexion->prepare($sql);$stmt->bind_param('i',$admin);$stmt->execute();$rendiciones=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $sql='SELECT p.nombre,p.stock_actual,p.stock_minimo,c.nombre campania FROM productos p INNER JOIN campanias c ON c.id=p.campania_id WHERE p.activo=1 AND c.creado_por=? ORDER BY p.stock_actual';$stmt=$this->conexion->prepare($sql);$stmt->bind_param('i',$admin);$stmt->execute();$stock=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $sql="SELECT DATE_FORMAT(v.fecha_venta,'%d/%m') dia,SUM(v.total) total FROM ventas v INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id INNER JOIN campanias c ON c.id=vc.campania_id WHERE v.fecha_venta>=DATE_SUB(CURDATE(),INTERVAL 6 DAY) AND c.creado_por=? GROUP BY v.fecha_venta ORDER BY v.fecha_venta";$stmt=$this->conexion->prepare($sql);$stmt->bind_param('i',$admin);$stmt->execute();$semanal=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        require __DIR__.'/../vistas/reportes/inicio.php';
    }
}
