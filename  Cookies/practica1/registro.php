<?php
if(isset($_POST['boton'])){
    date_default_timezone_set('Europe/Madrid');

$usuario = is_string($_POST ['usuario'] ?? null) ? $_POST ['usuario'] : "";
$contrasenia = is_string($_POST ['contrasenia'] ?? null) ? $_POST ['contrasenia'] : "";
$usuarios = ["ana"=>"ana123","pablo"=>"pablo456","maria"=>"maria789"];
$errores = [];
$usuarioEncontrado = false;

    $colorTema = $_COOKIE[$usuario.'tema'] ?? 'claro';
    $colorTexto = $_COOKIE[$usuario.'color'] ?? '#000000';
    $mostrarHistorial = $_COOKIE[$usuario.'muestraHistorial'] ?? "si";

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

        $fechaActual = date("d/m/Y H:i:s");

    $fechaPrimera = $fechaActual;
    $primeraVisita = "Bienvenido $usuario, tu primera visita ha sido: $fechaPrimera";
    $visitaAnterior = "No hay un acceso previo";
    $contadorAccesos =   1;
    $tiempoTranscurrido = "No hay un acceso previo";
    $historialFechas = [];

    if(isset($_COOKIE[$usuario])){
        $primeraVisita = "Tu primera visita fue: ". $_COOKIE[$usuario."fechaPrimera"];
        $visitaAnterior = "Tu anterior visita fue: ".$_COOKIE[$usuario];
        setcookie($usuario,$fechaActual, time() + 2592000);
        $contadorAccesos = $_COOKIE[$usuario."contador"]+1;
        setcookie($usuario."contador",$contadorAccesos, time() + 2592000);
        try {

            $dateTimeActual = DateTime::createFromFormat("d/m/Y H:i:s", $fechaActual);
            $dateTimeAnterior = DateTime::createFromFormat("d/m/Y H:i:s", $_COOKIE[$usuario]);
            $tiempoEntreAmbas = $dateTimeActual->diff($dateTimeAnterior);
            $tiempoTranscurrido = "El tiempo transcurrido entre este acceso y el anterior es de ". $tiempoEntreAmbas->format("%d días, %h horas, %i minutos y %s segundos");
        } catch (Exception $e) {

        }

        $historialCompleto = json_decode($_COOKIE[$usuario."historial"], true);
        array_unshift($historialCompleto, $fechaActual);
        $historialFechas = array_slice($historialCompleto,0,5);


    }else{
        setcookie($usuario, $fechaPrimera, time() + 2592000);
        setcookie($usuario."contador", 1, time() + 2592000);
        setcookie($usuario."fechaPrimera",$fechaPrimera, time() + 2592000);
        $historialFechas [] = $fechaPrimera;

    }
        setcookie($usuario."historial", json_encode($historialFechas), time() + 2592000);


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
        .swatch input {
            appearance: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: var(--color);
            cursor: pointer;
            border: 2px solid transparent;
        }

        .swatch input:checked {
            outline: 2px solid #000;
            outline-offset: 2px;
        }
        body.claro {
            background-color: #ffffff;
            color: #111111;
        }

        body.oscuro {
            background-color: #121212;
            color: #f5f5f5;
        }
        td.bienvenida {
            color: <?= htmlspecialchars($colorTexto) ?>;
        }
        button.importante {
            color: red;
        }

    </style>
</head>
<body class="<?= htmlspecialchars($colorTema) ?>">
<table>
    <thead>
<tr>
    <th>Dato</th>
    <th>Valor mostrado</th>
</tr>
    </thead>
    <tr>
        <td>Primera entrada</td>
        <td class="bienvenida"><?= $primeraVisita ?></td>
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
        <?php if($mostrarHistorial === "si"){ ?>
            <td>Historial (de más reciente a más antiguo) </td>
        <td> <?php
            $contador = $contadorAccesos;
            foreach ($historialFechas as $fecha){
            echo $contador." ".$fecha. "<br>";
            $contador--;
        } ?></td>
          <?php   } ?>


    </tr>

</table>
<h3>Preferencias del usuario</h3>
<form action="preferencias.php" method="POST">

    <input type="hidden" name="usuario" value="<?= htmlspecialchars($usuario) ?>">

    <p>Tema de la aplicación</p>
    <input type="radio" name="tema" id="claro" value="claro" <?= $colorTema === 'claro' ? 'checked' : '' ?> >
    <label for="claro">Claro</label>
    <input type="radio" name="tema" id="oscuro" value="oscuro"  <?= $colorTema === 'oscuro' ? 'checked' : '' ?> >
    <label for="oscuro">Oscuro</label>
    <p>Color del mensaje de bienvenida</p>
    <label class="swatch" style="--color: #000000;">
        <input type="radio" name="color" value="#000000" <?= $colorTexto === '#000000' ? 'checked' : '' ?>   >
    </label>
    <label class="swatch" style="--color: #1c1c9e;">
        <input type="radio" name="color" value="#1c1c9e">
    </label>
    <label class="swatch" style="--color: #0bb03f;">
        <input type="radio" name="color" value="#0bb03f">
    </label>
    <label class="swatch" style="--color: #b0210b;">
        <input type="radio" name="color" value="#b0210b">
    </label>
    <br><br>
    <input type="checkbox" name="historial" id="historial" value="si" <?= $mostrarHistorial === 'si' ? 'checked' : '' ?> >
    <label for="historial">Mostrar historial de acceso</label>
    <br><br>
    <button type="submit" name="boton" id="boton">Guardar preferencias</button>
</form>

<h3>Gestión de cookies</h3>
<form action="eliminar.php" method="post">

    <input type="hidden" name="usuario" value="<?= htmlspecialchars($usuario) ?>">

    <button type="submit" name="gestion" value="eliminarHistorial">Eliminar historial y estadísiticas</button>
    <br><br>
    <button type="submit" name="gestion" value="eliminarPreferencias">Restablecer preferencias</button>
    <br><br>
    <button class="importante" type="submit" name="gestion" value="eliminarTodo">Eliminar toda la información</button>
</form>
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