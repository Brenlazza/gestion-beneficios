<?php
require_once __DIR__.'/../modelos/Campania.php';
class CampaniaController {
    private $modelo;
    private $errorImagen='';
    public function __construct($conexion){$this->modelo=new Campania($conexion);}
    public function inicio(){requiereAdministrador();$campanias=$this->modelo->listarTodos(usuarioActual()['id']);require __DIR__.'/../vistas/campanias/inicio.php';}
    public function crear(){
        requiereAdministrador();
        if($_SERVER['REQUEST_METHOD']==='POST'){
            if(valorPost('fecha_fin')<valorPost('fecha_inicio')) $error='La fecha de fin no puede ser anterior al inicio.';
            else{
                $imagen=$this->guardarImagen('');
                if($this->errorImagen!=='') $error=$this->errorImagen;
                else{
                    $this->modelo->crear(valorPost('nombre'),valorPost('descripcion'),$imagen,valorPost('fecha_inicio'),valorPost('fecha_fin'),usuarioActual()['id']);
                    mensaje('Campaña creada.');header('Location: index.php?c=campania&a=inicio');exit;
                }
            }
        }
        require __DIR__.'/../vistas/campanias/formulario.php';
    }
    public function editar(){
        requiereAdministrador();
        $campania=$this->modelo->buscar((int)$_GET['id'],usuarioActual()['id']);
        if(!$campania) exit('Campaña no encontrada o sin permiso.');
        if($_SERVER['REQUEST_METHOD']==='POST'){
            if(valorPost('fecha_fin')<valorPost('fecha_inicio')) $error='La fecha de fin no puede ser anterior al inicio.';
            else{
                $imagen=$campania['imagen'];
                if(isset($_FILES['imagen']) && $_FILES['imagen']['error']!==UPLOAD_ERR_NO_FILE){
                    if($campania['estado']!=='ACTIVA') $error='La imagen solo puede reemplazarse mientras la campaña está activa.';
                    else{$imagen=$this->guardarImagen($imagen);if($this->errorImagen!=='')$error=$this->errorImagen;}
                }
                if(!isset($error)){
                    $this->modelo->editar($campania['id'],valorPost('nombre'),valorPost('descripcion'),$imagen,valorPost('fecha_inicio'),valorPost('fecha_fin'),usuarioActual()['id']);
                    mensaje('Campaña actualizada.');header('Location: index.php?c=campania&a=inicio');exit;
                }
            }
        }
        require __DIR__.'/../vistas/campanias/formulario.php';
    }
    public function estado(){requiereAdministrador();$estado=valorPost('estado');if(in_array($estado,['BORRADOR','ACTIVA','CERRADA']))$this->modelo->cambiarEstado((int)$_POST['id'],$estado,usuarioActual()['id']);mensaje('Estado actualizado.');header('Location: index.php?c=campania&a=inicio');exit;}

    private function guardarImagen($actual){
        if(!isset($_FILES['imagen']) || $_FILES['imagen']['error']===UPLOAD_ERR_NO_FILE) return $actual;
        if($_FILES['imagen']['error']!==UPLOAD_ERR_OK || $_FILES['imagen']['size']>3*1024*1024){$this->errorImagen='La imagen no pudo cargarse o supera los 3 MB.';return $actual;}
        $datos=@getimagesize($_FILES['imagen']['tmp_name']);
        $permitidos=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
        if(!$datos || !isset($permitidos[$datos['mime']])){$this->errorImagen='La imagen debe ser JPG, PNG o WEBP.';return $actual;}
        $carpeta=__DIR__.'/../public/uploads/campanias';
        if(!is_dir($carpeta)) mkdir($carpeta,0775,true);
        $nombre='campania_'.usuarioActual()['id'].'_'.time().'_'.mt_rand(100,999).'.'.$permitidos[$datos['mime']];
        if(!move_uploaded_file($_FILES['imagen']['tmp_name'],$carpeta.'/'.$nombre)){$this->errorImagen='No se pudo guardar la imagen.';return $actual;}
        return 'uploads/campanias/'.$nombre;
    }
}
