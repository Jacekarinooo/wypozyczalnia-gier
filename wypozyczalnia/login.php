<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logowanie</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Logowanie Do Systemu</h1>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");
        if (!$conn) { die("Błąd połączenia: " . mysqli_connect_error()); }

        $login = $_POST['login'];
        $haslo = $_POST['haslo'];

        $sql = "SELECT * FROM users WHERE login = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $login);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($haslo, $row['haslo'])) {
                $_SESSION['user'] = $login;
                header("Location: index.php");
                exit();
            } else {
                echo "<p style='color: var(--danger); text-align:center;'>Nieprawidłowe hasło.</p>";
            }
        } else {
            echo "<p style='color: var(--danger); text-align:center;'>Użytkownik nie istnieje.</p>";
        }
        mysqli_close($conn);
    }
    ?>

    <form method="post">
        <label>Login:</label>
        <input type="text" name="login" required>
        
        <label>Hasło:</label>
        <input type="password" name="haslo" required>
        
        <input type="submit" value="Zaloguj">
        
        <p style="text-align: center; margin-top: 15px;">
            <a href="index.php">Powrót do strony głównej</a> | 
            <a href="register.php">Rejestracja</a>
        </p>
    </form>
</body>
</html>