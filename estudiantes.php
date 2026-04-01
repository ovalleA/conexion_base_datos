<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>estudiante</title>
</head>
<body>
    <form action="bd_prueba.php" method="post">
        <fieldset>
            <legend>Formuolario Para Estudiantes</legend>
            
            <label>Nombre: </label>
            <input type="text" name="nombre" id="nombre" placeholder="Nombre" require size="60"><br>
            
            <label>Apellido</label>
            <input type="text" name="apellido" id="pass" placeholder="Apelllida" require><br>
            
            <label>Email</label>
            <input type="email" name="email" id="email" placeholder="Email" require><br>

            <label>Telefono</label>
            <input type="number" name="telefono" id="telefono" placeholder="telefono" size="60" require><br>
            
            <label>Matricula</label>
            <input type="number" name="matricula" id="matricula" placeholder="Matricula" require><br>

        </fieldset>
        <div>
            <input type="submit" name="enviar" value="Enviar">
        </div>
    </form>
</body>
</html>