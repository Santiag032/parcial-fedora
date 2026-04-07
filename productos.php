<?php
$conn = new mysqli("localhost", "root", "80979507", "empresa");

$sql = "SELECT * FROM productos";
$result = $conn->query($sql);

echo "<h2>Productos</h2>";

while($row = $result->fetch_assoc()) {
    echo $row["nombre"] . " - $" . $row["precio"] . "<br>";
}
?>
