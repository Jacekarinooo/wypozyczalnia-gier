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
    <title>Edycja Klienta</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Edycja Klienta</h1>
    <nav><a href="wyswietl.php">Powrót</a></nav>

    <?php
    $conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");
    if (!$conn) { die("Błąd połączenia: " . mysqli_connect_error()); }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['id'];
        $imie = $_POST['imie'];
        $nazwisko = $_POST['nazwisko'];
        $email = $_POST['email'];
        $telefon = $_POST['telefon'];

        $sql = "UPDATE klient SET imie=?, nazwisko=?, email=?, telefon=? WHERE id_klient=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssi", $imie, $nazwisko, $email, $telefon, $id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<p style='color:green'>Zaktualizowano dane klienta!</p>";
        } else {
            echo "<p style='color:red'>Błąd: " . mysqli_error($conn) . "</p>";
        }
    }

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $stmt = mysqli_prepare($conn, "SELECT * FROM klient WHERE id_klient = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
    }
    ?>

    <?php if(isset($row)): ?>
    <form method="post">
        <input type="hidden" name="id" value="<?=$row['id_klient']?>">
        
        <label>Imię:</label>
        <input type="text" name="imie" value="<?=$row['imie']?>" required>
        
        <label>Nazwisko:</label>
        <input type="text" name="nazwisko" value="<?=$row['nazwisko']?>" required>
        
        <label>Email:</label>
        <input type="email" name="email" value="<?=$row['email']?>">
        
        <label>Telefon:</label>
        <input type="text" name="telefon" value="<?=$row['telefon']?>">
        
        <input type="submit" value="Zapisz Zmiany">
    </form>
    <?php else: ?>
        <p>Nie wybrano klienta do edycji.</p>
    <?php endif; ?>

    <?php mysqli_close($conn); ?>
</body>
</html>