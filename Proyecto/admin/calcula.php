<?php
//calcula.php
$numero = $_REQUEST['numero'];
$ban    = 0;

if ($numero >59) {
    $ban = 1;
} 

echo $ban;
?>