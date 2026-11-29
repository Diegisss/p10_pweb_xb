<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
</head>
<body>
   <?php
    
       $correo=filter_input(INPUT_POST, 'fEmail');
       include('acceso.php');
       $sql="DELETE FROM usuarios WHERE email='".$correo."';";
       $resultado=$dp->query($sql);
       if($resultado && $dp->affected_rows > 0){
           echo 'Eliminacion exitosa';
           file_put_contents("/tmp/registros.txt", "Correo ELIMINADO: $correo\n", FILE_APPEND);
       }else{
           echo 'No se realizo la eliminacion';
       }
       mysqli_close($dp);
   ?>
  
</body>
</html>
