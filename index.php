<!DOCTYPE html>
<html>
<head>
    <title>Reservar cita</title>
</head>
<body>

<h2>Reserva tu cita</h2>

<form action="guardar.php" method="POST">

    <input type="text" name="nombre" placeholder="Nombre" required>
    <br><br>

    <input type="email" name="email" placeholder="Email">
    <br><br>

    <input type="date" name="fecha" required>
    <br><br>

    <input type="time" name="hora" required>
    <br><br>

    <select name="tipo_sesion" required>
        <option value="">Tipo de sesión</option>
        <option value="embarazo">Embarazo</option>
        <option value="bebe">Bebé</option>
        <option value="casamiento">Casamiento</option>
        <option value="adulto_mayor">Adulto mayor</option>
    </select>

    <br><br>

    <button type="submit">Reservar</button>

</form>

</body>
</html>
