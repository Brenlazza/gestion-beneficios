-- Instalación limpia. ATENCIÓN: elimina la base anterior y todos sus datos.
DROP DATABASE IF EXISTS gestion_beneficios;
CREATE DATABASE gestion_beneficios CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_beneficios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    contrasena_hash VARCHAR(255) NOT NULL,
    rol ENUM('ADMINISTRADOR','VENDEDOR') NOT NULL DEFAULT 'VENDEDOR',
    activo TINYINT(1) NOT NULL DEFAULT 1,
    telefono VARCHAR(30) NULL,
    documento VARCHAR(30) NULL,
    direccion VARCHAR(255) NULL,
    fecha_nacimiento DATE NULL,
    foto_perfil VARCHAR(255) NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- El administrador se carga únicamente desde la base de datos.
-- Usuario inicial: admin@gestion.local / Admin1234
-- Cambiar la contraseña desde Mi perfil después del primer ingreso.
INSERT INTO usuarios (nombre,email,contrasena_hash,rol)
VALUES ('Administrador inicial','admin@gestion.local','$2y$10$sVBtpERcDgrLkZYaGbnjaOpEoabLYojGR.TDkXqjLWXhEwhheMzzm','ADMINISTRADOR');

CREATE TABLE campanias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT NULL,
    imagen VARCHAR(255) NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    estado ENUM('BORRADOR','ACTIVA','CERRADA') NOT NULL DEFAULT 'BORRADOR',
    creado_por INT NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (creado_por) REFERENCES usuarios(id)
);

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campania_id INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT NULL,
    precio DECIMAL(12,2) NOT NULL,
    stock_inicial INT NOT NULL DEFAULT 0,
    stock_actual INT NOT NULL DEFAULT 0,
    stock_minimo INT NOT NULL DEFAULT 5,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (campania_id) REFERENCES campanias(id)
);

CREATE TABLE vendedores_campanias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vendedor_id INT NOT NULL,
    campania_id INT NOT NULL,
    estado ENUM('PENDIENTE','ACTIVO','INACTIVO') NOT NULL DEFAULT 'ACTIVO',
    observacion VARCHAR(255) NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY vendedor_campania_unico (vendedor_id,campania_id),
    FOREIGN KEY (vendedor_id) REFERENCES usuarios(id),
    FOREIGN KEY (campania_id) REFERENCES campanias(id)
);

CREATE TABLE ventas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vendedor_campania_id INT NOT NULL,
    fecha_venta DATE NOT NULL,
    cliente VARCHAR(150) NOT NULL,
    telefono_cliente VARCHAR(30) NULL,
    total DECIMAL(12,2) NOT NULL DEFAULT 0,
    estado_entrega ENUM('PENDIENTE','ENTREGADA') NOT NULL DEFAULT 'PENDIENTE',
    fecha_entrega DATE NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendedor_campania_id) REFERENCES vendedores_campanias(id)
);

CREATE TABLE detalle_ventas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    venta_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (venta_id) REFERENCES ventas(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

CREATE TABLE pagos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    venta_id INT NOT NULL,
    fecha_pago DATE NOT NULL,
    monto DECIMAL(12,2) NOT NULL,
    medio_pago ENUM('EFECTIVO','TRANSFERENCIA','OTRO') NOT NULL,
    observacion VARCHAR(255) NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (venta_id) REFERENCES ventas(id)
);

CREATE TABLE rendiciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vendedor_campania_id INT NOT NULL,
    fecha_rendicion DATE NOT NULL,
    monto_declarado DECIMAL(12,2) NOT NULL,
    observacion VARCHAR(255) NULL,
    estado ENUM('PENDIENTE','APROBADA','OBSERVADA') NOT NULL DEFAULT 'PENDIENTE',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendedor_campania_id) REFERENCES vendedores_campanias(id)
);

-- Una rendición agrupa uno o varios pagos. Cada pago se rinde una sola vez.
CREATE TABLE rendicion_pagos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rendicion_id INT NOT NULL,
    pago_id INT NOT NULL UNIQUE,
    FOREIGN KEY (rendicion_id) REFERENCES rendiciones(id),
    FOREIGN KEY (pago_id) REFERENCES pagos(id)
);

-- =========================================================
-- DATOS DE PRUEBA PARA LA PRESENTACION
-- Contraseñas:
--   Administradores: Admin1234
--   Vendedores:      Vendedor1234
-- =========================================================

