<?php
require_once __DIR__.'/../modelos/Vendedor.php';require_once __DIR__.'/../modelos/Campania.php';require_once __DIR__.'/../modelos/Usuario.php';
class VendedorController {
    private $modelo;private $campanias;private $usuarios;
    public function __construct($conexion){$this->modelo=new Vendedor($conexion);$this->campanias=new Campania($conexion);$this->usuarios=new Usuario($conexion);}
    public function inicio(){requiereAdministrador();$admin=usuarioActual()['id'];$vendedores=$this->modelo->listarDisponibles($admin);$asignaciones=$this->modelo->asignaciones($admin);require __DIR__.'/../vistas/vendedores/inicio.php';}
    public function crear(){requiereAdministrador();if($_SERVER['REQUEST_METHOD']==='POST'){$nombre=valorPost('nombre');$email=valorPost('email');$clave=valorPost('password');if($nombre===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($clave)<6)$error='Completá correctamente todos los campos.';elseif($this->usuarios->buscarPorEmail($email))$error='Ese correo ya está registrado.';else{$this->usuarios->crear($nombre,$email,password_hash($clave,PASSWORD_DEFAULT),'VENDEDOR');mensaje('Vendedor registrado. Ahora podés asignarlo a una campaña.');header('Location: index.php?c=vendedor&a=inicio');exit;}}require __DIR__.'/../vistas/vendedores/crear.php';}
    public function asignar(){requiereAdministrador();$admin=usuarioActual()['id'];$vendedores=$this->modelo->listarDisponibles($admin);$campanias=$this->campanias->listarActivas($admin);if($_SERVER['REQUEST_METHOD']==='POST'){try{$this->modelo->asignar((int)$_POST['vendedor_id'],(int)$_POST['campania_id'],$admin);mensaje('Vendedor asignado a la campaña.');header('Location: index.php?c=vendedor&a=inicio');exit;}catch(Exception $e){$error=$e->getMessage();}}require __DIR__.'/../vistas/vendedores/asignar.php';}
    public function estado(){requiereAdministrador();$estado=valorPost('estado');$observacion=valorPost('observacion');if($estado==='INACTIVO'&&$observacion==='')mensaje('Indicá el motivo de la desactivación.','danger');elseif(in_array($estado,['ACTIVO','INACTIVO','PENDIENTE']))try{$this->modelo->cambiarEstado((int)$_POST['id'],$estado,$observacion,usuarioActual()['id']);mensaje('Asignación actualizada.');}catch(Exception $e){mensaje($e->getMessage(),'danger');}header('Location: index.php?c=vendedor&a=inicio');exit;}
    public function historial(){
        requiereSesion();if(esAdministrador()){header('Location: index.php?c=home&a=panel');exit;}
        $estado=isset($_GET['estado'])&&in_array($_GET['estado'],['ACTIVA','CERRADA'])?$_GET['estado']:'';
        $texto=isset($_GET['q'])?trim($_GET['q']):'';$desde=isset($_GET['desde'])?$_GET['desde']:'';$hasta=isset($_GET['hasta'])?$_GET['hasta']:'';
        $historial=$this->modelo->historial((int)usuarioActual()['id'],$estado,$texto,$desde,$hasta);
        require __DIR__.'/../vistas/vendedores/historial.php';
    }
}
