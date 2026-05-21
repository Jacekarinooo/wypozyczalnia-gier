<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>

<?php
$conn = mysqli_connect("localhost", "root", "", "wypozyczalnia");
if (!$conn) { die("Błąd połączenia: " . mysqli_connect_error()); }

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM egzemplarz WHERE id_egzemplarz = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: wyswietl.php");
        exit();
    } else {
        echo "Nie można usunąć egzemplarza (prawdopodobnie jest właśnie wypożyczony). <br>";
        echo "<a href='wyswietl.php'>Wróć</a>";
    }
}
mysqli_close($conn);
?>