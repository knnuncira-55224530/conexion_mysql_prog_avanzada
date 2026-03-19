<?php include("conexion.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestor de Usuarios</title>
</head>
<body>

<h2>Registrar Usuario</h2>

<form method="POST">
    Nombre: <input type="text" name="nombre" required><br><br>
    Correo: <input type="email" name="correo" required><br><br>
    <input type="submit" value="Guardar">
</form>

<?php
if ($_POST) {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];

    $sql = "INSERT INTO usuarios (nombre, correo) 
            VALUES ('$nombre', '$correo')";

    if ($conn->query($sql)) {
        echo "<p>Usuario guardado</p>";
    }
}
?>

<h2>Usuarios registrados</h2>

<?php
$result = $conn->query("SELECT * FROM usuarios");

while ($row = $result->fetch_assoc()) {
    echo $row['nombre'] . " - " . $row['correo'] . "<br>";
}
?>

</body>
</html>