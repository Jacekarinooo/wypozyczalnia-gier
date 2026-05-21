<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Edycja Egzemplarza</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Edycja Egzemplarza</h1>
    <nav><a href="wyswietl.php">Powrót</a></nav>

    <?php
    $conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $stmt = mysqli_prepare($conn, "UPDATE egzemplarz SET id_gra=?, id_platforma=?, nr_inwentarzowy=? WHERE id_egzemplarz=?");
        mysqli_stmt_bind_param($stmt, "iisi", $_POST['id_gra'], $_POST['id_platforma'], $_POST['nr_inwentarzowy'], $_POST['id']);
        mysqli_stmt_execute($stmt);
        echo "<p style='color:green'>Zaktualizowano!</p>";
    }

    $id = $_GET['id'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM egzemplarz WHERE id_egzemplarz=$id"));
    ?>
    <form method="post">
        <input type="hidden" name="id" value="<?=$row['id_egzemplarz']?>">
        
        <label>Gra:</label>
        <select name="id_gra">
            <?php
            $res = mysqli_query($conn, "SELECT * FROM gra");
            while($g = mysqli_fetch_assoc($res)) {
                $selected = ($g['id_gra'] == $row['id_gra']) ? 'selected' : '';
                echo "<option value='{$g['id_gra']}' $selected>{$g['tytul']}</option>";
            }
            ?>
        </select>

        <label>Platforma:</label>
        <select name="id_platforma">
            <?php
            $res = mysqli_query($conn, "SELECT * FROM platforma");
            while($p = mysqli_fetch_assoc($res)) {
                $selected = ($p['id_platforma'] == $row['id_platforma']) ? 'selected' : '';
                echo "<option value='{$p['id_platforma']}' $selected>{$p['nazwa']}</option>";
            }
            ?>
        </select>

        <label>Nr Inwentarzowy:</label>
        <input type="text" name="nr_inwentarzowy" value="<?=$row['nr_inwentarzowy']?>">
        
        <input type="submit" value="Zapisz">
    </form>
</body>
</html>