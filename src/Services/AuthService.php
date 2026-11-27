<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Usuario;

/**
 * Capa de Servicio: Manejo seguro de sesiones PHP y control de acceso basado en roles.
 */
class AuthService
{
    public static function iniciarSesionSegura(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    public static function login(Usuario $usuario): void
    {
        self::iniciarSesionSegura();
        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'id_usuario'      => $usuario->getIdUsuario(),
            'id_rol'          => $usuario->getIdRol(),
            'rol'             => $usuario->getNombreRol(),
            'nombre_completo' => $usuario->getNombreCompleto(),
            'correo'          => $usuario->getCorreo(),
            'ruta_inicio'     => $usuario->getRutaInicio(),
        ];
    }

    public static function logout(): void
    {
        self::iniciarSesionSegura();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function usuarioActual(): ?array
    {
        self::iniciarSesionSegura();
        return $_SESSION['usuario'] ?? null;
    }

    public static function requerirRol(int $idRolRequerido): array
    {
        $user = self::usuarioActual();
        if ($user === null) {
            header('Location: /index.php?route=login&error=sesion_requerida');
            exit;
        }
        if ((int) $user['id_rol'] !== $idRolRequerido) {
            header('Location: ' . $user['ruta_inicio']);
            exit;
        }
        return $user;
    }
}
