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
    <title>Wprowadzanie Danych</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Wprowadzanie Danych</h1>

    <hr>
    <nav>
        <a href="index.php">Strona Główna</a> |
        <a href="wypozycz.php">Wypożycz</a> |
        <a href="zwroc.php">Zwróć</a> |
        <a href="wyswietl.php">Wyświetl dane</a> |
        <a href="wprowadz.php">Wprowadź dane</a> |
        <a href="baza.php">Struktura bazy</a> |
        <a href="raport.php">Raport</a>
        <a href="logout.php" style="color: #ef4444;">Wyloguj</a>
    </nav>
    <hr>

    <div class="dashboard-menu">
        
        <a href="wprowadz_klient.php" class="dashboard-card">
            <span>👤</span>
            <h3>Klient</h3>
            <p>Dodaj nowego klienta</p>
        </a>

        <a href="wprowadz_produkt.php" class="dashboard-card">
            <span>🎮</span>
            <h3>Gra</h3>
            <p>Dodaj nowy produkt</p>
        </a>

        <a href="wprowadz_platforma.php" class="dashboard-card">
            <span>🖥️</span>
            <h3>Platforma</h3>
            <p>Dodaj nową konsolę</p>
        </a>

        <a href="wprowadz_egzemplarz.php" class="dashboard-card">
            <span>💿</span>
            <h3>Egzemplarz</h3>
            <p>Dodaj nową kopię gry</p>
        </a>

    </div>

</body>
</html>