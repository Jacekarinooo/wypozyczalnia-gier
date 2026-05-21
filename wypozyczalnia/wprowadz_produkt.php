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
    <title>Dodaj Produkt</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Dodaj Produkt</h1>
    <nav><a href="wprowadz.php">Powrót</a></nav>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");
        if (!$conn) { die("Błąd połączenia: " . mysqli_connect_error()); }

        $tytul = $_POST['tytul'];
        $wydawca = $_POST['wydawca'];
        $cena = $_POST['cena'];

        $sql = "INSERT INTO gra (tytul, wydawca, cena_dzienna) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssd", $tytul, $wydawca, $cena);

        if (mysqli_stmt_execute($stmt)) {
            echo "<p style='color:green;'>Dodano grę: $tytul</p>";
        } else {
            echo "<p style='color:red;'>Błąd: " . mysqli_error($conn) . "</p>";
        }
        mysqli_close($conn);
    }
    ?>

    <form method="post" action="">
        Nazwa gry: <br><input type="text" name="tytul" required><br>
        Wydawca: <br><input type="text" name="wydawca"><br>
        Cena za dzień: <br><input type="number" step="0.01" name="cena" required><br><br>
        <input type="submit" value="Zapisz Produkt">
    </form>
</body>
</html>