<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Todo App</title>
</head>
<body>
    <div class="container">
        <h1>Todo App</h1>

        <?php if(isset($_GET["hata"])): ?>
            <p style="color:red">Input alanını doldurun!</p>
        <?php endif; ?>

        <form action="kayit.php" method="POST">
            <input type="text" name="gorev" placeholder="Görev girin...">
            <input type="submit" value="Kaydet">
        </form>

        <ul>
            <?php
            include("listele.php");
            while($satir = mysqli_fetch_array($sonuc)){
                echo "<li>" . $satir["gorev"] . 
                "<div class='butonlar'>
                    <a class='sil' href='sil.php?id=" . $satir["id"] . "'>Sil</a>
                    <a class='guncelle' href='g_form.php?id=" . $satir["id"] . "'>Güncelle</a>
                </div></li>";
            }
            ?>
        </ul>
    </div>

    

    
</body>
</html>