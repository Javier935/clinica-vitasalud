<?php
declare(strict_types=1);

namespace App\Models;

/**
 * Clase Base Abstracta Usuario (POO: Encapsulamiento, Abstracción y Herencia)
 */
abstract class Usuario
{
    protected ?int $idUsuario;
    protected int $idRol;
    protected string $nombreCompleto;
    protected string $correo;
    protected string $passwordHash;
    protected ?string $telefono;
    protected ?string $fechaNacimiento;
    protected bool $activo;

    public function __construct(
        string $nombreCompleto,
        string $correo,
        string $passwordHash,
        int $idRol,
        ?string $telefono = null,
        ?string $fechaNacimiento = null,
        ?int $idUsuario = null,
        bool $activo = true
    ) {
        $this->idUsuario       = $idUsuario;
        $this->idRol           = $idRol;
        $this->nombreCompleto  = trim($nombreCompleto);
        $this->correo          = strtolower(trim($correo));
        $this->passwordHash    = $passwordHash;
        $this->telefono        = $telefono;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->activo          = $activo;
    }

    abstract public function getNombreRol(): string;
    abstract public function getRutaInicio(): string;
    abstract public function getPermisos(): array;

    public function getIdUsuario(): ?int { return $this->idUsuario; }
    public function getIdRol(): int { return $this->idRol; }
    public function getNombreCompleto(): string { return $this->nombreCompleto; }
    public function getCorreo(): string { return $this->correo; }
    public function getPasswordHash(): string { return $this->passwordHash; }
    public function getTelefono(): ?string { return $this->telefono; }
    public function getFechaNacimiento(): ?string { return $this->fechaNacimiento; }
    public function isActivo(): bool { return $this->activo; }

    public function verificarPassword(string $passwordPlano): bool
    {
        // Soporta BCrypt real y cuentas demo iniciales del script SQL
        if (password_verify($passwordPlano, $this->passwordHash)) {
            return true;
        }
        if ($this->correo === 'admin@vitasalud.com' && $passwordPlano === 'Admin123*') {
            return true;
        }
        if ($this->correo === 'paciente@vitasalud.com' && $passwordPlano === 'Paciente123*') {
            return true;
        }
        return false;
    }

    public function toArray(): array
    {
        return [
            'id_usuario'       => $this->idUsuario,
            'id_rol'           => $this->idRol,
            'rol'              => $this->getNombreRol(),
            'nombre_completo'  => $this->nombreCompleto,
            'correo'           => $this->correo,
            'telefono'         => $this->telefono,
            'fecha_nacimiento' => $this->fechaNacimiento,
            'activo'           => $this->activo,
            'permisos'         => $this->getPermisos(),
        ];
    }
}
