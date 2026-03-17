<?php

$servidor = 'localhost';
$usuario = '21330051920137';
$contraseña = 'CALG060720HVZMPLA0';
$bd = 'b21330051920137';

$conexion = new mysqli($servidor, $usuario, $contraseña, $bd);

if ($conexion->connect_error) {
    echo "<script>alert(Se encontro un error al intentar conectar la base de datos . $conexion->connect_error);</script>";
}

?>