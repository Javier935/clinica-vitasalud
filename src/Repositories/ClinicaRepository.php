<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Config\Database;
use App\Models\Cita;
use App\Models\Medico;
use PDO;

/**
 * Repositorio de Operaciones Clínicas (Médicos, Especialidades, Citas e Historial Médico)
 */
class ClinicaRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // --- ESPECIALIDADES ---
    public function listarEspecialidades(): array
    {
        $stmt = $this->db->query("SELECT * FROM especialidades WHERE activa = 1 ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    public function crearEspecialidad(string $nombre, string $descripcion, float $costo): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO especialidades (nombre, descripcion, costo_consulta) VALUES (:nombre, :desc, :costo)"
        );
        return $stmt->execute([
            ':nombre' => trim($nombre),
            ':desc'   => trim($descripcion),
            ':costo'  => $costo,
        ]);
    }

    // --- MÉDICOS ---
    public function listarMedicos(?int $idEspecialidad = null): array
    {
        $sql = "SELECT m.*, e.nombre AS especialidad_nombre, e.costo_consulta
                FROM medicos m
                INNER JOIN especialidades e ON m.id_especialidad = e.id_especialidad
                WHERE m.disponible = 1";
        $params = [];
        if ($idEspecialidad !== null && $idEspecialidad > 0) {
            $sql .= " AND m.id_especialidad = :esp";
            $params[':esp'] = $idEspecialidad;
        }
        $sql .= " ORDER BY m.nombre_completo ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function crearMedico(Medico $medico): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO medicos (id_especialidad, nombre_completo, cedula_profesional, correo, telefono, consultorio, horario_atencion)
             VALUES (:esp, :nombre, :cedula, :correo, :tel, :cons, :horario)"
        );
        return $stmt->execute([
            ':esp'     => $medico->getIdEspecialidad(),
            ':nombre'  => $medico->getNombreCompleto(),
            ':cedula'  => $medico->getCedulaProfesional(),
            ':correo'  => $medico->getCorreo(),
            ':tel'     => $medico->getTelefono(),
            ':cons'    => $medico->getConsultorio(),
            ':horario' => $medico->getHorarioAtencion(),
        ]);
    }

    public function eliminarMedico(int $idMedico): bool
    {
        $stmt = $this->db->prepare("UPDATE medicos SET disponible = 0 WHERE id_medico = :id");
        return $stmt->execute([':id' => $idMedico]);
    }

    // --- CITAS ---
    public function listarTodasLasCitas(): array
    {
        $sql = "SELECT c.*, u.nombre_completo AS paciente_nombre, u.correo AS paciente_correo, u.telefono AS paciente_telefono,
                       m.nombre_completo AS medico_nombre, m.consultorio, e.nombre AS especialidad_nombre, e.costo_consulta,
                       h.id_historial
                FROM citas c
                INNER JOIN usuarios u ON c.id_paciente = u.id_usuario
                INNER JOIN medicos m ON c.id_medico = m.id_medico
                INNER JOIN especialidades e ON m.id_especialidad = e.id_especialidad
                LEFT JOIN historial_medico h ON c.id_cita = h.id_cita
                ORDER BY c.fecha_cita DESC, c.hora_cita ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function listarCitasPorPaciente(int $idPaciente): array
    {
        $sql = "SELECT c.*, m.nombre_completo AS medico_nombre, m.consultorio,
                       e.nombre AS especialidad_nombre, e.costo_consulta,
                       h.diagnostico, h.tratamiento, h.medicamento_recetado, h.notas_adicionales
                FROM citas c
                INNER JOIN medicos m ON c.id_medico = m.id_medico
                INNER JOIN especialidades e ON m.id_especialidad = e.id_especialidad
                LEFT JOIN historial_medico h ON c.id_cita = h.id_cita
                WHERE c.id_paciente = :id_pac
                ORDER BY c.fecha_cita DESC, c.hora_cita DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_pac' => $idPaciente]);
        return $stmt->fetchAll();
    }

    public function existeCruceHorario(int $idMedico, string $fecha, string $hora): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM citas
             WHERE id_medico = :med AND fecha_cita = :fecha AND hora_cita = :hora AND estado != 'Cancelada'"
        );
        $stmt->execute([
            ':med'   => $idMedico,
            ':fecha' => $fecha,
            ':hora'  => $hora,
        ]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function crearCita(Cita $cita): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO citas (id_paciente, id_medico, fecha_cita, hora_cita, motivo, estado)
             VALUES (:pac, :med, :fecha, :hora, :motivo, :estado)"
        );
        $stmt->execute([
            ':pac'    => $cita->getIdPaciente(),
            ':med'    => $cita->getIdMedico(),
            ':fecha'  => $cita->getFechaCita(),
            ':hora'   => $cita->getHoraCita(),
            ':motivo' => $cita->getMotivo(),
            ':estado' => $cita->getEstado(),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizarEstadoCita(int $idCita, string $nuevoEstado, ?int $idPacienteFiltro = null): bool
    {
        if ($idPacienteFiltro !== null) {
            $stmt = $this->db->prepare(
                "UPDATE citas SET estado = :estado WHERE id_cita = :id AND id_paciente = :pac"
            );
            return $stmt->execute([':estado' => $nuevoEstado, ':id' => $idCita, ':pac' => $idPacienteFiltro]);
        }
        $stmt = $this->db->prepare("UPDATE citas SET estado = :estado WHERE id_cita = :id");
        return $stmt->execute([':estado' => $nuevoEstado, ':id' => $idCita]);
    }

    // --- HISTORIAL MÉDICO ---
    public function guardarHistorialMedico(int $idCita, string $diagnostico, string $tratamiento, string $medicamento, string $notas): bool
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO historial_medico (id_cita, diagnostico, tratamiento, medicamento_recetado, notas_adicionales)
                 VALUES (:cita, :diag, :trat, :med, :notas)
                 ON DUPLICATE KEY UPDATE
                   diagnostico = VALUES(diagnostico),
                   tratamiento = VALUES(tratamiento),
                   medicamento_recetado = VALUES(medicamento_recetado),
                   notas_adicionales = VALUES(notas_adicionales)"
            );
            $stmt->execute([
                ':cita'  => $idCita,
                ':diag'  => trim($diagnostico),
                ':trat'  => trim($tratamiento),
                ':med'   => trim($medicamento),
                ':notas' => trim($notas),
            ]);

            $upd = $this->db->prepare("UPDATE citas SET estado = 'Completada' WHERE id_cita = :cita");
            $upd->execute([':cita' => $idCita]);

            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function obtenerEstadisticas(): array
    {
        return [
            'total_medicos'        => (int) $this->db->query("SELECT COUNT(*) FROM medicos WHERE disponible = 1")->fetchColumn(),
            'total_especialidades' => (int) $this->db->query("SELECT COUNT(*) FROM especialidades WHERE activa = 1")->fetchColumn(),
            'total_pacientes'      => (int) $this->db->query("SELECT COUNT(*) FROM usuarios WHERE id_rol = 2 AND activo = 1")->fetchColumn(),
            'citas_pendientes'     => (int) $this->db->query("SELECT COUNT(*) FROM citas WHERE estado IN ('Pendiente', 'Confirmada')")->fetchColumn(),
            'citas_completadas'    => (int) $this->db->query("SELECT COUNT(*) FROM citas WHERE estado = 'Completada'")->fetchColumn(),
        ];
    }
}