-- Dos administradores adicionales. Cada uno posee campañas y datos propios.
INSERT INTO usuarios (id,nombre,email,contrasena_hash,rol,telefono,documento,direccion,fecha_nacimiento) VALUES
(2,'María González','maria.admin@gestion.local','$2y$10$sVBtpERcDgrLkZYaGbnjaOpEoabLYojGR.TDkXqjLWXhEwhheMzzm','ADMINISTRADOR','3764-555101','28111222','Av. San Martín 850','1982-04-15'),
(3,'Carlos Benítez','carlos.admin@gestion.local','$2y$10$sVBtpERcDgrLkZYaGbnjaOpEoabLYojGR.TDkXqjLWXhEwhheMzzm','ADMINISTRADOR','3764-555102','25999888','Belgrano 1240','1978-09-21');

-- Vendedores de prueba. El último queda sin campaña para probar la asignación.
INSERT INTO usuarios (id,nombre,email,contrasena_hash,rol,telefono,documento,direccion,fecha_nacimiento) VALUES
(4,'Ana López','ana.vendedor@gestion.local','$2y$10$oo87tDz7DR1/wyh0Ar2.3Ojks6BlLQfqrS8mdLEmO0CxlHcYddVUC','VENDEDOR','3764-600101','40111222','Calle Córdoba 120','1995-02-10'),
(5,'Luis Fernández','luis.vendedor@gestion.local','$2y$10$oo87tDz7DR1/wyh0Ar2.3Ojks6BlLQfqrS8mdLEmO0CxlHcYddVUC','VENDEDOR','3764-600102','38222333','Calle Salta 245','1991-07-18'),
(6,'Sofía Romero','sofia.vendedor@gestion.local','$2y$10$oo87tDz7DR1/wyh0Ar2.3Ojks6BlLQfqrS8mdLEmO0CxlHcYddVUC','VENDEDOR','3764-600103','42333444','Calle Tucumán 330','1998-11-03'),
(7,'Diego Martínez','diego.vendedor@gestion.local','$2y$10$oo87tDz7DR1/wyh0Ar2.3Ojks6BlLQfqrS8mdLEmO0CxlHcYddVUC','VENDEDOR','3764-600104','37444555','Calle Rioja 415','1989-06-25'),
(8,'Laura Acosta','laura.vendedor@gestion.local','$2y$10$oo87tDz7DR1/wyh0Ar2.3Ojks6BlLQfqrS8mdLEmO0CxlHcYddVUC','VENDEDOR','3764-600105','41555666','Calle Entre Ríos 502','1996-01-30'),
(9,'Martín Gómez','martin.vendedor@gestion.local','$2y$10$oo87tDz7DR1/wyh0Ar2.3Ojks6BlLQfqrS8mdLEmO0CxlHcYddVUC','VENDEDOR','3764-600106','39666777','Calle Junín 620','1993-08-14'),
(10,'Valentina Silva','valentina.vendedor@gestion.local','$2y$10$oo87tDz7DR1/wyh0Ar2.3Ojks6BlLQfqrS8mdLEmO0CxlHcYddVUC','VENDEDOR','3764-600107','43777888','Calle Bolívar 715','2000-05-09'),
(11,'Nicolás Ríos','nicolas.vendedor@gestion.local','$2y$10$oo87tDz7DR1/wyh0Ar2.3Ojks6BlLQfqrS8mdLEmO0CxlHcYddVUC','VENDEDOR','3764-600108','40888999','Calle Colón 804','1994-12-12'),
(12,'Camila Torres','camila.vendedor@gestion.local','$2y$10$oo87tDz7DR1/wyh0Ar2.3Ojks6BlLQfqrS8mdLEmO0CxlHcYddVUC','VENDEDOR','3764-600109','44999000','Calle Ayacucho 910','2001-03-27');

