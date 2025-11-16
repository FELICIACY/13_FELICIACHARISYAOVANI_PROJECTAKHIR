<?php
include 'koneksi.php';

$id_rumah = $_GET['id'];

mysqli_query($koneksi, "delete from rumah where id_rumah='$id_rumah'");

header("location:index.php");