<?php
$usuario = is_string($_POST['usuario'] ?? null) ? $_POST['usuario'] : "";
$usuarios = ["ana"=>"ana123","pablo"=>"pablo456","maria"=>"maria789"];

if (isset($_POST['gestion'])&& array_key_exists($usuario,$usuarios)){

    if($_POST['gestion'] === "eliminarHistorial"){

    if($usuario !== ""){
        setcookie($usuario,"",time()-3600);
        setcookie($usuario."contador","",time()-3600);
        setcookie($usuario."fechaPrimera","",time()-3600);
        setcookie($usuario."historial","",time()-3600);

        echo "Historial borrado con éxito";
        ?>
        <br>
        <a href="autenticacion.php">Link al formulario de autenticación</a>
        <?php
    }

    }else if($_POST['gestion'] === "eliminarPreferencias"){


        setcookie($usuario."color","",time()-3600);
        setcookie($usuario."muestraHistorial","",time()-3600);
        setcookie($usuario."tema","",time()-3600);

        echo "Preferencias borradas con éxito";
        ?>
        <br>
        <a href="autenticacion.php">Link al formulario de autenticación</a>
        <?php

    }elseif($_POST['gestion'] === "eliminarTodo"){


        if($usuario !== ""){
            setcookie($usuario,"",time()-3600);
            setcookie($usuario."contador","",time()-3600);
            setcookie($usuario."fechaPrimera","",time()-3600);
            setcookie($usuario."historial","",time()-3600);
            setcookie($usuario."color","",time()-3600);
            setcookie($usuario."muestraHistorial","",time()-3600);
            setcookie($usuario."tema","",time()-3600);

            echo "Todas las cookies borradas con éxito";
            ?>
            <br>
            <a href="autenticacion.php">Link al formulario de autenticación</a>
            <?php

        }

    }else{
        echo "Error en la solicitud";
        ?>
        <br>
        <a href="autenticacion.php">Link al formulario de autenticación</a>
        <?php
    }

}else{
    echo "Error en la solicitud";
    ?>
    <br>
    <a href="autenticacion.php">Link al formulario de autenticación</a>
    <?php
}