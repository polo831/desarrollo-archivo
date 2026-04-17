<?php
/*fopen ("archivo.txt", "a");
$archivo = fopen("archivo.txt","w");
if ($archivo) {
    fwrite($archivo, "Hola mundo \n");
    
    fclose($archivo);
    echo "Se escribio correctamente";

}*/
/*if (isset($_POST['guardar'])) {
    $archivo = fopen ("invitados.doc","a");

    if($archivo){
    fwrite($archivo, $_POST['nombre']."\n");
    fclose($archivo);
    echo "invitado guardado";
    echo '<a href= "formulario.html"> volver </a>';
    
}
}*/


/*$archivo =fopen ("archivo.txt","r");
if ($archivo) {
    while(($linea = fgets($archivo)) !==false){
        echo $linea. "<br>";

    }
    fclose($archivo);

}*/

$fecha =date("y-m-d");
$archivo = fopen ("ingresos.txt","a");
if ($archivo) {
    $mensaje = "Se ingreso". $fecha ."\n";
    fwrite($archivo, $mensaje);
    fclose ($archivo);
    echo "Nuevo Ingreso registrado";
}
