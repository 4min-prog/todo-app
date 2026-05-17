<?php
include("db.php");

$listele = "SELECT * FROM todos";
$sonuc = mysqli_query($connection, $listele);

?>