INSERT INTO campanias (id,nombre,descripcion,imagen,fecha_inicio,fecha_fin,estado,creado_por) VALUES
(1,'Venta de Pollos Solidarios','Recaudación para mejorar el comedor de la institución.','img/portada-beneficios.png',DATE_SUB(CURDATE(),INTERVAL 30 DAY),DATE_ADD(CURDATE(),INTERVAL 30 DAY),'ACTIVA',1),
(2,'Bono Colaboración Escolar','Sorteo solidario para comprar materiales y equipamiento.','img/portada-beneficios.png',DATE_SUB(CURDATE(),INTERVAL 15 DAY),DATE_ADD(CURDATE(),INTERVAL 45 DAY),'ACTIVA',1),
(3,'Feria de Pastelitos','Campaña anterior utilizada para consultar el historial.','img/portada-beneficios.png',DATE_SUB(CURDATE(),INTERVAL 120 DAY),DATE_SUB(CURDATE(),INTERVAL 70 DAY),'CERRADA',1),
(4,'Locro Comunitario','Beneficio organizado por la asociación vecinal.','img/portada-beneficios.png',DATE_SUB(CURDATE(),INTERVAL 20 DAY),DATE_ADD(CURDATE(),INTERVAL 20 DAY),'ACTIVA',2),
(5,'Rifa Club Juvenil','Rifa para adquirir elementos deportivos.','img/portada-beneficios.png',DATE_SUB(CURDATE(),INTERVAL 10 DAY),DATE_ADD(CURDATE(),INTERVAL 50 DAY),'ACTIVA',3);

INSERT INTO productos (id,campania_id,nombre,descripcion,precio,stock_inicial,stock_actual,stock_minimo,activo) VALUES
(1,1,'Pollo asado','Pollo asado con guarnición.',12000.00,40,37,10,1),
(2,1,'Docena de empanadas','Empanadas de carne.',8000.00,25,24,8,1),
(3,1,'Gaseosa 2 litros','Bebida para acompañar el pedido.',2500.00,50,46,10,1),
(4,1,'Caja de alfajores','Caja de seis alfajores artesanales.',4500.00,4,4,5,1),
(5,2,'Número de bono','Número para el sorteo colaboración.',3000.00,194,189,20,1),
(6,2,'Bono familiar x 3','Promoción de tres números.',8000.00,60,60,10,1),
(7,3,'Docena de pastelitos','Producto de una campaña cerrada.',5000.00,17,15,5,0),
(8,4,'Porción de locro','Porción individual de locro.',7500.00,20,17,8,1),
(9,4,'Media docena de empanadas','Empanadas de carne cortada a cuchillo.',6000.00,30,28,8,1),
(10,4,'Pan casero','Pan casero grande.',2200.00,4,4,5,1),
(11,5,'Número de rifa','Número individual para la rifa.',2500.00,100,94,15,1),
(12,5,'Talón de cinco números','Talón promocional.',11000.00,20,20,5,1);

INSERT INTO vendedores_campanias (id,vendedor_id,campania_id,estado,observacion) VALUES
(1,4,1,'ACTIVO',NULL),
(2,5,1,'ACTIVO',NULL),
(3,6,2,'ACTIVO',NULL),
(4,7,2,'INACTIVO','Se retiró temporalmente por motivos laborales.'),
(5,8,3,'INACTIVO','La campaña finalizó correctamente.'),
(6,9,4,'ACTIVO',NULL),
(7,10,4,'ACTIVO',NULL),
(8,11,5,'ACTIVO',NULL);

-- Ventas distribuidas durante los últimos siete días para alimentar los gráficos.
INSERT INTO ventas (id,vendedor_campania_id,fecha_venta,cliente,telefono_cliente,total,estado_entrega,fecha_entrega) VALUES
(1,1,DATE_SUB(CURDATE(),INTERVAL 6 DAY),'Familia Sosa','3764-700101',24000.00,'ENTREGADA',DATE_SUB(CURDATE(),INTERVAL 4 DAY)),
(2,1,DATE_SUB(CURDATE(),INTERVAL 3 DAY),'Elena Duarte','3764-700102',8000.00,'PENDIENTE',NULL),
(3,2,DATE_SUB(CURDATE(),INTERVAL 5 DAY),'Pedro Núñez','3764-700103',10000.00,'ENTREGADA',DATE_SUB(CURDATE(),INTERVAL 2 DAY)),
(4,2,CURDATE(),'Marcos Vera','3764-700104',12000.00,'PENDIENTE',NULL),
(5,3,DATE_SUB(CURDATE(),INTERVAL 4 DAY),'Julia Méndez','3764-700105',9000.00,'ENTREGADA',DATE_SUB(CURDATE(),INTERVAL 1 DAY)),
(6,3,DATE_SUB(CURDATE(),INTERVAL 1 DAY),'Raúl Cáceres','3764-700106',6000.00,'PENDIENTE',NULL),
(7,5,DATE_SUB(CURDATE(),INTERVAL 80 DAY),'Claudia Ortiz','3764-700107',10000.00,'ENTREGADA',DATE_SUB(CURDATE(),INTERVAL 75 DAY)),
(8,6,DATE_SUB(CURDATE(),INTERVAL 6 DAY),'Hugo Giménez','3764-700108',15000.00,'ENTREGADA',DATE_SUB(CURDATE(),INTERVAL 3 DAY)),
(9,6,DATE_SUB(CURDATE(),INTERVAL 2 DAY),'Marta Leiva','3764-700109',12000.00,'PENDIENTE',NULL),
(10,7,DATE_SUB(CURDATE(),INTERVAL 1 DAY),'Pablo Ferreyra','3764-700110',7500.00,'PENDIENTE',NULL),
(11,8,DATE_SUB(CURDATE(),INTERVAL 3 DAY),'Rocío Cardozo','3764-700111',10000.00,'ENTREGADA',DATE_SUB(CURDATE(),INTERVAL 1 DAY)),
(12,8,CURDATE(),'Juan Ramírez','3764-700112',5000.00,'PENDIENTE',NULL);

