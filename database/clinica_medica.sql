-- ============================================================================
-- BASE DE DATOS: clinica_medica (Clínica Médica VitaSalud)
-- Proyecto Final - Programación Web (Instituto Tecnológico de León)
-- Gestor: MySQL 8.0 / MariaDB 10.4+ (Motor InnoDB, Cotejamiento utf8mb4_unicode_ci)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS clinica_medica
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE clinica_medica;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS historial_medico;
DROP TABLE IF EXISTS citas;
DROP TABLE IF EXISTS medicos;
DROP TABLE IF EXISTS especialidades;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS roles;
SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- 1. TABLA: roles (Catálogo de perfiles de acceso al sistema)
-- ----------------------------------------------------------------------------
CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(30) NOT NULL UNIQUE,
    descripcion VARCHAR(150) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 2. TABLA: usuarios (Administradores y Pacientes / Usuarios normales)
-- ----------------------------------------------------------------------------
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    nombre_completo VARCHAR(120) NOT NULL,
    correo VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    telefono VARCHAR(20) NULL,
    fecha_nacimiento DATE NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_usuarios_rol FOREIGN KEY (id_rol)
        REFERENCES roles(id_rol)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 3. TABLA: especialidades (Áreas médicas disponibles en la clínica)
-- ----------------------------------------------------------------------------
CREATE TABLE especialidades (
    id_especialidad INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL UNIQUE,
    descripcion TEXT NULL,
    costo_consulta DECIMAL(10,2) NOT NULL DEFAULT 500.00,
    activa TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 4. TABLA: medicos (Directorio de doctores adscritos a una especialidad)
-- ----------------------------------------------------------------------------
CREATE TABLE medicos (
    id_medico INT AUTO_INCREMENT PRIMARY KEY,
    id_especialidad INT NOT NULL,
    nombre_completo VARCHAR(120) NOT NULL,
    cedula_profesional VARCHAR(30) NOT NULL UNIQUE,
    correo VARCHAR(120) NOT NULL,
    telefono VARCHAR(20) NULL,
    consultorio VARCHAR(30) NOT NULL,
    horario_atencion VARCHAR(100) NOT NULL DEFAULT '09:00 - 17:00',
    disponible TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT fk_medicos_especialidad FOREIGN KEY (id_especialidad)
        REFERENCES especialidades(id_especialidad)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 5. TABLA: citas (Agendamiento y control de consultas médicas)
-- ----------------------------------------------------------------------------
CREATE TABLE citas (
    id_cita INT AUTO_INCREMENT PRIMARY KEY,
    id_paciente INT NOT NULL,
    id_medico INT NOT NULL,
    fecha_cita DATE NOT NULL,
    hora_cita TIME NOT NULL,
    motivo VARCHAR(255) NOT NULL,
    estado ENUM('Pendiente', 'Confirmada', 'Completada', 'Cancelada') NOT NULL DEFAULT 'Pendiente',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_citas_paciente FOREIGN KEY (id_paciente)
        REFERENCES usuarios(id_usuario)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_citas_medico FOREIGN KEY (id_medico)
        REFERENCES medicos(id_medico)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 6. TABLA: historial_medico (Expediente clínico y recetas generadas por cita)
-- ----------------------------------------------------------------------------
CREATE TABLE historial_medico (
    id_historial INT AUTO_INCREMENT PRIMARY KEY,
    id_cita INT NOT NULL UNIQUE,
    diagnostico TEXT NOT NULL,
    tratamiento TEXT NOT NULL,
    medicamento_recetado VARCHAR(150) NULL,
    notas_adicionales TEXT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_historial_cita FOREIGN KEY (id_cita)
        REFERENCES citas(id_cita)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================================
-- DATOS INICIALES DE PRUEBA (SEED DATA)
-- Contraseña plana de ambos usuarios de prueba: Admin123* y Paciente123*
-- (También soportamos verificación compatible en el controlador de login)
-- ============================================================================

INSERT INTO roles (id_rol, nombre_rol, descripcion) VALUES
(1, 'Administrador', 'Acceso total al panel administrativo, médicos, especialidades y citas'),
(2, 'Paciente', 'Usuario normal: puede agendar citas, cancelar y consultar su historial médico');

-- Hashes generados con PHP password_hash(..., PASSWORD_BCRYPT)
-- admin@vitasalud.com -> Admin123*
-- paciente@vitasalud.com -> Paciente123*
INSERT INTO usuarios (id_usuario, id_rol, nombre_completo, correo, password_hash, telefono, fecha_nacimiento) VALUES
(1, 1, 'Administrador General VitaSalud', 'admin@vitasalud.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '477-100-2030', '1990-05-15'),
(2, 2, 'Javier Troncoso Maldonado', 'paciente@vitasalud.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '477-555-8899', '2002-08-20'),
(3, 2, 'María Fernanda López Ruiz', 'maria.lopez@correo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '477-321-6540', '1998-11-03');

INSERT INTO especialidades (id_especialidad, nombre, descripcion, costo_consulta) VALUES
(1, 'Medicina General', 'Atención primaria, diagnóstico preventivo y control de padecimientos comunes.', 450.00),
(2, 'Cardiología', 'Evaluación y tratamiento integral de enfermedades del corazón y sistema circulatorio.', 850.00),
(3, 'Pediatría', 'Cuidado médico especializado para bebés, niños y adolescentes.', 650.00),
(4, 'Dermatología', 'Diagnóstico y cuidado clínico de la piel, cabello y uñas.', 750.00),
(5, 'Nutrición Clínica', 'Planes alimenticios personalizados para control metabólico y salud integral.', 500.00);

INSERT INTO medicos (id_medico, id_especialidad, nombre_completo, cedula_profesional, correo, telefono, consultorio, horario_atencion) VALUES
(1, 1, 'Dr. Carlos Alberto Méndez', 'CED-4589120', 'cmendez@vitasalud.com', '477-201-1101', 'Consultorio 101', '08:00 - 16:00'),
(2, 2, 'Dra. Sofía Elena Navarro', 'CED-7812345', 'snavarro@vitasalud.com', '477-201-1102', 'Consultorio 204', '10:00 - 18:00'),
(3, 3, 'Dr. Héctor Manuel Ríos', 'CED-6390148', 'hrios@vitasalud.com', '477-201-1103', 'Consultorio 105', '09:00 - 15:00'),
(4, 4, 'Dra. Valeria Gómez Torres', 'CED-8923410', 'vgomez@vitasalud.com', '477-201-1104', 'Consultorio 302', '11:00 - 19:00'),
(5, 5, 'Lic. Andrea Castillo Pérez', 'CED-5120987', 'acastillo@vitasalud.com', '477-201-1105', 'Consultorio 108', '09:00 - 17:00');

INSERT INTO citas (id_cita, id_paciente, id_medico, fecha_cita, hora_cita, motivo, estado) VALUES
(1, 2, 1, '2026-11-28', '10:00:00', 'Chequeo médico general y revisión de presión arterial', 'Confirmada'),
(2, 2, 2, '2026-11-20', '12:30:00', 'Electrocardiograma de control preventivo', 'Completada'),
(3, 3, 4, '2026-11-29', '16:00:00', 'Valoración dermatológica por alergia cutánea', 'Pendiente');

INSERT INTO historial_medico (id_historial, id_cita, diagnostico, tratamiento, medicamento_recetado, notas_adicionales) VALUES
(1, 2, 'Ritmo sinusal normal. Signos vitales estables sin alteraciones cardiovasculares.', 'Mantener actividad física moderada 30 minutos diarios e hidratación adecuada.', 'Aspirin 100mg (solo en caso de indicación)', 'Próxima revisión preventiva en 6 meses.');
