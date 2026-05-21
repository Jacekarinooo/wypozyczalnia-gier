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
    <title>Struktura Bazy</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Struktura Bazy Danych</h1>

    <hr>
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
    <hr>

    <h3>Opis tabel:</h3>

    <ul>
        <li><b>klient</b> - dane osobowe wypożyczających.</li>
        <li><b>gra</b> - katalog dostępnych tytułów i ich ceny dzienne.</li>
        <li><b>platforma</b> - rodzaje konsol (PC, PS4, Xbox).</li>
        <li><b>egzemplarz</b> - konkretne fizyczne kopie gier (z numerem inwentarzowym).</li>
        <li><b>wypozyczenie</b> - łączy klienta z egzemplarzem, zawiera daty.</li>
        <li><b>platnosc</b> - informacja o uiszczonej opłacie za zwrot.</li>
    </ul>

    <div class="diagram-box">
        <img src="diagram.png" alt="Schemat bazy danych">
    </div>

    <h3>Baza danych zawiera również tabelę "users" do zarządzania dostępem użytkowników do funkcji strony.</h3>

</body>
</html>