<?php
declare(strict_types=1);

namespace App\Models;

class Cita
{
    private ?int $idCita;
    private int $idPaciente;
    private int $idMedico;
    private string $fechaCita;
    private string $horaCita;
    private string $motivo;
    private string $estado;

    public function __construct(
        int $idPaciente,
        int $idMedico,
        string $fechaCita,
        string $horaCita,
        string $motivo,
        string $estado = 'Pendiente',
        ?int $idCita = null
    ) {
        $this->idCita     = $idCita;
        $this->idPaciente = $idPaciente;
        $this->idMedico   = $idMedico;
        $this->fechaCita  = $fechaCita;
        $this->horaCita   = $horaCita;
        $this->motivo     = trim($motivo);
        $this->estado     = $estado;
    }

    public function getIdCita(): ?int { return $this->idCita; }
    public function getIdPaciente(): int { return $this->idPaciente; }
    public function getIdMedico(): int { return $this->idMedico; }
    public function getFechaCita(): string { return $this->fechaCita; }
    public function getHoraCita(): string { return $this->horaCita; }
    public function getMotivo(): string { return $this->motivo; }
    public function getEstado(): string { return $this->estado; }
}
