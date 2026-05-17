<?php
include("db.php");

$gorev = $_POST["gorev"];
hata($gorev);
$sql = "INSERT INTO todos (gorev) VALUES ('$gorev')";
mysqli_query($connection, $sql);
header("Location: index.php");
exit;

function hata($gorev){
if (empty($gorev)) {
    header("Location: index.php?hata=bos");
    exit;
}

    
}
?>