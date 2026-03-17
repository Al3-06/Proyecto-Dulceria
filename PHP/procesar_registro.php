<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servidor = 'localhost';
$usuario = '21330051920137';
$password = 'CALG060720HVZMPLA0';
$bd = 'b21330051920137';
$conecta = new mysqli($servidor, $usuario, $password, $bd);

if ($conecta->connect_error) {
    die("Error de conexión: " . $conecta->connect_error);
}

if (isset($_POST['submit'])) {
    $nombre_completo = validarEntrada($_POST['usuario']);
    $numero = validarEntrada($_POST['numero']);
    $correo_electronico = validarEntrada($_POST['correo_electronico']);
    $direccion = validarEntrada($_POST['direccion']);
    $Contraseña = validarEntrada($_POST['contraseña']);
    $confirmar_contraseña = validarEntrada($_POST['confirmar_contraseña']);

    // Verifica que el correo_electronico no sea nulo o vacío
    if (empty($correo_electronico)) {
        echo '<script>alert("El correo electrónico es obligatorio.");</script>';
    } else {
        try {
            if (empty($Contraseña) || empty($confirmar_contraseña) || trim($Contraseña) === '' || trim($confirmar_contraseña) === '') {
                throw new Exception("Todos los campos son obligatorios.");
            }            

            if ($Contraseña !== $confirmar_contraseña) {
                throw new Exception("Las contraseñas no coinciden.");
            }

            // Limitar la longitud de la contraseña antes de almacenarla
            $Contraseña = substr($Contraseña, 0, 50);

            // Implementa políticas de complejidad de contraseña si es necesario

            $hashed_password = password_hash($Contraseña, PASSWORD_DEFAULT);

            $sql = "INSERT INTO Usuario (nombre_completo, numero, correo_electronico, direccion, Contraseña) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conecta->prepare($sql);
            $stmt->bind_param("sssss", $nombre_completo, $numero, $correo_electronico, $direccion, $hashed_password);

            if ($stmt->execute()) {
                echo '<script>alert("Datos subidos a la base.");</script>';
            } else {
                throw new Exception("Error al registrar: " . $stmt->error);
            }

            $stmt->close();
        } catch (Exception $e) {
            echo '<script>alert("' . $e->getMessage() . '");</script>';
        }
    }
}

function validarEntrada($dato) {
    $dato = trim($dato);
    $dato = stripslashes($dato);
    $dato = htmlspecialchars($dato);
    return $dato;
}

$conecta->close();
?>