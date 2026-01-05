<?php
session_start();

// Cek login

include "koneksi.php";

// Tangkap data dari form
$id_pemesanan    = $_POST['id_pemesanan'];
$nama_lengkap           = $_POST['nama_lengkap'];
$email   = $_POST['email'];
$nomor_telepon    = $_POST['nomor_telepon'];
$tanggal_keberangkatan = $_POST['tanggal_keberangkatan'];
$jenis_pesawat    = $_POST['jenis_pesawat'];
$jumlah_penumpang    = $_POST['jumlah_penumpang'];
$alamat    = $_POST['alamat'];
$pilihan_liburan    = $_POST['pilihan_liburan'];

// Query simpan data
$simpan = $koneksi->query("
    INSERT INTO data_pemesanan_spanyol
    (id_pemesanan, nama_lengkap, email, nomor_telepon, tanggal_keberangkatan, jenis_pesawat, jumlah_penumpang, alamat, pilihan_liburan)
    VALUES 
    ('$id_pemesanan','$nama_lengkap', '$email', '$nomor_telepon', '$tanggal_keberangkatan', '$jenis_pesawat','$jumlah_penumpang','$alamat','$pilihan_liburan')
");

// Cek berhasil / gagal
if ($simpan) {
    header("location:../spanyol_1.php?status=berhasil");
} else {
    echo "Gagal menyimpan data: " . $koneksi->error;
}
?>
