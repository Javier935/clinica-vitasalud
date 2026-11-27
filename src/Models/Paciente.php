<?php
declare(strict_types=1);

namespace App\Models;

class Paciente extends Usuario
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
        parent::__construct($nombreCompleto, $correo, $passwordHash, 2, $telefono, $fechaNacimiento, $idUsuario, $activo);
    }

    public function getNombreRol(): string
    {
        return 'Paciente';
    }

    public function getRutaInicio(): string
    {
        return '/index.php?route=paciente/dashboard';
    }

    public function getPermisos(): array
    {
        return [
            'agendar_cita',
            'cancelar_cita_propia',
            'ver_citas_propias',
            'ver_historial_propio'
        ];
    }
}
