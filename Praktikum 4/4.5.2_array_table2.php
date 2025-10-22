<?php
$kategoribuku = ["Web", "Database", "Desain"];

echo "<strong>Daftar Kategori Buku: </strong><br>";

for ($i=0; $i < sizeof($kategoribuku); $i++) {
    echo "Nama Buku ke-$i: " . $kategoribuku[$i] . "<br>";
}
?>