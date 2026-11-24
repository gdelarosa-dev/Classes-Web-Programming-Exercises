<?php
//empleados_salva.php
require "funciones/conecta.php";
$con = conecta();

$nombre = $_REQUEST['nombre'];
$apellidos = $_REQUEST['apellidos'];
$correo = $_REQUEST['correo'];
$pass   = md5($_REQUEST['pass']);
$rol   = $_REQUEST['rol'];
$archivo = '';

$sql = "INSERT INTO empleados 
        (NOMBRE, APELLIDOS, CORREO, PASS, ROL, ELIMINADO)
        VALUES ('$nombre', '$apellidos', '$correo', '$pass', '$rol', 0)";

$res = $con->query($sql);

header("Location: empleados_lista.php");

?>