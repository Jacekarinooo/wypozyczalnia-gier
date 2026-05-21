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
    <title>Wyświetl Dane</title>
    <link rel="stylesheet" href="styl.css">
    <script src="theme.js"></script>
</head>
<body>
    <h1>Przegląd Bazy Danych</h1>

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
    if (!$conn) { die("Błąd połączenia: " . mysqli_connect_error()); }
    ?>

    <button class="accordion">👤 &nbsp;&nbsp;&nbsp; Lista Klientów</button>
    <div class="panel" id="panel-klienci">
        <table>
            <thead><tr><th>ID</th><th>Imię i Nazwisko</th><th>Email</th><th>Akcja</th></tr></thead>
            <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM klient");
            while($row = mysqli_fetch_assoc($res)) {
                echo "<tr>
                    <td>{$row['id_klient']}</td>
                    <td>{$row['imie']} {$row['nazwisko']}</td>
                    <td>{$row['email']}</td>
                    <td><a href='mod_klient.php?id={$row['id_klient']}'>Edytuj</a> <a href='kasuj_klient.php?id={$row['id_klient']}'>Usuń</a></td>
                </tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

    <button class="accordion">🎮 &nbsp;&nbsp;&nbsp; Katalog Gier</button>
    <div class="panel" id="panel-gry">
        <table>
            <thead><tr><th>ID</th><th>Tytuł</th><th>Wydawca</th><th>Cena/dzień</th><th>Akcja</th></tr></thead>
            <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM gra");
            while($row = mysqli_fetch_assoc($res)) {
                echo "<tr>
                    <td>{$row['id_gra']}</td>
                    <td>{$row['tytul']}</td>
                    <td>{$row['wydawca']}</td>
                    <td>{$row['cena_dzienna']} zł</td>
                    <td><a href='mod_gra.php?id={$row['id_gra']}'>Edytuj</a> <a href='kasuj_produkt.php?id={$row['id_gra']}'>Usuń</a></td>
                </tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

    <button class="accordion">🖥️ &nbsp;&nbsp;&nbsp; Obsługiwane Platformy</button>
    <div class="panel" id="panel-platformy">
        <table>
            <thead><tr><th>ID</th><th>Nazwa</th><th>Producent</th><th>Akcja</th></tr></thead>
            <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM platforma");
            while($row = mysqli_fetch_assoc($res)) {
                echo "<tr>
                    <td>{$row['id_platforma']}</td>
                    <td>{$row['nazwa']}</td>
                    <td>{$row['producent']}</td>
                    <td><a href='mod_platforma.php?id={$row['id_platforma']}'>Edytuj</a> <a href='kasuj_platforma.php?id={$row['id_platforma']}'>Usuń</a></td>
                </tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

    <button class="accordion">💿 &nbsp;&nbsp;&nbsp; Dostępne Egzemplarze</button>
    <div class="panel" id="panel-egzemplarze">
        <table>
            <thead><tr><th>Nr Inw.</th><th>Gra</th><th>Platforma</th><th>Producent Gry</th><th>Akcja</th></tr></thead>
            <tbody>
            <?php
            $sql = "SELECT e.id_egzemplarz, e.nr_inwentarzowy, g.tytul, g.wydawca, p.nazwa as platforma 
                    FROM egzemplarz e 
                    JOIN gra g ON e.id_gra = g.id_gra 
                    JOIN platforma p ON e.id_platforma = p.id_platforma";
            $res = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($res)) {
                echo "<tr>
                    <td>{$row['nr_inwentarzowy']}</td>
                    <td>{$row['tytul']}</td>
                    <td>{$row['platforma']}</td>
                    <td>{$row['wydawca']}</td>
                    <td><a href='mod_egzemplarz.php?id={$row['id_egzemplarz']}'>Edytuj</a> <a href='kasuj_egzemplarz.php?id={$row['id_egzemplarz']}'>Usuń</a></td>
                </tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

    <button class="accordion">💲 &nbsp;&nbsp;&nbsp; Aktualne Wypożyczenia</button>
    <div class="panel" id="panel-wypozyczenia">
        <table>
            <thead><tr><th>Klient</th><th>Gra (Nr Inw.)</th><th>Data Wypożyczenia</th></tr></thead>
            <tbody>
            <?php
            $sql = "SELECT k.nazwisko, g.tytul, e.nr_inwentarzowy, w.data_wypozyczenia 
                    FROM wypozyczenie w
                    JOIN klient k ON w.id_klient = k.id_klient
                    JOIN egzemplarz e ON w.id_egzemplarz = e.id_egzemplarz
                    JOIN gra g ON e.id_gra = g.id_gra
                    WHERE w.data_zwrotu IS NULL";
            $res = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($res)) {
                echo "<tr>
                    <td>{$row['nazwisko']}</td>
                    <td>{$row['tytul']} ({$row['nr_inwentarzowy']})</td>
                    <td>{$row['data_wypozyczenia']}</td>
                </tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

    <?php mysqli_close($conn); ?>

    <script>
        var acc = document.getElementsByClassName("accordion");

        for (var i = 0; i < acc.length; i++) {
            acc[i].addEventListener("click", function() {
                this.classList.toggle("active");
                var panel = this.nextElementSibling;
                if (panel.classList.contains("open")) {
                    panel.classList.remove("open");
                } else {
                    panel.classList.add("open");
                }
            });
        }
    </script>
</body>
</html>