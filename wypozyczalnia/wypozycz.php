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
    <title>Wypożycz</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Nowe Wypożyczenie</h1>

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
        $klient = $_POST['id_klient'];
        $egzemplarz = $_POST['id_egzemplarz'];
        $data = $_POST['data_wyp'];
        
        $stmt = mysqli_prepare($conn, "INSERT INTO wypozyczenie (id_klient, id_egzemplarz, data_wypozyczenia) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iis", $klient, $egzemplarz, $data);
        if (mysqli_stmt_execute($stmt)) echo "<p style='color:green;'>Zarejestrowano wypożyczenie!</p>";
        else echo "<p style='color:red;'>Błąd: " . mysqli_error($conn) . "</p>";
    }
    ?>

    <form method="post">
        <label>Klient:</label>
        <select name="id_klient">
            <?php
            $res = mysqli_query($conn, "SELECT * FROM klient");
            while($r = mysqli_fetch_assoc($res)) {
                echo "<option value='{$r['id_klient']}'>{$r['imie']} {$r['nazwisko']}</option>";
            }
            ?>
        </select>

        <label>Dostępny Egzemplarz (Gra - Platforma - Cena/dzień):</label>
        <select name="id_egzemplarz">
            <?php
            $sql = "SELECT e.id_egzemplarz, g.tytul, g.cena_dzienna, p.nazwa, e.nr_inwentarzowy 
                    FROM egzemplarz e
                    JOIN gra g ON e.id_gra = g.id_gra
                    JOIN platforma p ON e.id_platforma = p.id_platforma
                    WHERE e.id_egzemplarz NOT IN (SELECT id_egzemplarz FROM wypozyczenie WHERE data_zwrotu IS NULL)";
            
            $res = mysqli_query($conn, $sql);
            if (mysqli_num_rows($res) > 0) {
                while($r = mysqli_fetch_assoc($res)) {
                    echo "<option value='{$r['id_egzemplarz']}'>";
                    echo "{$r['tytul']} ({$r['nazwa']}) - {$r['cena_dzienna']} zł/dzień [{$r['nr_inwentarzowy']}]";
                    echo "</option>";
                }
            } else {
                echo "<option disabled>Brak dostępnych gier</option>";
            }
            ?>
        </select>

        <label>Data wypożyczenia:</label>
        <input type="date" name="data_wyp" value="<?php echo date('Y-m-d'); ?>">

        <input type="submit" value="Wypożycz">
    </form>
    <?php mysqli_close($conn); ?>
</body>
</html>