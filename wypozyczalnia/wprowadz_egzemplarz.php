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
    <title>Dodaj Egzemplarz</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Rejestracja Nowego Egzemplarza</h1>
    <nav><a href="wprowadz.php">Powrót</a></nav>

    <?php
    $conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id_gra = $_POST['id_gra'];
        $id_platforma = $_POST['id_platforma'];
        $nr_inwentarzowy = $_POST['nr_inwentarzowy'];

        $check = mysqli_query($conn, "SELECT * FROM egzemplarz WHERE nr_inwentarzowy = '$nr_inwentarzowy'");
        if(mysqli_num_rows($check) > 0) {
            echo "<p style='color:red;'>Błąd: Ten numer inwentarzowy już istnieje!</p>";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO egzemplarz (id_gra, id_platforma, nr_inwentarzowy) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "iis", $id_gra, $id_platforma, $nr_inwentarzowy);
            if (mysqli_stmt_execute($stmt)) echo "<p style='color:green;'>Dodano egzemplarz do bazy!</p>";
            else echo "<p style='color:red;'>Błąd: " . mysqli_error($conn) . "</p>";
        }
    }
    ?>

    <form method="post">
        <label>Wybierz grę (Tytuł):</label>
        <select name="id_gra" required>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM gra ORDER BY tytul");
            while($r = mysqli_fetch_assoc($res)) {
                echo "<option value='{$r['id_gra']}'>{$r['tytul']} (Wyd: {$r['wydawca']})</option>";
            }
            ?>
        </select>
        
        <label>Wybierz platformę:</label>
        <select name="id_platforma" required>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM platforma ORDER BY nazwa");
            while($r = mysqli_fetch_assoc($res)) {
                echo "<option value='{$r['id_platforma']}'>{$r['nazwa']}</option>";
            }
            ?>
        </select>

        <label>Numer inwentarzowy (unikalny kod na pudełku):</label>
        <input type="text" name="nr_inwentarzowy" placeholder="np. AB/123" required>

        <input type="submit" value="Dodaj Egzemplarz">
    </form>
    <?php mysqli_close($conn); ?>
</body>
</html>