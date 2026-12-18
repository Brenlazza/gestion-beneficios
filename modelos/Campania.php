<?php
class Campania {
    private $conexion;
    public function __construct($conexion) { $this->conexion = $conexion; }

    public function listarTodos($administradorId) {
        $stmt = $this->conexion->prepare('SELECT * FROM campanias WHERE creado_por=? ORDER BY id DESC');
        $stmt->bind_param('i', $administradorId); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function listarActivas($administradorId) {
        $stmt = $this->conexion->prepare("SELECT * FROM campanias WHERE creado_por=? AND estado='ACTIVA' ORDER BY creado_en DESC,id DESC");
        $stmt->bind_param('i', $administradorId); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function buscar($id, $administradorId) {
        $stmt = $this->conexion->prepare('SELECT * FROM campanias WHERE id=? AND creado_por=?');
        $stmt->bind_param('ii', $id, $administradorId); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function activaMasReciente() {
        $resultado = $this->conexion->query("SELECT * FROM campanias WHERE estado='ACTIVA' ORDER BY creado_en DESC,id DESC LIMIT 1");
        return $resultado->fetch_assoc();
    }

    public function crear($nombre, $descripcion, $imagen, $inicio, $fin, $administradorId) {
        $stmt = $this->conexion->prepare('INSERT INTO campanias(nombre,descripcion,imagen,fecha_inicio,fecha_fin,creado_por) VALUES(?,?,?,?,?,?)');
        $stmt->bind_param('sssssi', $nombre, $descripcion, $imagen, $inicio, $fin, $administradorId);
        return $stmt->execute();
    }

    public function editar($id, $nombre, $descripcion, $imagen, $inicio, $fin, $administradorId) {
        $stmt = $this->conexion->prepare('UPDATE campanias SET nombre=?,descripcion=?,imagen=?,fecha_inicio=?,fecha_fin=? WHERE id=? AND creado_por=?');
        $stmt->bind_param('sssssii', $nombre, $descripcion, $imagen, $inicio, $fin, $id, $administradorId);
        return $stmt->execute() && $stmt->affected_rows >= 0;
    }

    public function cambiarEstado($id, $estado, $administradorId) {
        $stmt = $this->conexion->prepare('UPDATE campanias SET estado=? WHERE id=? AND creado_por=?');
        $stmt->bind_param('sii', $estado, $id, $administradorId);
        return $stmt->execute() && $stmt->affected_rows > 0;
    }
}
