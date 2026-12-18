-- Actualiza una base existente sin borrar registros.
USE gestion_beneficios;

SET @existe_imagen = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='campanias' AND COLUMN_NAME='imagen'
);
SET @sql = IF(@existe_imagen=0,
    'ALTER TABLE campanias ADD COLUMN imagen VARCHAR(255) NULL AFTER descripcion',
    'SELECT "La columna campanias.imagen ya existe"');
PREPARE consulta FROM @sql; EXECUTE consulta; DEALLOCATE PREPARE consulta;

SET @existe_stock = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='productos' AND COLUMN_NAME='stock_inicial'
);
SET @sql = IF(@existe_stock=0,
    'ALTER TABLE productos ADD COLUMN stock_inicial INT NOT NULL DEFAULT 0 AFTER precio',
    'SELECT "La columna productos.stock_inicial ya existe"');
PREPARE consulta FROM @sql; EXECUTE consulta; DEALLOCATE PREPARE consulta;

-- Reconstruye el stock inicial a partir del stock actual y las unidades vendidas.
UPDATE productos p
LEFT JOIN (
    SELECT producto_id, SUM(cantidad) vendidos
    FROM detalle_ventas
    GROUP BY producto_id
) d ON d.producto_id=p.id
SET p.stock_inicial=p.stock_actual+COALESCE(d.vendidos,0)
WHERE p.stock_inicial=0;

-- Imagen predeterminada para las campañas ya existentes.
UPDATE campanias
SET imagen='img/portada-beneficios.png'
WHERE imagen IS NULL OR imagen='';
