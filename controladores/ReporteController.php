<?php
require_once __DIR__.'/../librerias/PdfBasico.php';

class ReporteController {
    private $conexion;
    public function __construct($conexion){$this->conexion=$conexion;}

    public function inicio(){
        requiereAdministrador();$admin=(int)usuarioActual()['id'];
        $campanias=$this->campaniasActivas($admin);
        $campaniaId=isset($_GET['campania'])?(int)$_GET['campania']:0;
        $permitidas=array_column($campanias,'id');
        if(!$campaniaId||!in_array($campaniaId,$permitidas))$campaniaId=$permitidas?$permitidas[0]:0;
        $vendedores=$campaniaId?$this->resumenVendedores($campaniaId):[];
        $productos=$campaniaId?$this->productosCampania($campaniaId):[];
        require __DIR__.'/../vistas/reportes/inicio.php';
    }

    public function pdf(){
        requiereAdministrador();$admin=(int)usuarioActual()['id'];$campaniaId=(int)($_GET['campania']??0);$tipo=$_GET['tipo']??'';
        if(!in_array($tipo,['general','productos','vendedores']))exit('Tipo de reporte inválido.');
        $campania=$this->campaniaActiva($campaniaId,$admin);if(!$campania)exit('Campaña activa no encontrada o sin permiso.');
        $pdf=new PdfBasico();$pdf->nuevaPagina();
        $titulo=['general'=>'Reporte general de campaña','productos'=>'Reporte de productos','vendedores'=>'Reporte de ventas y rendiciones por vendedor'][$tipo];
        $this->encabezadoPdf($pdf,$titulo,$campania['nombre']);
        if($tipo==='general')$this->pdfGeneral($pdf,$campania);
        if($tipo==='productos')$this->pdfProductos($pdf,$campania,$this->productosCampania($campaniaId));
        if($tipo==='vendedores')$this->pdfVendedores($pdf,$campania,$this->resumenVendedores($campaniaId));
        $pdf->descargar('reporte_'.preg_replace('/[^a-z0-9]+/i','_',strtolower($tipo.'_'.$campania['nombre'])).'.pdf');
    }

    public function resumenVendedorPdf(){
        requiereSesion();if(esAdministrador())exit('Este reporte corresponde al perfil vendedor.');
        $vendedorId=(int)usuarioActual()['id'];
        $sql="SELECT v.id,v.fecha_venta,c.nombre campania,SUM(d.cantidad) productos,v.total
              FROM ventas v INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id
              INNER JOIN campanias c ON c.id=vc.campania_id INNER JOIN detalle_ventas d ON d.venta_id=v.id
              WHERE vc.vendedor_id=? GROUP BY v.id ORDER BY v.fecha_venta DESC,v.id DESC";
        $stmt=$this->conexion->prepare($sql);$stmt->bind_param('i',$vendedorId);$stmt->execute();$ventas=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $sql="SELECT
                COALESCE((SELECT SUM(p.monto) FROM pagos p INNER JOIN ventas v ON v.id=p.venta_id INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id WHERE vc.vendedor_id=?),0) recaudado,
                COALESCE((SELECT SUM(p.monto) FROM rendicion_pagos rp INNER JOIN rendiciones r ON r.id=rp.rendicion_id INNER JOIN pagos p ON p.id=rp.pago_id INNER JOIN ventas v ON v.id=p.venta_id INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id WHERE vc.vendedor_id=? AND r.estado='APROBADA'),0) rendido";
        $stmt=$this->conexion->prepare($sql);$stmt->bind_param('ii',$vendedorId,$vendedorId);$stmt->execute();$totales=$stmt->get_result()->fetch_assoc();
        $pdf=new PdfBasico();$pdf->nuevaPagina();$this->encabezadoPdf($pdf,'Reporte resumen para vendedor',usuarioActual()['nombre']);
        $y=115;$pdf->texto(40,$y,'Detalle de ventas',13,true);$y+=22;
        $this->cabeceraTabla($pdf,$y,['Fecha','Campaña','Productos','Monto'],[65,220,85,105]);$y+=20;
        foreach($ventas as $venta){if($y>760){$pdf->nuevaPagina();$y=55;$this->cabeceraTabla($pdf,$y,['Fecha','Campaña','Productos','Monto'],[65,220,85,105]);$y+=20;}$pdf->texto(40,$y,$this->fecha($venta['fecha_venta']),9);$pdf->texto(110,$y,$this->cortar($venta['campania'],32),9);$pdf->texto(335,$y,$venta['productos'],9);$pdf->texto(420,$y,'$ '.$this->dinero($venta['total']),9);$y+=18;}
        if(!$ventas){$pdf->texto(40,$y,'No hay ventas registradas.',10);$y+=22;}
        $y+=12;$pdf->texto(40,$y,'Total recaudado: $ '.$this->dinero($totales['recaudado']),11,true);$y+=20;
        $pdf->texto(40,$y,'Total rendido/entregado: $ '.$this->dinero($totales['rendido']),11,true);$y+=20;
        $pdf->texto(40,$y,'Pendiente de rendición: $ '.$this->dinero(max(0,$totales['recaudado']-$totales['rendido'])),11,true);
        $pdf->descargar('reporte_resumen_'.preg_replace('/[^a-z0-9]+/i','_',strtolower(usuarioActual()['nombre'])).'.pdf');
    }

