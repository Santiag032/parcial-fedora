<?php
$conn = new mysqli("localhost", "root", "80979507", "empresa");

$sql = "SELECT * FROM productos WHERE precio > 100";
$result = $conn->query($sql);

echo "<h2>Productos caros</h2>";

while($row = $result->fetch_assoc()) {
    echo $row["nombre"] . " - $" . $row["precio"] . "<br>";
}
?>
