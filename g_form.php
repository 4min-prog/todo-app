<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guncelleme Formu</title>
</head>
<body>

    <?php include("db.php");
        $id = $_GET["id"];
        $listeleme = "SELECT * FROM todos WHERE id = $id";
        $sonuc = mysqli_query($connection, $listeleme);
        $satir = mysqli_fetch_array($sonuc);
    ?>

    <div class="container">
        <h1>Todo Guncelleme Formu</h1>

        <?php if(isset($_GET["hata"])): ?>
            <p style="color:red">Input alanını doldurun!</p>
        <?php endif; ?>

        <form action="guncelle.php" method="post">
            <input type="hidden" name="id" value="<?php echo $satir["id"]; ?>">
            <input type="text" name="gorev" id="gorev" value="<?php echo $satir["gorev"]; ?>">
            <input type="submit" value="Guncelle">
        </form>
        <br>
        <a href='index.php'>Anasayfa</a>;
    </div>
</body>
</html>