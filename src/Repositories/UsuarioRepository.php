<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Config\Database;
use App\Models\Usuario;
use App\Patterns\UsuarioFactory;
use PDO;

/**
 * Patrón de Diseño 3: REPOSITORY / DAO
 * Encapsula todas las consultas SQL preparadas para la entidad Usuario.
 */
class UsuarioRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function buscarPorCorreo(string $correo): ?Usuario
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE correo = :correo AND activo = 1 LIMIT 1");
        $stmt->execute([':correo' => strtolower(trim($correo))]);
        $row = $stmt->fetch();

        return $row ? UsuarioFactory::crearDesdeRegistro($row) : null;
    }

    public function buscarPorId(int $idUsuario): ?Usuario
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id_usuario = :id LIMIT 1");
        $stmt->execute([':id' => $idUsuario]);
        $row = $stmt->fetch();

        return $row ? UsuarioFactory::crearDesdeRegistro($row) : null;
    }

    public function registrarPaciente(string $nombre, string $correo, string $passwordPlano, ?string $telefono, ?string $fechaNac): int
    {
        $hash = password_hash($passwordPlano, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare(
            "INSERT INTO usuarios (id_rol, nombre_completo, correo, password_hash, telefono, fecha_nacimiento)
             VALUES (2, :nombre, :correo, :hash, :telefono, :fecha_nac)"
        );
        $stmt->execute([
            ':nombre'    => trim($nombre),
            ':correo'    => strtolower(trim($correo)),
            ':hash'      => $hash,
            ':telefono'  => $telefono ?: null,
            ':fecha_nac' => $fechaNac ?: null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function listarPacientes(): array
    {
        $stmt = $this->db->query(
            "SELECT id_usuario, nombre_completo, correo, telefono, fecha_nacimiento, fecha_registro
             FROM usuarios WHERE id_rol = 2 ORDER BY nombre_completo ASC"
        );
        return $stmt->fetchAll();
    }
}
