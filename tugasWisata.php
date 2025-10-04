<?php
function curl($url){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $output = curl_exec($ch);
    curl_close($ch);
    return $output;
}

// Ambil data dari getWisata.php
$send = curl("http://localhost/Rekayasa%20Web/pertemuan2/getWisata.php");

// Decode JSON ke array asosiatif
$data = json_decode($send, true);

if (!empty($data)) {
    echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse:collapse; font-family:Arial;'>";
    echo "<tr style='background-color:#f2f2f2; font-weight:bold; text-align:center;'>
            <td>KOTA</td>
            <td>LANDMARK</td>
            <td>TARIF</td>
          </tr>";

    foreach ($data as $row) {
        echo "<tr>
                <td>" . htmlspecialchars($row['kota']) . "</td>
                <td>" . htmlspecialchars($row['landmark']) . "</td>
                <td>" . htmlspecialchars($row['tarif']) . "</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>Tidak ada data ditemukan atau gagal memuat data.</p>";
}
?>
