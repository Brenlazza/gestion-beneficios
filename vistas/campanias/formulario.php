<?php
require __DIR__.'/../header.php';
require __DIR__.'/../navbar.php';
$editando=isset($campania);
?>
<main class="container-fluid py-4 px-lg-4">
  <div class="col-xl-8">
    <h2><?=$editando?'Editar':'Nueva'?> campaña</h2>
    <?php if(isset($error)):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
    <form method="post" enctype="multipart/form-data" class="card p-4">
      <div class="row g-3">
        <div class="col-md-7"><label class="form-label">Nombre</label><input class="form-control" name="nombre" value="<?=e($editando?$campania['nombre']:valorPost('nombre'))?>" required></div>
        <div class="col-12"><label class="form-label">Descripción</label><textarea class="form-control" name="descripcion" rows="3"><?=e($editando?$campania['descripcion']:valorPost('descripcion'))?></textarea></div>
        <div class="col-md-6"><label class="form-label">Fecha de inicio</label><input class="form-control" type="date" name="fecha_inicio" value="<?=e($editando?$campania['fecha_inicio']:valorPost('fecha_inicio'))?>" required></div>
        <div class="col-md-6"><label class="form-label">Fecha de finalización</label><input class="form-control" type="date" name="fecha_fin" value="<?=e($editando?$campania['fecha_fin']:valorPost('fecha_fin'))?>" required></div>
        <div class="col-12">
          <label class="form-label">Imagen representativa</label>
          <?php if($editando&&!empty($campania['imagen'])):?><div class="mb-2"><img class="imagen-campania-miniatura" src="<?=e($campania['imagen'])?>" alt="Imagen actual de la campaña"></div><?php endif;?>
          <?php if(!$editando||$campania['estado']==='ACTIVA'):?>
            <input class="form-control" type="file" name="imagen" accept="image/jpeg,image/png,image/webp">
            <div class="form-text">JPG, PNG o WEBP, hasta 3 MB. La imagen ayuda a identificar la campaña en el inicio y en los reportes.</div>
          <?php else:?>
            <div class="alert alert-secondary mb-0">Para reemplazar la imagen, primero la campaña debe estar activa.</div>
          <?php endif;?>
        </div>
      </div>
      <div class="mt-4"><button class="btn btn-primary"><?=icono('guardar')?>Guardar</button> <a class="btn btn-light" href="index.php?c=campania&a=inicio"><?=icono('flecha')?>Cancelar</a></div>
    </form>
  </div>
</main>
<?php require __DIR__.'/../footer.php';?>
