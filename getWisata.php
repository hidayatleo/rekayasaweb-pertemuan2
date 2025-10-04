<?php
// Koneksi ke database (password dikosongkan jika default XAMPP)
$connect = mysqli_connect("localhost", "root", "", "json");

// Cek koneksi
if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Query ambil data dari tabel wisata
$sql = "SELECT * FROM wisata";
$result = mysqli_query($connect, $sql);

// Cek apakah query berhasil
if (!$result) {
    die("Query gagal: " . mysqli_error($connect));
}

// Simpan hasil ke array
$json_array = array();
while ($row = mysqli_fetch_assoc($result)) {
    $json_array[] = $row;
}

// Tampilkan hasil dalam format JSON
header('Content-Type: application/json');
echo json_encode($json_array, JSON_PRETTY_PRINT);

// Tutup koneksi
mysqli_close($connect);
?>
