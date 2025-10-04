<?php
function curl($url){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // perbaikan di sini
    $output = curl_exec($ch); // jalankan CURL dulu
    curl_close($ch); // baru ditutup setelahnya
    return $output;
}

// alamat localhost untuk file getWisata.php
$send = curl("http://localhost/Rekayasa%20Web/pertemuan2/getWisata.php");

// mengubah JSON menjadi array
$data = json_decode($send, true);

// tampilkan data
if (!empty($data)) {
    foreach($data as $row){
        echo "ID Wisata: " . htmlspecialchars($row["id_wisata"]) . "<br/>";
        echo "Kota: " . htmlspecialchars($row["kota"]) . "<br/>";
        echo "Landmark: " . htmlspecialchars($row["landmark"]) . "<br/>";
        echo "Tarif: " . htmlspecialchars($row["tarif"]) . "<br/><br/>";
    }
} else {
    echo "Tidak ada data atau gagal mengambil data dari server.";
}
?>
