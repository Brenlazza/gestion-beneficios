<?php
require_once __DIR__.'/../modelos/Rendicion.php';require_once __DIR__.'/../modelos/Pago.php';
class RendicionController {
    private $modelo;private $pagosModelo;
    public function __construct($conexion){$this->modelo=new Rendicion($conexion);$this->pagosModelo=new Pago($conexion);}
    public function inicio(){requiereSesion();$usuarioId=esAdministrador()?0:usuarioActual()['id'];$adminId=esAdministrador()?usuarioActual()['id']:0;$rendiciones=$this->modelo->listar($usuarioId,$adminId);require __DIR__.'/../vistas/rendiciones/inicio.php';}
    public function crear(){requiereSesion();$usuarioId=esAdministrador()?0:usuarioActual()['id'];$adminId=esAdministrador()?usuarioActual()['id']:0;$pagos=$this->pagosModelo->pendientesDeRendicion($usuarioId,$adminId);if($_SERVER['REQUEST_METHOD']==='POST'){try{$this->modelo->crear((int)$_POST['asignacion_id'],valorPost('fecha_rendicion'),isset($_POST['pagos'])?$_POST['pagos']:[],valorPost('observacion'),$usuarioId,$adminId);mensaje('Rendición creada con los pagos seleccionados.');header('Location: index.php?c=rendicion&a=inicio');exit;}catch(Exception $e){$error=$e->getMessage();}}require __DIR__.'/../vistas/rendiciones/crear.php';}
    public function estado(){requiereAdministrador();$estado=valorPost('estado');if(in_array($estado,['APROBADA','OBSERVADA','PENDIENTE']))$this->modelo->cambiarEstado((int)$_POST['id'],$estado,usuarioActual()['id']);mensaje('Rendición revisada.');header('Location: index.php?c=rendicion&a=inicio');exit;}
}
