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
    <title>Edycja Gry</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Edycja Gry</h1>
    <nav><a href="wyswietl.php">Powrót</a></nav>

    <?php
    $conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $stmt = mysqli_prepare($conn, "UPDATE gra SET tytul=?, wydawca=?, cena_dzienna=? WHERE id_gra=?");
        mysqli_stmt_bind_param($stmt, "ssdi", $_POST['tytul'], $_POST['wydawca'], $_POST['cena'], $_POST['id']);
        mysqli_stmt_execute($stmt);
        echo "<p style='color:green'>Zaktualizowano!</p>";
    }

    $id = $_GET['id'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM gra WHERE id_gra=$id"));
    ?>
    <form method="post">
        <input type="hidden" name="id" value="<?=$row['id_gra']?>">
        <label>Tytuł:</label><input type="text" name="tytul" value="<?=$row['tytul']?>">
        <label>Wydawca:</label><input type="text" name="wydawca" value="<?=$row['wydawca']?>">
        <label>Cena:</label><input type="number" step="0.01" name="cena" value="<?=$row['cena_dzienna']?>">
        <input type="submit" value="Zapisz">
    </form>
</body>
</html>