INSERT INTO detalle_ventas (id,venta_id,producto_id,cantidad,precio_unitario,subtotal) VALUES
(1,1,1,2,12000.00,24000.00),(2,2,2,1,8000.00,8000.00),
(3,3,3,4,2500.00,10000.00),(4,4,1,1,12000.00,12000.00),
(5,5,5,3,3000.00,9000.00),(6,6,5,2,3000.00,6000.00),
(7,7,7,2,5000.00,10000.00),(8,8,8,2,7500.00,15000.00),
(9,9,9,2,6000.00,12000.00),(10,10,8,1,7500.00,7500.00),
(11,11,11,4,2500.00,10000.00),(12,12,11,2,2500.00,5000.00);

INSERT INTO pagos (id,venta_id,fecha_pago,monto,medio_pago,observacion) VALUES
(1,1,DATE_SUB(CURDATE(),INTERVAL 5 DAY),24000.00,'TRANSFERENCIA','Venta abonada en su totalidad.'),
(2,2,DATE_SUB(CURDATE(),INTERVAL 2 DAY),5000.00,'EFECTIVO','Pago parcial.'),
(3,3,DATE_SUB(CURDATE(),INTERVAL 4 DAY),10000.00,'EFECTIVO','Pago completo.'),
(4,4,CURDATE(),6000.00,'TRANSFERENCIA','Seña del cincuenta por ciento.'),
(5,5,DATE_SUB(CURDATE(),INTERVAL 3 DAY),9000.00,'TRANSFERENCIA','Pago completo.'),
(6,7,DATE_SUB(CURDATE(),INTERVAL 78 DAY),10000.00,'EFECTIVO','Campaña anterior.'),
(7,8,DATE_SUB(CURDATE(),INTERVAL 5 DAY),15000.00,'TRANSFERENCIA','Pago completo.'),
(8,9,DATE_SUB(CURDATE(),INTERVAL 1 DAY),6000.00,'EFECTIVO','Pago parcial.'),
(9,10,CURDATE(),7500.00,'EFECTIVO','Pago completo.'),
(10,11,DATE_SUB(CURDATE(),INTERVAL 2 DAY),10000.00,'TRANSFERENCIA','Pago completo.'),
(11,12,CURDATE(),2500.00,'OTRO','Pago parcial por billetera virtual.');

INSERT INTO rendiciones (id,vendedor_campania_id,fecha_rendicion,monto_declarado,observacion,estado) VALUES
(1,1,DATE_SUB(CURDATE(),INTERVAL 4 DAY),24000.00,'Primera rendición de Ana.','APROBADA'),
(2,2,CURDATE(),16000.00,'Rendición enviada para revisión.','PENDIENTE'),
(3,3,DATE_SUB(CURDATE(),INTERVAL 2 DAY),9000.00,'Falta adjuntar comprobante.','OBSERVADA'),
(4,6,CURDATE(),21000.00,'Rendición del beneficio de locro.','APROBADA'),
(5,8,DATE_SUB(CURDATE(),INTERVAL 1 DAY),10000.00,'Rendición de números vendidos.','APROBADA');

INSERT INTO rendicion_pagos (rendicion_id,pago_id) VALUES
(1,1),(2,3),(2,4),(3,5),(4,7),(4,8),(5,10);
