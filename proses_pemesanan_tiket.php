<?php
session_start();

// Cek login

include "koneksi.php";

// Tangkap data dari form
$id_pemesanan    = $_POST['id_pemesanan'];
$nama_lengkap    = $_POST['nama_lengkap'];
$email           = $_POST['email'];
$nomor_telepon   = $_POST['nomor_telepon'];
$tanggal_keberangkatan = $_POST['tanggal_keberangkatan'];
$jumlah_penumpang    = $_POST['jumlah_penumpang'];
$tipe_pesawat    = $_POST['tipe_pesawat'];
$pilihan_liburan_lokal    = $_POST['pilihan_liburan_lokal'];

// Query simpan data
$simpan = $koneksi->query("
    INSERT INTO liburan 
    (id_pemesanan, nama_lengkap, email, nomor_telepon, tanggal_keberangkatan, jumlah_penumpang, tipe_pesawat, pilihan_liburan_lokal)
    VALUES 
    ('$id_pemesanan','$nama_lengkap', '$email', '$nomor_telepon', '$tanggal_keberangkatan', '$jumlah_penumpang', '$tipe_pesawat','$pilihan_liburan_lokal')
");

// Cek berhasil / gagal
if ($simpan) {
    header("location:../tiket_pesawat.php?status=berhasil");
} else {
    echo "Gagal menyimpan data: " . $koneksi->error;
}
?>
