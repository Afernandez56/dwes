<?php
$errores = [];

$usuario = is_string($_POST['usuario'] ?? null) ? $_POST['usuario'] : "";
$usuarios = ["ana"=>"ana123","pablo"=>"pablo456","maria"=>"maria789"];

if(isset($_POST['boton']) && array_key_exists($usuario,$usuarios)){
    $tema = is_string($_POST['tema'] ?? null) ? $_POST['tema']: "";
    $color = is_string($_POST['color'] ?? null) ? $_POST['color']: "";
    $historial = is_string($_POST['historial'] ?? null) ? $_POST['historial']: "no";

$temas = ['claro','oscuro'];
if(trim($tema) === "" || !in_array(trim($tema),$temas)){

    $errores [] = "Error en el campo tema, dato vacío o inválido";
}

$colores = ['#000000','#1c1c9e','#0bb03f','#b0210b'];
if(trim($color) === "" || !in_array(trim($color),$colores)){

    $errores [] = "Error en el campo color, dato vacío o inválido";
}

if(trim($historial) !== "si" && trim($historial) !== "no"){

    $errores [] = "Error en el campo historial, dato inválido";
}


if(count($errores) === 0){

    setcookie($usuario.'tema',$tema, time() +2592000);
    setcookie($usuario.'color',$color, time() + 2592000);
    setcookie($usuario.'muestraHistorial',$historial,time() + 2592000);



    echo "Preferencias guardadas correctamente";
    ?>
    <br>
    <a href="autenticacion.php">Link al formulario de autenticación</a>
    <?php
}else{
    echo "Hay alguna preferencia incorrecta";
    ?>
    <br>
    <a href="autenticacion.php">Link al formulario de autenticación</a>
    <?php
}

}else{
    echo "Error en el formulario de preferencias, vuelva a autenticarse";
    ?>
    <br>
    <a href="autenticacion.php">Link al formulario de autenticación</a>
    <?php
}
?>