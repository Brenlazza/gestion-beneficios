<?php require __DIR__.'/../header.php'; require __DIR__.'/../navbar.php'; ?>
<main class="container pagina-estatica py-5">
  <header class="encabezado-pagina mb-5"><span class="badge text-bg-primary mb-3"><?=icono('ayuda')?> Ayuda</span><h1 class="display-6 fw-bold titulo-con-icono"><?=icono('ayuda','icono-naranja icono-lg')?> Preguntas frecuentes</h1><p class="lead text-secondary">Respuestas rápidas sobre el uso del sistema.</p></header>
  <div class="accordion" id="preguntasFrecuentes">
    <?php $preguntas=[
      ['¿Quién puede registrarse públicamente?','El registro público está destinado a vendedores. Las cuentas de administrador son creadas de manera controlada desde la base de datos.'],
      ['¿Un administrador puede ver campañas ajenas?','No. Cada administrador solamente puede consultar y administrar las campañas que creó y la información relacionada con ellas.'],
      ['¿Qué sucede con el stock al registrar una venta?','El sistema verifica la disponibilidad y descuenta automáticamente la cantidad vendida.'],
      ['¿Los pagos están relacionados con una venta?','Sí. Cada pago pertenece a una venta determinada y no puede superar el saldo pendiente.'],
      ['¿Qué es una rendición?','Es la entrega o declaración de los fondos cobrados por un vendedor. Una rendición agrupa uno o más pagos que todavía no fueron rendidos.'],
      ['¿Se puede utilizar desde un celular?','Sí. La interfaz está desarrollada con Bootstrap y se adapta a computadoras, tablets y teléfonos.']
    ]; foreach($preguntas as $i=>$item): $n=$i+1; ?>
    <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button <?=$i?'collapsed':''?>" type="button" data-bs-toggle="collapse" data-bs-target="#respuesta<?=$n?>" aria-expanded="<?=$i?'false':'true'?>"><?=$item[0]?></button></h2><div id="respuesta<?=$n?>" class="accordion-collapse collapse <?=$i?'':'show'?>" data-bs-parent="#preguntasFrecuentes"><div class="accordion-body text-secondary"><?=$item[1]?></div></div></div>
    <?php endforeach; ?>
  </div>
</main>
<?php require __DIR__.'/../footer.php'; ?>
