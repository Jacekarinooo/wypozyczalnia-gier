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
    <title>Dodaj Klienta</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Dodaj Klienta</h1>
    <nav><a href="wprowadz.php">Powrót</a></nav>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");
        if (!$conn) { die("Błąd połączenia: " . mysqli_connect_error()); }

        $imie = $_POST['imie'];
        $nazwisko = $_POST['nazwisko'];
        $email = $_POST['email'];
        $telefon = $_POST['telefon'];

        $sql = "INSERT INTO klient (imie, nazwisko, email, telefon) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $imie, $nazwisko, $email, $telefon);

        if (mysqli_stmt_execute($stmt)) {
            echo "<p style='color:green;'>Dodano klienta: $imie $nazwisko</p>";
        } else {
            echo "<p style='color:red;'>Błąd: " . mysqli_error($conn) . "</p>";
        }
        mysqli_close($conn);
    }
    ?>

    <form method="post" action="">
        Imię: <br><input type="text" name="imie" required><br>
        Nazwisko: <br><input type="text" name="nazwisko" required><br>
        Email: <br><input type="email" name="email"><br>
        Telefon: <br><input type="text" name="telefon"><br><br>
        <input type="submit" value="Zapisz Klienta">
    </form>
</body>
</html>