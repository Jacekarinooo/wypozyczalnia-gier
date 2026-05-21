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
    <title>Dodaj Platformę</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Dodaj Nową Platformę</h1>
    <nav><a href="wprowadz.php">Powrót</a></nav>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");
        $nazwa = $_POST['nazwa'];
        $producent = $_POST['producent'];

        $stmt = mysqli_prepare($conn, "INSERT INTO platforma (nazwa, producent) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $nazwa, $producent);
        
        if (mysqli_stmt_execute($stmt)) echo "<p style='color:green;'>Dodano platformę!</p>";
        else echo "<p style='color:red;'>Błąd: " . mysqli_error($conn) . "</p>";
        mysqli_close($conn);
    }
    ?>

    <form method="post">
        <label>Nazwa urządzenia:</label>
        <input type="text" name="nazwa" required>
        <label>Producent urządzenia:</label>
        <input type="text" name="producent">
        <input type="submit" value="Zapisz Platformę">
    </form>
</body>
</html>