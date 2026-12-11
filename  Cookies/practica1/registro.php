<?php
if(isset($_POST['boton'])){
$usuario = is_string($_POST ['usuario'] ?? null) ? $_POST ['usuario'] : "";
$contrasenia = is_string($_POST ['contrasenia'] ?? null) ? $_POST ['contrasenia'] : "";
$usuarios = ["ana"=>"ana123","pablo"=>"pablo456","maria"=>"maria789"];
$errores = [];
$usuarioEncontrado = false;

if(trim($usuario) === ""){
    $errores [] = "No has introducido un usuario";
}
if(trim($contrasenia) === ""){
    $errores [] = "No has introducido una contraseña";
}

if(count($errores) === 0){
    foreach ($usuarios as $clave=>$valor){
        if($usuario === $clave && $valor === $contrasenia){
            $usuarioEncontrado = true;
            break;
        }
}
    if(!$usuarioEncontrado){
        echo "El usuario o contraseña son incorrectos";
        echo "<br><a href='autenticacion.php'>Link al formulario de inicio de sesión</a>";
    }else{
        //usuario correcto
        /*Tras validar las credenciales en registro.php, muestra un panel personalizado con estos datos.


    Historial de hasta cinco accesos, del más reciente al más antiguo, incluido el actual.
    Usa el formato dd/mm/aaaa HH:mm:ss para todas las fechas. Expresa el tiempo transcurrido en días, horas, minutos y segundos.*/

        $fechaActual = date("d/m/Y H:i:s");

    $fechaPrimera = $fechaActual;
    $primeraVisita = "Bienvenido $usuario, tu primera visita ha sido: $fechaPrimera";
    $visitaAnterior = "";
    $contadorAccesos =   1;
    $tiempoTranscurrido = "Primer acceso";
    $historialFechas = [];

    if(isset($_COOKIE[$usuario])){
        $primeraVisita = "Tu primera visita fue: ". $_COOKIE[$usuario."fechaPrimera"];
        $visitaAnterior = "Tu anterior visita fue: ".$_COOKIE[$usuario];
        setcookie($usuario,$fechaActual);
        $contadorAccesos = $_COOKIE[$usuario."contador"]+1;
        setcookie($usuario."contador",$contadorAccesos);
        try {
            $dateTimeActual = DateTime::createFromFormat("d/m/Y H:i:s", $fechaActual);
            $dateTimeAnterior = DateTime::createFromFormat("d/m/Y H:i:s", $_COOKIE[$usuario]);
            $tiempoEntreAmbas = $dateTimeActual->diff($dateTimeAnterior);
            $tiempoTranscurrido = "El tiempo transcurrido entre este acceso y el anterior es de ". $tiempoEntreAmbas->format("%d días, %h horas, %i minutos y %s segundos");
        } catch (Exception $e) {

        }

        $historialCompleto = explode("|",$_COOKIE[$usuario."historial"]);
        array_unshift($historialCompleto, $fechaActual);
        $historialFechas = array_slice($historialCompleto,0,5);
        setcookie($usuario."historial", implode("|",$historialFechas));


    }else{
        setcookie($usuario, $fechaPrimera);
        setcookie($usuario."contador", 1);
        setcookie($usuario."fechaPrimera",$fechaPrimera);
        setcookie($usuario."historial", $fechaPrimera);
        $historialFechas [] = $fechaPrimera;
    }





        ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TablaRegistros</title>
    <style>
        table{
            border-collapse: collapse;
        }
        th, td {
             border: 1px solid
        }
    </style>
</head>
<body>
<table>
    <thead>
<tr>
    <th>Dato</th>
    <th>Valor mostrado</th>
</tr>
    </thead>
    <tr>
        <td>Primera entrada</td>
        <td><?= $primeraVisita ?></td>
    </tr>
    <tr>
        <td>Acceso anterior</td>
        <td><?= $visitaAnterior?></td>
    </tr>
    <tr>
        <td>Total de accesos</td>
        <td><?= "El número total de accesos es $contadorAccesos" ?></td>
    </tr>
    <tr>
        <td>Tiempo transcurrido</td>
        <td><?= $tiempoTranscurrido?></td>
    </tr>
    <tr>
        <td>Historial (de más reciente a más antiguo) </td>
        <td><?php foreach ($historialFechas as $fecha){
            echo $fecha. "<br>";
        } ?></td>
    </tr>

</table>
</body>
</html>


   <?php }
    }else{
    foreach ($errores as $error){
        echo "<br>$error";
    }
    echo "<br><a href='autenticacion.php'>Link al formulario de inicio de sesión</a>";
}
}else{
    echo "Ha habido algún error con el envío del formulario";
}
?>