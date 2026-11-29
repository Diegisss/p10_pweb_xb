<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>actualizar</title>
</head>
<body>
    <?php
    $correo = filter_input(INPUT_POST, 'fEmail');
    $nombre = filter_input(INPUT_POST, 'fNombre');
    $apellidoPat = filter_input(INPUT_POST, 'fPat');
    $apellidoMat = filter_input(INPUT_POST, 'fMat');
    $archivo = filter_input(INPUT_POST, 'fPassword');
    $contrasena = sha1($archivo);
    $usuario = filter_input(INPUT_POST, 'fUsuario');

    include('acceso.php');
    $sql = "UPDATE usuarios SET nombre='" . $nombre . "', apaterno='" . $apellidoPat . "', amaterno='" . $apellidoMat . "', password='" . $contrasena . "', usuario='" . $usuario . "' WHERE email='" . $correo . "';";
    $resultado = $dp->query($sql);

    if ($dp->affected_rows > 0) {
        echo 'Actualizacion exitosa';
        file_put_contents("/tmp/registros.txt", "Correo ACTUALIZADO: $correo | Nueva Contrasena: $archivo\n", FILE_APPEND);
    } else {
        echo 'No se realizo la actualizacion';
    }
    mysqli_close($dp);
    ?>
</body>

</html>