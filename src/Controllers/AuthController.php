<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\UsuarioRepository;
use App\Services\AuthService;

class AuthController
{
    private UsuarioRepository $usuarioRepo;

    public function __construct()
    {
        $this->usuarioRepo = new UsuarioRepository();
    }

    public function mostrarLogin(): void
    {
        $user = AuthService::usuarioActual();
        if ($user !== null) {
            header('Location: ' . $user['ruta_inicio']);
            exit;
        }
        $error = $_GET['error'] ?? null;
        $success = $_GET['success'] ?? null;
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function procesarLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /index.php?route=login');
            exit;
        }

        $correo   = trim($_POST['correo'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || $password === '') {
            header('Location: /index.php?route=login&error=campos_invalidos');
            exit;
        }

        $usuario = $this->usuarioRepo->buscarPorCorreo($correo);
        if ($usuario === null || !$usuario->verificarPassword($password)) {
            header('Location: /index.php?route=login&error=credenciales_incorrectas');
            exit;
        }

        AuthService::login($usuario);
        header('Location: ' . $usuario->getRutaInicio());
        exit;
    }

    public function mostrarRegistro(): void
    {
        $error = $_GET['error'] ?? null;
        require __DIR__ . '/../Views/auth/registro.php';
    }

    public function procesarRegistro(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /index.php?route=registro');
            exit;
        }

        $nombre   = trim($_POST['nombre_completo'] ?? '');
        $correo   = trim($_POST['correo'] ?? '');
        $password = $_POST['password'] ?? '';
        $telefono = trim($_POST['telefono'] ?? '');
        $fechaNac = trim($_POST['fecha_nacimiento'] ?? '');

        if (mb_strlen($nombre) < 4 || !filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            header('Location: /index.php?route=registro&error=validacion');
            exit;
        }

        if ($this->usuarioRepo->buscarPorCorreo($correo) !== null) {
            header('Location: /index.php?route=registro&error=correo_duplicado');
            exit;
        }

        $this->usuarioRepo->registrarPaciente($nombre, $correo, $password, $telefono, $fechaNac);
        header('Location: /index.php?route=login&success=registrado');
        exit;
    }

    public function logout(): void
    {
        AuthService::logout();
        header('Location: /index.php?route=home');
        exit;
    }
}
