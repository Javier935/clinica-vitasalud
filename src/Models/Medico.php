<?php
declare(strict_types=1);

namespace App\Models;

class Medico
{
    private ?int $idMedico;
    private int $idEspecialidad;
    private string $nombreCompleto;
    private string $cedulaProfesional;
    private string $correo;
    private ?string $telefono;
    private string $consultorio;
    private string $horarioAtencion;
    private bool $disponible;

    public function __construct(
        int $idEspecialidad,
        string $nombreCompleto,
        string $cedulaProfesional,
        string $correo,
        string $consultorio,
        string $horarioAtencion = '09:00 - 17:00',
        ?string $telefono = null,
        bool $disponible = true,
        ?int $idMedico = null
    ) {
        $this->idMedico          = $idMedico;
        $this->idEspecialidad    = $idEspecialidad;
        $this->nombreCompleto    = trim($nombreCompleto);
        $this->cedulaProfesional = trim($cedulaProfesional);
        $this->correo            = trim($correo);
        $this->consultorio       = trim($consultorio);
        $this->horarioAtencion   = trim($horarioAtencion);
        $this->telefono          = $telefono;
        $this->disponible        = $disponible;
    }

    public function getIdMedico(): ?int { return $this->idMedico; }
    public function getIdEspecialidad(): int { return $this->idEspecialidad; }
    public function getNombreCompleto(): string { return $this->nombreCompleto; }
    public function getCedulaProfesional(): string { return $this->cedulaProfesional; }
    public function getCorreo(): string { return $this->correo; }
    public function getTelefono(): ?string { return $this->telefono; }
    public function getConsultorio(): string { return $this->consultorio; }
    public function getHorarioAtencion(): string { return $this->horarioAtencion; }
    public function isDisponible(): bool { return $this->disponible; }
}
