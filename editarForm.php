<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>editar</title>
</head>
<body>
   <?php
   $correo = filter_input(INPUT_POST, 'fEmail');
   include('acceso.php');
   $sql = "SELECT * FROM usuarios WHERE email='" . $correo . "';";
   $resultado = $dp->query($sql);

   if($row = $resultado->fetch_assoc()){
       echo '<form action="actualizar.php" method="post">';
       echo 'Correo: <input type="email" name="fEmail" value="'.$row['email'].'"><br>';
       echo 'Nombre: <input type="text" name="fNombre" value="'.$row['nombre'].'"><br>';
       echo 'Paterno: <input type="text" name="fPat" value="'.$row['apaterno'].'"><br>';
       echo 'Materno: <input type="text" name="fMat" value="'.$row['amaterno'].'"><br>';
       echo 'Usuario: <input type="text" name="fUsuario" value="'.$row['usuario'].'"><br>';
       echo 'Nueva contra: <input type="password" name="fPassword" required><br>';
       echo '<button type="submit">Actualizar</button>';
       echo '</form>';
   } else {
       echo 'No existe ese correo';
   }
   mysqli_close($dp);
?>
</body>
</html>
