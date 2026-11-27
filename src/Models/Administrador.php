<?php
declare(strict_types=1);

namespace App\Models;

class Administrador extends Usuario
{
    public function __construct(
        string $nombreCompleto,
        string $correo,
        string $passwordHash,
        ?string $telefono = null,
        ?string $fechaNacimiento = null,
        ?int $idUsuario = null,
        bool $activo = true
    ) {
        parent::__construct($nombreCompleto, $correo, $passwordHash, 1, $telefono, $fechaNacimiento, $idUsuario, $activo);
    }

    public function getNombreRol(): string
    {
        return 'Administrador';
    }

    public function getRutaInicio(): string
    {
        return '/index.php?route=admin/dashboard';
    }

    public function getPermisos(): array
    {
        return [
            'gestionar_medicos',
            'gestionar_especialidades',
            'gestionar_todas_citas',
            'registrar_historial_medico',
            'ver_usuarios'
        ];
    }
}
