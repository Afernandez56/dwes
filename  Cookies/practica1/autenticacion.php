<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>formularioUsuarios</title>
</head>
<body>
<form action="registro.php" method="post">
    <p>
        <label for="usuario">Usuario</label>
        <input type="text" name="usuario" id="usuario">
    </p>
    <p>
        <label for="contrasenia">Contraseña</label>
        <input type="password" name="contrasenia" id="contrasenia">
    </p>

    <p>
        <button type="submit" name="boton" id="boton">Iniciar sesión</button>
    </p>
</form>
</body>
</html>
