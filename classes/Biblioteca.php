<?php
require_once 'Database.php';
require_once 'Libro.php';
require_once 'Usuario.php';
require_once 'Prestamo.php';

class Biblioteca {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    // Gestión de Libros
    public function agregarLibro(Libro $libro) {
        $sql = "INSERT INTO libros (titulo, autor, isbn, cantidad) VALUES (:titulo, :autor, :isbn, :cantidad)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':titulo' => $libro->getTitulo(),
            ':autor' => $libro->getAutor(),
            ':isbn' => $libro->getIsbn(),
            ':cantidad' => $libro->getCantidad()
        ]);
    }

    public function editarLibro($id, $nuevosDatos) {
        $sql = "UPDATE libros SET titulo = :titulo, autor = :autor, isbn = :isbn, cantidad = :cantidad WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $nuevosDatos[':id'] = $id;
        return $stmt->execute($nuevosDatos);
    }

    public function eliminarLibro($id) {
        $sql = "DELETE FROM libros WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function obtenerLibros() {
        $sql = "SELECT * FROM libros";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarLibro($id) {
        $sql = "SELECT * FROM libros WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Gestión de Usuarios
    public function agregarUsuario(Usuario $usuario) {
        $sql = "INSERT INTO usuarios (nombre, email, telefono) VALUES (:nombre, :email, :telefono)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':nombre' => $usuario->getNombre(),
            ':email' => $usuario->getEmail(),
            ':telefono' => $usuario->getTelefono()
        ]);
    }

    public function editarUsuario($id, $nuevosDatos) {
        $sql = "UPDATE usuarios SET nombre = :nombre, email = :email, telefono = :telefono WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $nuevosDatos[':id'] = $id;
        return $stmt->execute($nuevosDatos);
    }

    public function eliminarUsuario($id) {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function obtenerUsuarios() {
        $sql = "SELECT * FROM usuarios";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Gestión de Préstamos
    public function prestarLibro($libro_id, $usuario_id) {
        try {
            $this->conn->beginTransaction();

            // 1. Insertar el registro del préstamo
            $sql = "INSERT INTO prestamos (libro_id, usuario_id, fecha_prestamo, estado) VALUES (:libro_id, :usuario_id, CURDATE(), 'Activo')";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':libro_id' => $libro_id,
                ':usuario_id' => $usuario_id
            ]);

            // 2. Descontar la cantidad de libros disponibles en el inventario
            $sqlUpdate = "UPDATE libros SET cantidad = cantidad - 1 WHERE id = :libro_id";
            $stmtUpdate = $this->conn->prepare($sqlUpdate);
            $stmtUpdate->execute([':libro_id' => $libro_id]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function devolverLibro($prestamo_id) {
        try {
            $this->conn->beginTransaction();

            // 1. Obtener el ID del libro asociado a este préstamo
            $sqlGet = "SELECT libro_id FROM prestamos WHERE id = :id";
            $stmtGet = $this->conn->prepare($sqlGet);
            $stmtGet->execute([':id' => $prestamo_id]);
            $prestamo = $stmtGet->fetch(PDO::FETCH_ASSOC);

            if ($prestamo) {
                // 2. Actualizar el estado del préstamo a 'Devuelto' y registrar la fecha
                $sql = "UPDATE prestamos SET fecha_devolucion = CURDATE(), estado = 'Devuelto' WHERE id = :id";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([':id' => $prestamo_id]);

                // 3. Devolver la unidad al stock de libros
                $sqlUpdate = "UPDATE libros SET cantidad = cantidad + 1 WHERE id = :libro_id";
                $stmtUpdate = $this->conn->prepare($sqlUpdate);
                $stmtUpdate->execute([':libro_id' => $prestamo['libro_id']]);
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function obtenerPrestamosActivos() {
        // Se utiliza un JOIN para devolver información descriptiva en vez de solo IDs
        $sql = "SELECT p.id, l.titulo AS libro, u.nombre AS usuario, p.fecha_prestamo, p.estado 
                FROM prestamos p 
                INNER JOIN libros l ON p.libro_id = l.id 
                INNER JOIN usuarios u ON p.usuario_id = u.id 
                WHERE p.estado = 'Activo'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>