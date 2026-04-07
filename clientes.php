<?php
$conn = new mysqli("localhost", "root", "80979507", "empresa");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$sql = "SELECT * FROM clientes";
$result = $conn->query($sql);

echo "<h2>Lista de Clientes</h2>";

while($row = $result->fetch_assoc()) {
    echo "Nombre: " . $row["nombre"] . " - Correo: " . $row["correo"] . "<br>";
}

$conn->close();
?>
