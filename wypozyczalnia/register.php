<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Rejestracja</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Rejestracja Pracownika</h1>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");
        if (!$conn) { die("Błąd połączenia: " . mysqli_connect_error()); }

        $login = $_POST['login'];
        $haslo = $_POST['haslo'];
        
        $haslo_hash = password_hash($haslo, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (login, haslo) VALUES (?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $login, $haslo_hash);

        if (mysqli_stmt_execute($stmt)) {
            echo "<p style='color: var(--success); text-align:center;'>Rejestracja zakończona sukcesem! <a href='login.php'>Zaloguj się</a></p>";
        } else {
            echo "<p style='color: var(--danger); text-align:center;'>Błąd: Użytkownik o takim loginie już istnieje.</p>";
        }
        mysqli_close($conn);
    }
    ?>

    <form method="post">
        <label>Nowy Login:</label>
        <input type="text" name="login" required>
        
        <label>Nowe Hasło:</label>
        <input type="password" name="haslo" required>
        
        <input type="submit" value="Utwórz konto">
        
        <p style="text-align: center; margin-top: 15px;">
            <a href="login.php">Masz już konto? Zaloguj się</a>
        </p>
    </form>
</body>
</html>