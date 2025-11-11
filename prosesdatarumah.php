<?php

include 'koneksi.php';

$tiperumah = $_POST["tiperumah"];
$keterangan = $_POST["keterangan"];
$luasbangunan = $_POST["luasbangunan"];
$luastanah = $_POST["luastanah"];
$kamartidur = $_POST["kamartidur"];
$kamarmandi = $_POST["kamarmandi"];
$parkirmobil = $_POST["parkirmobil"];
$tipelantai = $_POST["tipelantai"];
$dayalistrik = $_POST["dayalistrik"];
$harga = $_POST["harga"];
$fullyfurnished = $_POST["fullyfurnished"];

mysqli_query($koneksi, "insert into rumah (tiperumah, keterangan, luasbangunan, luastanah, kamartidur, kamarmandi, parkirmobil, tipelantai, dayalistrik, harga, fullyfurnished) values ('$tiperumah', '$keterangan', $luasbangunan, $luastanah, $kamartidur, $kamarmandi, $parkirmobil, '$tipelantai', $dayalistrik, $harga, $fullyfurnished)");

header("location:index.php");

?>