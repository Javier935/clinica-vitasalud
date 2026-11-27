<?php
declare(strict_types=1);

namespace App\Patterns;

use App\Models\Administrador;
use App\Models\Paciente;
use App\Models\Usuario;
use InvalidArgumentException;

/**
 * Patrón de Diseño 2: FACTORY METHOD
 * Instancia dinámicamente la subclase de Usuario correspondiente (Administrador o Paciente)
 * a partir de los datos recuperados de la base de datos o de un formulario.
 */
class UsuarioFactory
{
    public static function crearDesdeRegistro(array $row): Usuario
    {
        $idRol           = (int) ($row['id_rol'] ?? 2);
        $nombreCompleto  = (string) ($row['nombre_completo'] ?? '');
        $correo          = (string) ($row['correo'] ?? '');
        $passwordHash    = (string) ($row['password_hash'] ?? '');
        $telefono        = $row['telefono'] ?? null;
        $fechaNacimiento = $row['fecha_nacimiento'] ?? null;
        $idUsuario       = isset($row['id_usuario']) ? (int) $row['id_usuario'] : null;
        $activo          = isset($row['activo']) ? (bool) $row['activo'] : true;

        return match ($idRol) {
            1 => new Administrador($nombreCompleto, $correo, $passwordHash, $telefono, $fechaNacimiento, $idUsuario, $activo),
            2 => new Paciente($nombreCompleto, $correo, $passwordHash, $telefono, $fechaNacimiento, $idUsuario, $activo),
            default => throw new InvalidArgumentException("Rol de usuario no soportado: {$idRol}")
        };
    }
}
