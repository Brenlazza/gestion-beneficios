<?php
class Producto {
    private $conexion;
    public function __construct($conexion) { $this->conexion = $conexion; }

    public function listarTodos($administradorId) {
        $sql = 'SELECT p.*,c.nombre campania FROM productos p INNER JOIN campanias c ON c.id=p.campania_id WHERE c.creado_por=? ORDER BY p.id DESC';
        $stmt = $this->conexion->prepare($sql); $stmt->bind_param('i',$administradorId); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function listarPorCampania($campaniaId) {
        $stmt = $this->conexion->prepare('SELECT * FROM productos WHERE campania_id=? AND activo=1 AND stock_actual>0 ORDER BY nombre');
        $stmt->bind_param('i', $campaniaId); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function buscar($id, $administradorId) {
        $stmt = $this->conexion->prepare('SELECT p.* FROM productos p INNER JOIN campanias c ON c.id=p.campania_id WHERE p.id=? AND c.creado_por=?');
        $stmt->bind_param('ii', $id, $administradorId); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function crear($campania, $nombre, $descripcion, $precio, $stock, $minimo, $administradorId) {
        $stmt = $this->conexion->prepare('INSERT INTO productos(campania_id,nombre,descripcion,precio,stock_inicial,stock_actual,stock_minimo) SELECT id,?,?,?,?,?,? FROM campanias WHERE id=? AND creado_por=?');
        $stmt->bind_param('ssdiiiii', $nombre, $descripcion, $precio, $stock, $stock, $minimo, $campania, $administradorId);
        return $stmt->execute() && $stmt->affected_rows > 0;
    }

    public function editar($id, $campania, $nombre, $descripcion, $precio, $minimo, $activo, $administradorId) {
        $sql = 'UPDATE productos p INNER JOIN campanias actual ON actual.id=p.campania_id INNER JOIN campanias nueva ON nueva.id=? SET p.campania_id=?,p.nombre=?,p.descripcion=?,p.precio=?,p.stock_minimo=?,p.activo=? WHERE p.id=? AND actual.creado_por=? AND nueva.creado_por=?';
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param('iissdiiiii', $campania, $campania, $nombre, $descripcion, $precio, $minimo, $activo, $id, $administradorId, $administradorId);
        return $stmt->execute();
    }

    public function ajustarStock($id, $cantidad, $administradorId) {
        $sql = 'UPDATE productos p INNER JOIN campanias c ON c.id=p.campania_id SET p.stock_actual=GREATEST(0,p.stock_actual+?) WHERE p.id=? AND c.creado_por=?';
        $stmt = $this->conexion->prepare($sql); $stmt->bind_param('iii',$cantidad,$id,$administradorId);
        return $stmt->execute() && $stmt->affected_rows > 0;
    }
}
