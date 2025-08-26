<h3>Hitung Luas Persegi</h3>
<form method="get">
    <input type="text" name="sisi1" placeholder="sisi 1"><br>
    <input type="text" name="sisi2" placeholder="sisi 2"><br>
    <button>Hitung</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['sisi1']) && isset($_GET['sisi2'])) {
    $angka1 = $_GET['sisi1'];
    $angka2 = $_GET['sisi2'];

    // perkalian
    $hasil = $angka1 * $angka2;
    echo "Hasil luas persegi adalah $hasil";
}
?>