    private function campaniasActivas($admin){
        $sql="SELECT c.*,
          COALESCE((SELECT SUM(p.monto) FROM pagos p INNER JOIN ventas v ON v.id=p.venta_id INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id WHERE vc.campania_id=c.id),0) recaudado,
          (SELECT COUNT(*) FROM ventas v INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id WHERE vc.campania_id=c.id) ventas,
          COALESCE((SELECT SUM(d.cantidad) FROM detalle_ventas d INNER JOIN ventas v ON v.id=d.venta_id INNER JOIN vendedores_campanias vc ON vc.id=v.vendedor_campania_id WHERE vc.campania_id=c.id),0) productos_vendidos
          FROM campanias c WHERE c.creado_por=? AND c.estado='ACTIVA' ORDER BY c.creado_en DESC,c.id DESC";
        $stmt=$this->conexion->prepare($sql);$stmt->bind_param('i',$admin);$stmt->execute();return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    private function campaniaActiva($id,$admin){$stmt=$this->conexion->prepare("SELECT * FROM campanias WHERE id=? AND creado_por=? AND estado='ACTIVA'");$stmt->bind_param('ii',$id,$admin);$stmt->execute();return $stmt->get_result()->fetch_assoc();}

    private function productosCampania($campaniaId){
        $sql="SELECT p.nombre,p.stock_inicial,p.stock_actual,COALESCE(SUM(d.cantidad),0) vendidos
              FROM productos p LEFT JOIN detalle_ventas d ON d.producto_id=p.id
              WHERE p.campania_id=? GROUP BY p.id ORDER BY p.nombre";
        $stmt=$this->conexion->prepare($sql);$stmt->bind_param('i',$campaniaId);$stmt->execute();return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    private function resumenVendedores($campaniaId){
        $sql="SELECT u.nombre,
          COALESCE((SELECT SUM(d.cantidad) FROM detalle_ventas d INNER JOIN ventas v ON v.id=d.venta_id WHERE v.vendedor_campania_id=vc.id),0) productos_vendidos,
          COALESCE((SELECT SUM(p.monto) FROM pagos p INNER JOIN ventas v ON v.id=p.venta_id WHERE v.vendedor_campania_id=vc.id),0) recaudado,
          COALESCE((SELECT SUM(p.monto) FROM rendicion_pagos rp INNER JOIN rendiciones r ON r.id=rp.rendicion_id INNER JOIN pagos p ON p.id=rp.pago_id INNER JOIN ventas v ON v.id=p.venta_id WHERE v.vendedor_campania_id=vc.id AND r.estado='APROBADA'),0) rendido
          FROM vendedores_campanias vc INNER JOIN usuarios u ON u.id=vc.vendedor_id
          WHERE vc.campania_id=? ORDER BY u.nombre";
        $stmt=$this->conexion->prepare($sql);$stmt->bind_param('i',$campaniaId);$stmt->execute();$filas=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach($filas as &$fila)$fila['pendiente']=max(0,$fila['recaudado']-$fila['rendido']);return $filas;
    }

    private function encabezadoPdf($pdf,$titulo,$subtitulo){$pdf->texto(40,45,'Sistema de Gestión de Beneficios',15,true);$pdf->texto(40,70,$titulo,18,true);$pdf->texto(40,92,$subtitulo,12);$pdf->texto(430,45,'Emisión: '.date('d/m/Y'),9);$pdf->linea(40,102,555,102);}
    private function cabeceraTabla($pdf,$y,$titulos,$anchos){$x=40;foreach($titulos as $i=>$titulo){$pdf->texto($x,$y,$titulo,9,true);$x+=$anchos[$i];}$pdf->linea(40,$y+6,555,$y+6);}
    private function pdfGeneral($pdf,$c){
        $resumen=$this->campaniasActivas((int)$c['creado_por']);foreach($resumen as $fila)if($fila['id']==$c['id'])$c=array_merge($c,$fila);
        $y=125;$ruta=!empty($c['imagen'])?realpath(__DIR__.'/../public/'.$c['imagen']):false;if($ruta&&$pdf->imagen($ruta,40,$y,190,125)){$x=250;}else{$x=40;}
        $pdf->texto($x,$y,'Información principal',13,true);$y+=22;$y=$pdf->parrafo($x,$y,300,'Descripción: '.$c['descripcion'],10,14);$pdf->texto($x,$y,'Inicio: '.$this->fecha($c['fecha_inicio']).' - Finalización: '.$this->fecha($c['fecha_fin']),10);$y+=18;$pdf->texto($x,$y,'Estado: '.$c['estado'],10,true);
        $y=285;$pdf->texto(40,$y,'Monto total recaudado: $ '.$this->dinero($c['recaudado']),12,true);$y+=24;$pdf->texto(40,$y,'Cantidad de ventas realizadas: '.$c['ventas'],12);$y+=24;$pdf->texto(40,$y,'Cantidad de productos vendidos: '.$c['productos_vendidos'],12);
    }
    private function pdfProductos($pdf,$c,$productos){$y=125;$this->cabeceraTabla($pdf,$y,['Producto','Stock inicial','Vendidos','Stock actual'],[245,90,80,90]);$y+=22;foreach($productos as $p){if($y>770){$pdf->nuevaPagina();$y=55;$this->cabeceraTabla($pdf,$y,['Producto','Stock inicial','Vendidos','Stock actual'],[245,90,80,90]);$y+=22;}$pdf->texto(40,$y,$this->cortar($p['nombre'],38),9);$pdf->texto(285,$y,$p['stock_inicial'],9);$pdf->texto(375,$y,$p['vendidos'],9);$pdf->texto(455,$y,$p['stock_actual'],9);$y+=19;}if(!$productos)$pdf->texto(40,$y,'No hay productos asociados.',10);}
    private function pdfVendedores($pdf,$c,$vendedores){$y=125;$this->cabeceraTabla($pdf,$y,['Vendedor','Productos','Recaudado','Rendido','Pendiente'],[175,70,90,90,90]);$y+=22;foreach($vendedores as $v){if($y>770){$pdf->nuevaPagina();$y=55;$this->cabeceraTabla($pdf,$y,['Vendedor','Productos','Recaudado','Rendido','Pendiente'],[175,70,90,90,90]);$y+=22;}$pdf->texto(40,$y,$this->cortar($v['nombre'],27),9);$pdf->texto(215,$y,$v['productos_vendidos'],9);$pdf->texto(285,$y,'$ '.$this->dinero($v['recaudado']),9);$pdf->texto(375,$y,'$ '.$this->dinero($v['rendido']),9);$pdf->texto(465,$y,'$ '.$this->dinero($v['pendiente']),9);$y+=19;}if(!$vendedores)$pdf->texto(40,$y,'No hay vendedores asignados.',10);}
    private function fecha($fecha){return date('d/m/Y',strtotime($fecha));}
    private function dinero($valor){return number_format((float)$valor,2,',','.');}
    private function cortar($texto,$largo){return mb_strlen($texto)>$largo?mb_substr($texto,0,$largo-3).'...':$texto;}
}
