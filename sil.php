<?php
include("db.php");
$id = $_GET["id"];
$silme = "DELETE FROM todos WHERE id = $id";
mysqli_query($connection, $silme);
header("Location: index.php");
exit;
?>