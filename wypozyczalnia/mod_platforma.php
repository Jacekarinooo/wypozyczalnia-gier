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
    <title>Edycja Platformy</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Edycja Platformy</h1>
    <nav><a href="wyswietl.php">Powrót</a></nav>

    <?php
    $conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $stmt = mysqli_prepare($conn, "UPDATE platforma SET nazwa=?, producent=? WHERE id_platforma=?");
        mysqli_stmt_bind_param($stmt, "ssi", $_POST['nazwa'], $_POST['producent'], $_POST['id']);
        mysqli_stmt_execute($stmt);
        echo "<p style='color:green'>Zaktualizowano!</p>";
    }

    $id = $_GET['id'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM platforma WHERE id_platforma=$id"));
    ?>
    <form method="post">
        <input type="hidden" name="id" value="<?=$row['id_platforma']?>">
        <label>Nazwa:</label><input type="text" name="nazwa" value="<?=$row['nazwa']?>">
        <label>Producent:</label><input type="text" name="producent" value="<?=$row['producent']?>">
        <input type="submit" value="Zapisz">
    </form>
</body>
</html>