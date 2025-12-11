
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Juego Master Bind</title>
    <link rel="stylesheet" href="css/estilo.css" type="text/css">
</head>
<body>
<div class="containerIndex">

    <div class="presentacion">
        <h2>DESCRIPCIÓN DEL JUEGO DE MASTER BIND</h2>
        <hr/>
        <ol>
            <li>Esta es una presentación personalizada del juego.</li>
            <li>El usuario deberá de adivinar una secuencia de 4 colores diferentes.</li>
            <li>Los colores se establecerán aleatoriamente de entre 10 colores preestablecidos.</li>
            <li>En total habrá 14 intentos para adivinar la clave.</li>
            <li>En cada jugada la app informará:
                <ul>
                    <li>cuántos colores has acertado de la combinación</li>
                    <li>cuántos de ellos están en la posición correcta.</li>
                </ul>
            <li>No se especificará cuáles son las posiciones acertadas en caso de acierto.</li>
        </ol>
        <hr/>
        <h2>Para comenzar debes previamente de loguearte </h2>
        <fieldset>
            <legend>Datos de acceso</legend>
            <form action="index.php" method="post">
                <div>
                    <label for="nombreUsuario">Nombre de usuario:</label>
                    <input type="text" id="nombreUsuario" name="name" required>
                </div>
                <div>
                    <label for="password">Password:</label>
                    <input type="password" id="passowrd" name="password" required>
                </div>

                <input type="submit" value="Login" name="submit">
                <input type="submit" value="Register" name="submit">
            </form>
        </fieldset>
    </div>
    <span class="error"><?=$msj??""?></span>
</div>
</body>
</html>
