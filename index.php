<?php
// Archivo index.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyecto PHP GET y POST</title>
</head>
<body>

<h1>Proyecto PHP - Métodos GET y POST</h1>

<!-- MENÚ DE NAVEGACIÓN (GET) -->
<h2>Navegación (GET)</h2>

<a href="index.php?seccion=Inicio">Inicio</a> |
<a href="index.php?seccion=Unidades">Unidades</a> |
<a href="index.php?seccion=Contacto">Contacto</a>

<?php
// Mostrar sección seleccionada usando GET
if (isset($_GET['seccion'])) {
    echo "<p><strong>Sección seleccionada:</strong> " . $_GET['seccion'] . "</p>";
}
?>

<hr>

<!-- FORMULARIO (POST) -->
<h2>Formulario de Contacto (POST)</h2>

<form method="POST" action="index.php">
    <label>Nombre:</label><br>
    <input type="text" name="nombre"><br><br>

    <label>Correo electrónico:</label><br>
    <input type="email" name="correo"><br><br>

    <input type="submit" value="Enviar">
</form>

<?php
// Mostrar datos enviados por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h3>Datos enviados:</h3>";
    echo "<p><strong>Nombre:</strong> " . $_POST['nombre'] . "</p>";
    echo "<p><strong>Correo:</strong> " . $_POST['correo'] . "</p>";
}
?>

</body>
</html>
