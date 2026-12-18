<?php require __DIR__.'/../header.php';require __DIR__.'/../navbar.php';?>
<main class="container-fluid py-4 px-lg-4">
  <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
    <div><h2 class="mb-0">Campañas</h2><span class="text-secondary">Creá, activá o cerrá beneficios.</span></div>
    <a class="btn btn-primary" href="index.php?c=campania&a=crear"><?=icono('agregar')?>Nueva campaña</a>
  </div>
  <div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Imagen</th><th>Nombre</th><th>Fechas</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody><?php if(!$campanias):?><tr><td colspan="5" class="vacio">No hay campañas cargadas.</td></tr><?php else:foreach($campanias as $c):?><tr>
      <td><?php if($c['imagen']):?><img class="imagen-campania-tabla" src="<?=e($c['imagen'])?>" alt=""><?php else:?><span class="text-secondary">Sin imagen</span><?php endif;?></td>
      <td><strong><?=e($c['nombre'])?></strong><small class="d-block text-secondary"><?=e($c['descripcion'])?></small></td>
      <td><?=e($c['fecha_inicio'])?><br><small>hasta <?=e($c['fecha_fin'])?></small></td>
      <td><span class="badge estado text-bg-<?=$c['estado']==='ACTIVA'?'success':($c['estado']==='CERRADA'?'secondary':'warning')?>"><?=e($c['estado'])?></span></td>
      <td><div class="acciones"><a class="btn btn-sm btn-outline-primary" href="index.php?c=campania&a=editar&id=<?=$c['id']?>"><?=icono('editar')?>Editar</a><form method="post" action="index.php?c=campania&a=estado"><input type="hidden" name="id" value="<?=$c['id']?>"><select class="form-select form-select-sm" name="estado" onchange="this.form.submit()"><option>Cambiar estado</option><option value="BORRADOR">Borrador</option><option value="ACTIVA">Activar</option><option value="CERRADA">Cerrar</option></select></form></div></td>
    </tr><?php endforeach;endif;?></tbody>
  </table></div></div>
</main>
<?php require __DIR__.'/../footer.php';?>
