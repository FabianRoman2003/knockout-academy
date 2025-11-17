<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Mostrar mensajes de éxito o error en sesión.
 */
function set_mensaje($tipo, $mensaje) {
    $_SESSION['mensajes'][] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

function mostrar_mensajes() {
    if (!empty($_SESSION['mensajes'])) {
        foreach ($_SESSION['mensajes'] as $msg) {
            $class = $msg['tipo'] === 'error' ? 'error-msg' : 'success-msg';
            echo "<div class='$class'>{$msg['mensaje']}</div>";
        }
        unset($_SESSION['mensajes']);
    }
}

/**
 * Validar datos de formulario con reglas simples.
 */
function validar_formulario($reglas, $datos) {
    $errores = [];
    $limpios = [];

    foreach ($reglas as $campo => $regla) {
        $valor = trim($datos[$campo] ?? '');
        $reglas_array = explode('|', $regla);

        foreach ($reglas_array as $r) {
            if ($r === 'required' && empty($valor)) {
                $errores[] = "El campo $campo es obligatorio.";
            }
            if (str_starts_with($r, 'min:')) {
                $min = (int)substr($r, 4);
                if (strlen($valor) < $min) $errores[] = "El campo $campo debe tener al menos $min caracteres.";
            }
            if (str_starts_with($r, 'max:')) {
                $max = (int)substr($r, 4);
                if (strlen($valor) > $max) $errores[] = "El campo $campo no puede superar los $max caracteres.";
            }
            if ($r === 'email' && !filter_var($valor, FILTER_VALIDATE_EMAIL)) {
                $errores[] = "El formato de correo no es válido.";
            }
            if ($r === 'numeric' && !is_numeric($valor)) {
                $errores[] = "El campo $campo debe ser numérico.";
            }
        }

        $limpios[$campo] = htmlspecialchars($valor);
    }

    return [
        'exitoso' => empty($errores),
        'datos' => $limpios,
        'errores' => $errores
    ];
}

/**
 * Registrar actividad del usuario (si lo implementas).
 */
function log_actividad($accion, $detalle = '') {
    $usuario = $_SESSION['user_name'] ?? 'Invitado';
    $fecha = date('Y-m-d H:i:s');
    $log = "[$fecha] $usuario: $accion - $detalle\n";
    file_put_contents(__DIR__ . '/../logs/actividad.log', $log, FILE_APPEND);
}
?>
