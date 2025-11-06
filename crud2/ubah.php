<?php

include 'koneksi.php';

$kode = $_POST['kode'];
$nama = $_POST['nama'];
$nim = $_POST['nim'];
$jurusan = $_POST['jurusan'];
$alamat = $_POST['alamat'];

mysqli_query($koneksi, "update mahasiswa set kode_mahasiswa='$kode', nama_mahasiswa='$nama', NIM='$nim', JURUSAN='$jurusan', ALAMAT='$alamat'");

header('location:index.php');

?>