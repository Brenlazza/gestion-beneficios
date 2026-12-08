<?php
require_once __DIR__.'/../modelos/Pago.php';require_once __DIR__.'/../modelos/Venta.php';
class PagoController {
    private $modelo;private $ventas;
    public function __construct($conexion){$this->modelo=new Pago($conexion);$this->ventas=new Venta($conexion);}
    public function inicio(){requiereSesion();$usuarioId=esAdministrador()?0:usuarioActual()['id'];$adminId=esAdministrador()?usuarioActual()['id']:0;$pagos=$this->modelo->listar($usuarioId,$adminId);require __DIR__.'/../vistas/pagos/inicio.php';}
    public function crear(){requiereSesion();$usuarioId=esAdministrador()?0:usuarioActual()['id'];$adminId=esAdministrador()?usuarioActual()['id']:0;$ventas=$this->ventas->opcionesPago($usuarioId,$adminId);if($_SERVER['REQUEST_METHOD']==='POST'){try{$this->modelo->crear((int)$_POST['venta_id'],valorPost('fecha_pago'),(float)$_POST['monto'],valorPost('medio_pago'),valorPost('observacion'),$usuarioId,$adminId);mensaje('Pago registrado y vinculado a la venta.');header('Location: index.php?c=pago&a=inicio');exit;}catch(Exception $e){$error=$e->getMessage();}}require __DIR__.'/../vistas/pagos/crear.php';}
}
