<?php
$nombre= $_POST['nombre'];
$asunto=$_POST['asunto'];
$mensaje=$_POST['mensaje'];

echo "<h2>Informacion recibida desde PHP</h2>";
echo " el nombre es" . $nombre . "<br/>";
echo " el asunto es" . $asunto . "<br/>";
echo " el mensaje es" . $mensaje . "<br/>";
?>