<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Wypożyczalnia - Strona Główna</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Wypożyczalnia Gier Wideo</h1>

    <?php if(isset($_SESSION['user'])): ?>
        
        <nav>
            <a href="index.php">Strona Główna</a> |
            <a href="wypozycz.php">Wypożycz</a> |
            <a href="zwroc.php">Zwróć</a> |
            <a href="wyswietl.php">Wyświetl dane</a> |
            <a href="wprowadz.php">Wprowadź dane</a> |
            <a href="baza.php">Struktura bazy</a> |
            <a href="raport.php">Raport</a> |
            <a href="logout.php" style="color: #ef4444;">Wyloguj</a>
        </nav>
             
        <h3>Witaj, <b><?php echo $_SESSION['user']; ?></b>!</h3>
        <p>Wybierz opcję z menu powyżej, aby zarządzać wypożyczalnią.</p>

    <?php else: ?>
        
        <div class="dashboard-card" style="max-width: 400px; margin: 50px auto;">
            <h3>Dostęp zabroniony</h3>
            <p>Ta część serwisu jest dostępna tylko dla pracowników.</p>
            <br>
            <a href="login.php" style="background-color: var(--primary-color); color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Zaloguj się</a>
            <br>
            <p><small>Nie masz konta? <a href="register.php">Zarejestruj się</a></small></p>
        </div>

    <?php endif; ?>

    <h3>O Aplikacji</h3>
    <p>Witryna umożliwia kompleksową obsługę procesu wypożyczania gier komputerowych. To narzędzie dla pracowników wypożyczalni, dzięki któremu obsługa gości jest łatwa i przyjemna. System pozwala na zarządzanie klientami, katalogiem gier, platformami oraz osobnymi egzemplarzami. Możliwe jest zarejestrowanie wypożyczenia lub zwrotu, a także wygenerowanie raportu. Dostęp do funkcji administracyjnych serwisu mają jedynie zalogowani pracownicy.</p>

    <h3>Autor</h3>
    <p>Jacek Kowalczyk 44921</p>
</body>
</html>