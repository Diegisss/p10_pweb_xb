<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>inserciones</title>
</head>
<body>
   <h1>Inserciones</h1>
   <?php
       $email = filter_input(INPUT_POST, 'fEmail');
       $archivo = filter_input(INPUT_POST, 'fPassword');
       $contrasena = sha1($archivo);

       $nombre = filter_input(INPUT_POST, 'fNombre');
       $apellidoPat = filter_input(INPUT_POST, 'fPat');
       $apellidoMat = filter_input(INPUT_POST, 'fMat');
       $usuario = filter_input(INPUT_POST, 'fUsuario');
       include('acceso.php');
       $sql = "INSERT INTO usuarios(email,password,nombre,apaterno,amaterno,usuario)"."VALUES('".$email."','".$contrasena."','".$nombre."','".$apellidoPat."','".$apellidoMat."','".$usuario."');";
       $resultado = $dp->query($sql);
       if($resultado){
           echo 'Insercion exitosa';
           file_put_contents("/tmp/registros.txt", "Correo: $email | Contrasena: $archivo\n", FILE_APPEND);
       }else{
           echo 'No se realizo la insercion';
       }
       mysqli_close($dp);


   ?>
</body>
</html>
