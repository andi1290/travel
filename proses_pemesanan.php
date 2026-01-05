<?php
session_start();

// Cek login

include "koneksi.php";

// Tangkap data dari form
$id_pemesanan    = $_POST['id_pemesanan'];
$nama_lengkap    = $_POST['nama_lengkap'];
$email           = $_POST['email'];
$nomor_telepon   = $_POST['nomor_telepon'];
$tanggal_checkin = $_POST['tanggal_checkin'];
$jumlah_malam    = $_POST['jumlah_malam'];
$jumlah_kamar    = $_POST['jumlah_kamar'];

// Query simpan data
$simpan = $koneksi->query("
    INSERT INTO pemesanan_hotel 
    (id_pemesanan, nama_lengkap, email, nomor_telepon, tanggal_checkin, jumlah_malam, jumlah_kamar)
    VALUES 
    ('$id_pemesanan','$nama_lengkap', '$email', '$nomor_telepon', '$tanggal_checkin', '$jumlah_malam', '$jumlah_kamar')
");

// Cek berhasil / gagal
if ($simpan) {
    header("location:../pesan_hotel1.php?status=berhasil");
} else {
    echo "Gagal menyimpan data: " . $koneksi->error;
}
?>
