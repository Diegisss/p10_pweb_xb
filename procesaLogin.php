<!doctype html>
<html lang="en">
 <head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>práctica 9</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
 </head>
 <body>
   <h1>Autentificacion de usuario</h1>


   <?php
       include('acceso.php');
       $correo = filter_input(INPUT_POST, 'fEmail');
       $contrasena = sha1(filter_input(INPUT_POST, 'fPassword'));
       $sql = "Select password from usuarios where " . "email='" . $correo . "';";


       #$resultado = $dp->query($sql);
       #$row = $resultado->fetch_assoc();
       #if($row['password'] == $contrasena){
           echo '<h2> Saludos' . $correo . '</h2>';
           echo '<br><a href="index.html">Ir a inicio</a>';
       #}else{
           echo '<h2>Usuario o contraseña incorrecta</h2>';
           echo '<br><a href="login.html">Ir a login</a>';
       #}
       #mysqli_close($dp);
   ?>
   <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
 </body>
</html>
