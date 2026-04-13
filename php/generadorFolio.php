<?php
$tipo = 1;
$fechaHoy = date('Y-m-d');
 echo "la fecha de hoy es ". $fechaHoy;
 requiere("vendor/autoload.php");
 $results = DB::quuery("SELECT * FROM contador WHERE fecha=%s AND fk_tipo_area=%s", $fechaHoy);
 if ($results){
    echo "encontro una fecha de hoy y un tipo de caha aumentar a 1";
 } else {
    echo "crea un registro con la fecha de hoy de caja y con un valor de 1";
 }
 ?>