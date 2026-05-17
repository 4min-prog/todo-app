<?php
include("db.php");
$id = $_POST["id"];
$gorev = $_POST["gorev"];
hata($id, $gorev);
$guncelle = "UPDATE todos SET gorev = '$gorev' WHERE id = '$id'";
mysqli_query($connection, $guncelle);
header("Location: index.php");
exit;


function hata($id, $gorev){
if (empty($gorev)) {
    header("Location: g_form.php?id=$id&hata=bos");
    exit;
    }
}
?>