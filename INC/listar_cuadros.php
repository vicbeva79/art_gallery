<?php
include "conexion.php";

$sql = "SELECT * FROM cuadros ORDER BY id DESC";
$result = $conn->query($sql);

$cuadros = [];

while ($row = $result->fetch_assoc()) {
    $cuadros[] = $row;
}

echo json_encode($cuadros);
?>
