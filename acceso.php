<?php
$server='localhost';
$username='admin';
$password='admin';
$bdname='ejemplobd';
$dp=new mysqli($server,$username,$password,$bdname);


if ($dp->connect_error) {
   die("Error de conexión: " . $dp->connect_error);
}
