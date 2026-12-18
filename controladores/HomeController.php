<?php
require_once __DIR__.'/../modelos/Campania.php';require_once __DIR__.'/../modelos/Vendedor.php';
class HomeController {
    private $conexion;
    public function __construct($conexion){$this->conexion=$conexion;}
    public function inicio(){
        if(usuarioActual()){header('Location: index.php?c=home&a=panel');exit;}
        $campaniaModelo=new Campania($this->conexion);
        $campaniaActiva=$campaniaModelo->activaMasReciente();
        require __DIR__.'/../vistas/home/inicio.php';
    }
    public function nosotros(){require __DIR__.'/../vistas/paginas/nosotros.php';}
    public function comoFunciona(){require __DIR__.'/../vistas/paginas/como_funciona.php';}
    public function preguntas(){require __DIR__.'/../vistas/paginas/preguntas.php';}
    public function contacto(){require __DIR__.'/../vistas/paginas/contacto.php';}
    public function privacidad(){require __DIR__.'/../vistas/paginas/privacidad.php';}
    public function terminos(){require __DIR__.'/../vistas/paginas/terminos.php';}
    public function panel(){
        requiereSesion();$stats=['vendido'=>0,'stock'=>0,'vendedores'=>0,'recaudado'=>0,'pendiente'=>0,'ventas'=>0,'productos_vendidos'=>0];
        if(esAdministrador()){
            $admin=(int)usuarioActual()['id'];$campaniaModelo=new Campania($this->conexion);$campaniasActivas=$campaniaModelo->listarActivas($admin);
            $campaniaId=isset($_GET['campania'])?(int)$_GET['campania']:0;$permitidas=array_column($campaniasActivas,'id');if(!$campaniaId||!in_array($campaniaId,$permitidas))$campaniaId=$permitidas?$permitidas[0]:0;
            $campania=$campaniaId?$campaniaModelo->buscar($campaniaId,$admin):null;$movimientos=[];$stockBajo=[];$masVendidos=[];
            if($campaniaId){
                $stats['vendido']=$this->valorCampania('SELECT COALESCE(SUM(v.total),0) valor FROM ventas v INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id WHERE vc.campania_id=?',$campaniaId);
                $stats['stock']=$this->valorCampania('SELECT COALESCE(SUM(stock_actual),0) valor FROM productos WHERE activo=1 AND campania_id=?',$campaniaId);
                $stats['vendedores']=$this->valorCampania("SELECT COUNT(*) valor FROM vendedores_campanias WHERE estado='ACTIVO' AND campania_id=?",$campaniaId);
                $stats['recaudado']=$this->valorCampania('SELECT COALESCE(SUM(p.monto),0) valor FROM pagos p INNER JOIN ventas v ON v.id=p.venta_id INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id WHERE vc.campania_id=?',$campaniaId);
                $stats['ventas']=$this->valorCampania('SELECT COUNT(*) valor FROM ventas v INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id WHERE vc.campania_id=?',$campaniaId);
                $stats['productos_vendidos']=$this->valorCampania('SELECT COALESCE(SUM(d.cantidad),0) valor FROM detalle_ventas d INNER JOIN ventas v ON v.id=d.venta_id INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id WHERE vc.campania_id=?',$campaniaId);
                $stats['pendiente']=$stats['vendido']-$stats['recaudado'];
                $stmt=$this->conexion->prepare("SELECT v.fecha_venta fecha,CONCAT('Venta a ',v.cliente) detalle,v.total monto FROM ventas v INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id WHERE vc.campania_id=? ORDER BY v.id DESC LIMIT 5");$stmt->bind_param('i',$campaniaId);$stmt->execute();$movimientos=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $stmt=$this->conexion->prepare('SELECT nombre,stock_actual FROM productos WHERE activo=1 AND stock_actual<=stock_minimo AND campania_id=? ORDER BY stock_actual LIMIT 5');$stmt->bind_param('i',$campaniaId);$stmt->execute();$stockBajo=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $stmt=$this->conexion->prepare('SELECT p.nombre,SUM(d.cantidad) cantidad FROM detalle_ventas d INNER JOIN productos p ON p.id=d.producto_id WHERE p.campania_id=? GROUP BY p.id ORDER BY cantidad DESC LIMIT 5');$stmt->bind_param('i',$campaniaId);$stmt->execute();$masVendidos=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            }
        }else{
            $id=(int)usuarioActual()['id'];$vendedorModelo=new Vendedor($this->conexion);$campaniasVendedor=$vendedorModelo->campaniasDelVendedor($id);
            $stats['vendido']=$this->valorUsuario('SELECT COALESCE(SUM(v.total),0) valor FROM ventas v INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id WHERE vc.vendedor_id=?',$id);
            $stats['recaudado']=$this->valorUsuario('SELECT COALESCE(SUM(p.monto),0) valor FROM pagos p INNER JOIN ventas v ON v.id=p.venta_id INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id WHERE vc.vendedor_id=?',$id);
            $rendido=$this->valorUsuario("SELECT COALESCE(SUM(r.monto_declarado),0) valor FROM rendiciones r INNER JOIN vendedores_campanias vc ON vc.id=r.vendedor_campania_id WHERE vc.vendedor_id=? AND r.estado='APROBADA'",$id);
            $stats['pendiente']=$stats['recaudado']-$rendido;$campania=null;$campaniasActivas=[];$movimientos=[];$stockBajo=[];$masVendidos=[];
        }require __DIR__.'/../vistas/home/panel.php';
    }
    private function valorCampania($sql,$id){$stmt=$this->conexion->prepare($sql);$stmt->bind_param('i',$id);$stmt->execute();return(float)$stmt->get_result()->fetch_assoc()['valor'];}
    private function valorUsuario($sql,$id){return $this->valorCampania($sql,$id);}
    public function buscar(){
        requiereSesion();$texto=isset($_GET['q'])?trim($_GET['q']):'';$resultados=[];
        if($texto!==''){$buscar='%'.$texto.'%';
            if(esAdministrador()){$admin=usuarioActual()['id'];$consultas=[['tipo'=>'Campaña','sql'=>'SELECT id,nombre titulo,descripcion detalle FROM campanias WHERE creado_por=? AND (nombre LIKE ? OR descripcion LIKE ?)','url'=>'index.php?c=campania&a=inicio'],['tipo'=>'Producto','sql'=>'SELECT p.id,p.nombre titulo,p.descripcion detalle FROM productos p INNER JOIN campanias c ON c.id=p.campania_id WHERE c.creado_por=? AND (p.nombre LIKE ? OR p.descripcion LIKE ?)','url'=>'index.php?c=producto&a=inicio'],['tipo'=>'Vendedor','sql'=>"SELECT DISTINCT u.id,u.nombre titulo,u.email detalle FROM usuarios u INNER JOIN vendedores_campanias vc ON vc.vendedor_id=u.id INNER JOIN campanias c ON c.id=vc.campania_id WHERE c.creado_por=? AND (u.nombre LIKE ? OR u.email LIKE ?)",'url'=>'index.php?c=vendedor&a=inicio']];foreach($consultas as $consulta){$stmt=$this->conexion->prepare($consulta['sql']);$stmt->bind_param('iss',$admin,$buscar,$buscar);$stmt->execute();foreach($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $fila){$fila['tipo']=$consulta['tipo'];$fila['url']=$consulta['url'];$resultados[]=$fila;}}}
            else{$id=usuarioActual()['id'];$sql='SELECT DISTINCT c.id,c.nombre titulo,c.descripcion detalle FROM campanias c INNER JOIN vendedores_campanias vc ON vc.campania_id=c.id WHERE vc.vendedor_id=? AND (c.nombre LIKE ? OR c.descripcion LIKE ?)';$stmt=$this->conexion->prepare($sql);$stmt->bind_param('iss',$id,$buscar,$buscar);$stmt->execute();foreach($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $fila){$fila['tipo']='Campaña asignada';$fila['url']='index.php?c=home&a=panel';$resultados[]=$fila;}}
        }require __DIR__.'/../vistas/home/buscar.php';
    }
}
