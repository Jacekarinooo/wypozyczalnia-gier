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
    <title>Raport</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Raport Wypożyczeń</h1>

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

    <form method="get" action="">
        Od dnia: <input type="date" name="od" value="2025-01-01">
        Do dnia: <input type="date" name="do" value="<?php echo date('Y-m-d'); ?>">
        <input type="submit" value="Generuj Raport">
    </form>

    <?php
    if (isset($_GET['od'])) {
        $conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");
        $od = $_GET['od'];
        $do = $_GET['do'];

        echo "<h3>Wyniki od $od do $do</h3>";

        $sql = "SELECT k.imie, k.nazwisko, SUM(p.kwota) as suma
                FROM platnosc p
                JOIN wypozyczenie w ON p.id_wypozyczenie = w.id_wypozyczenie
                JOIN klient k ON w.id_klient = k.id_klient
                WHERE p.data_platnosci BETWEEN '$od' AND '$do'
                GROUP BY k.id_klient";
        
        $res = mysqli_query($conn, $sql);
        $total = 0;

        echo "<table><tr><th>Klient</th><th>Suma wpłat</th></tr>";
        while($row = mysqli_fetch_assoc($res)) {
            echo "<tr><td>{$row['imie']} {$row['nazwisko']}</td><td>{$row['suma']} zł</td></tr>";
            $total += $row['suma'];
        }
        echo "<tr><th>RAZEM</th><th>$total zł</th></tr></table>";
        
        mysqli_close($conn);
    }
    ?>
</body>
</html>