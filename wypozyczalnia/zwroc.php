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
    <title>Zwrot</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Dokonaj Zwrotu</h1>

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

    <?php
    $conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id_wyp = $_POST['id_wypozyczenie'];
        $data_zwrotu = $_POST['data_zwrotu'];

        $sql = "SELECT w.data_wypozyczenia, g.cena_dzienna 
                FROM wypozyczenie w
                JOIN egzemplarz e ON w.id_egzemplarz = e.id_egzemplarz
                JOIN gra g ON e.id_gra = g.id_gra
                WHERE w.id_wypozyczenie = $id_wyp";
        $res = mysqli_query($conn, $sql);
        $info = mysqli_fetch_assoc($res);

        $start = strtotime($info['data_wypozyczenia']);
        $koniec = strtotime($data_zwrotu);
        $dni = ceil(abs($koniec - $start) / 86400);
        if ($dni == 0) $dni = 1;
        $koszt = $dni * $info['cena_dzienna'];

        mysqli_query($conn, "UPDATE wypozyczenie SET data_zwrotu = '$data_zwrotu' WHERE id_wypozyczenie = $id_wyp");

        $sql_pay = "INSERT INTO platnosc (id_wypozyczenie, kwota, data_platnosci) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql_pay);
        mysqli_stmt_bind_param($stmt, "ids", $id_wyp, $koszt, $data_zwrotu);
        mysqli_stmt_execute($stmt);

        echo "<p>Zwrot pomyślny! Do zapłaty: <b>$koszt zł</b> (za $dni dni).</p>";
    }
    ?>

    <form method="post" action="">
        <label>Wybierz wypożyczenie (tylko niezwrócone):</label><br>
        <select name="id_wypozyczenie">
            <?php
            $sql = "SELECT w.id_wypozyczenie, k.nazwisko, g.tytul, w.data_wypozyczenia
                    FROM wypozyczenie w
                    JOIN klient k ON w.id_klient = k.id_klient
                    JOIN egzemplarz e ON w.id_egzemplarz = e.id_egzemplarz
                    JOIN gra g ON e.id_gra = g.id_gra
                    WHERE w.data_zwrotu IS NULL";
            $res = mysqli_query($conn, $sql);
            while($r = mysqli_fetch_assoc($res)) {
                echo "<option value='{$r['id_wypozyczenie']}'>{$r['nazwisko']} - {$r['tytul']} (od {$r['data_wypozyczenia']})</option>";
            }
            ?>
        </select>
        <br><br>
        <label>Data zwrotu:</label><br>
        <input type="date" name="data_zwrotu" value="<?php echo date('Y-m-d'); ?>"><br><br>
        <input type="submit" value="Zwróć i Oblicz">
    </form>
    <?php mysqli_close($conn); ?>
</body>
</html>