<?php

$buku = [
    ["judul"=>"Pemrograman Backend dengan PHP", "penulis"=>"Gede Herdian", "tahun"=>2026, "tersedia"=>true],
    ["judul"=>"Belajar REST API Sederhana", "penulis"=>"Setiawan", "tahun"=>2025, "tersedia"=>false]
];

$json_result = json_encode($buku);
echo $json_result;

$json = '[{"judul":"Pemrograman Backend dengan PHP","penulis":"Gede Herdian","tahun":2026,"tersedia":true},{"judul":"Belajar REST API Sederhana","penulis":"Setiawan","tahun":2025,"tersedia":false}]';
$data = json_decode($json, true);     

echo $data[0]["judul"];              
echo "<br>";
echo $data[1]["judul"];  
?>
