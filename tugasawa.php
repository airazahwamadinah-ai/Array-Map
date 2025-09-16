<?php
$nama  = $_POST["nama"];
$umur  = $_POST["umur"];
$kelas = $_POST["kelas"];

$data = [
    [
        "id"    => 1,
        "nama"  => $nama[0],
        "umur"  => $umur[0],
        "kelas" => $kelas[0]
    ],
    [
        "id"    => 2,
        "nama"  => $nama[1],
        "umur"  => $umur[1],
        "kelas" => $kelas[1]
    ],
    [
        "id"    => 3,
        "nama"  => $nama[2],
        "umur"  => $umur[2],
        "kelas" => $kelas[2]
    ]
];

echo "<b>Data 1</b><br>";
echo "Nama: " . $nama[0] . "<br>";
echo "Umur: " . $umur[0] . "<br>";
echo "Kelas: " . $kelas[0] . "<br><br>";

echo "<b>Data 2</b><br>";
echo "Nama: " . $nama[1] . "<br>";
echo "Umur: " . $umur[1] . "<br>";
echo "Kelas: " . $kelas[1] . "<br><br>";

echo "<b>Data 3</b><br>";
echo "Nama: " . $nama[2] . "<br>";
echo "Umur: " . $umur[2] . "<br>";
echo "Kelas: " . $kelas[2] . "<br><br>";

?>
