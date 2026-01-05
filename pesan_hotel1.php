<?php 
include "header.php"; 
?>
<?php if (isset($_GET['status']) && $_GET['status'] == 'berhasil'): ?>
<script>
$(document).ready(function(){
    $('#successModal').modal('show');
});
</script>
<?php endif; ?>


<body>
    <!-- Modal Pemesanan -->
    <!-- Modal Form Pemesanan -->
<div class="modal fade" id="bookingModal" tabindex="-1" role="dialog" aria-labelledby="bookingModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <form method="POST" action="proses_pemesanan.php">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" id="bookingModalLabel">Form Pemesanan Hotel</h4>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                    </div>

                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="tel" name="nomor_telepon" class="form-control" placeholder="Masukkan nomor telepon" required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Check-in</label>
                        <input type="date" name="tanggal_checkin" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Jumlah Malam</label>
                        <select name="jumlah_malam" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <?php for($i=1; $i<=10; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?> malam</option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jumlah Kamar</label>
                        <select name="jumlah_kamar" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="1">1 Kamar</option>
                            <option value="2">2 Kamar</option>
                            <option value="3">3 Kamar</option>
                            <option value="4">4 Kamar</option>
                        </select>
                    </div>
                </div>

                  <div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
    <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
</div>
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<!-- Modal Sukses -->
<div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="successModalLabel">Pesanan Berhasil</h4>
            </div>

            <div class="modal-body">
                <p>Pesanan hotel Anda berhasil dikirim.</p>
                <p>Detail pemesanan akan dikirim ke email Anda.</p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary" data-dismiss="modal">OK</button>
            </div>

        </div>
    </div>
</div>


    <img src="media/awal/gambarku3.jpg" 
         alt="Background Travel" 
         style="position:fixed; top:0; left:0; width:100%; height:100%; z-index:-1; opacity:0.8;">

    <div class="container" style="background-color:rgba(255, 255, 255, 0.8); padding:20px; margin-top:20px; border-radius:5px;">
        <h2 class="text-center">pesan hotel untuk bermalam anda</h2>
        
        <div class="row">
            <!-- Hotel 1 -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/pesan hotel/hotel.jpg" alt="Hotel 1" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>exxnzzi hotel</h3>
                        <p><B>Rp 1.500.000/permalam free wifi sudah termasuk makan malam</B></p>
                        <p>hotel bintang 2</p>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                    </div>
                </div>
            </div>

            <!-- Hotel 2 -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/pesan hotel/hotel2.jpg" alt="Hotel 2" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>exxnzzi hotel</h3>
                        <p><strong>Rp 1.200.000/malam free wifi sudah termasuk makan malam</strong></p>
                        <p>hotel bintang 2</p>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                    </div>
                </div>
            </div>

            <!-- Hotel 3 -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/pesan hotel/hotel4.jpg" alt="Hotel 3" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>exxnzzi hotel</h3>
                        <p><strong>Rp 1.800.000/malam free wifi sudah termasuk makan malam</strong></p>
                        <p>hotel bintang 2</p>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" style="margin-top:20px;">
            <!-- Hotel 4 -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/pesan hotel/hotel6.jpg" alt="Hotel 4" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>exxnzzi hotel</h3>
                        <p><strong>Rp 1.600.000/malam free wifi suadh termasuk makan malam</strong></p>
                        <p>hotel bintang 2</p>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                    </div>
                </div>
            </div>

            <!-- Hotel 5 -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/pesan hotel/hotel7.jpg" alt="Hotel 5" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>exxnzzi hotel</h3>
                        <p><strong>Rp 12.500.000/malam free wifi sudah termasuk makan malam</strong></p>
                        <p>hotel bintang 5</p>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                    </div>
                </div>
            </div>

            <!-- Hotel 6 -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/pesan hotel/hotel3.jpg" alt="Hotel 6" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>exxnzzi hotel</h3>
                        <p><strong>Rp 12.600.000/malam free wifi sudah termasuk makan malam </strong></p>
                        <p>hotel bintang 5</p>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

     <section class="banner" style="padding: 80px 0; background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); color: white; text-align: center; position: relative; overflow: hidden;">
        <div class="container">
            <h2 style="font-size: 2.5rem; margin-bottom: 20px;">Diskon Musim Panas Hingga 50%</h2>
            <p style="font-size: 1.2rem; margin-bottom: 30px; max-width: 700px; margin-left: auto; margin-right: auto;">Jangan lewatkan penjualan tiket pesawat dan hotel termurah kami di musim panas.</p>
            
        </div>
    </section>

    
    <section class="testimonials" style="padding: 80px 0;">
        <div class="container">
            <h2 class="text-center" style="font-size: 2rem; margin-bottom: 2rem; position: relative;">logo perusahaan kami</h2>
            <div style="text-align: center;">
                <img src="media/awal/exxnzzi.jpg.jpg" width="200" height="250">
            </div>
        </div>
    </section>

   
   

  
    <footer style="background-color: #1f2937; color: white; padding: 60px 0 20px;">
        <div class="container">
            <div class="row" style="margin-bottom: 40px;">
                <div class="col-md-3">
                    <a href="index.html" style="font-size: 1.8rem; font-weight: 700; color: #2563eb; display: flex; align-items: center;">
                        <span style="color: white;">Tiketku</span>
                    </a>
                    <p style="color: #d1d5db; margin-top: 20px;">Pusat penjualan tiket pesawat dan hotel dengan aman dan mendapatkan pasilitas terjamin.</p>
                    <div style="display: flex; gap: 15px; margin-top: 20px;">
                        <a href="https://www.facebook.com/share/19NYjTGwTd/" style="width: 40px; height: 40px; border-radius: 50%; background-color: #374151; display: flex; align-items: center; justify-content: center;"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://x.com/AndiAnd79755511?s=08" style="width: 40px; height: 40px; border-radius: 50%; background-color: #374151; display: flex; align-items: center; justify-content: center;"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.instagram.com/exxnzzi?igsh=MTZ4YmpzYTZ4aTc5Yg==" style="width: 40px; height: 40px; border-radius: 50%; background-color: #374151; display: flex; align-items: center; justify-content: center;"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="width: 40px; height: 40px; border-radius: 50%; background-color: #374151; display: flex; align-items: center; justify-content: center;"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
                <div class="col-md-3">
                    <h3 style="font-size: 1.2rem; margin-bottom: 20px; position: relative; padding-bottom: 10px; border-bottom: 2px solid #2563eb;">Tautan Cepat</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 10px;"><a href="https://maps.app.goo.gl/XvbqFi3ACD1cg6Nj7?g_st=aw" style="color: #d1d5db;">alamat perusahaan</a></li>
                        <li style="margin-bottom: 10px;"><a href="https://wa.me/qr/SVWC2LN4SRPXA1" style="color: #d1d5db;">whatsAPP</a></li>
                    </ul>
                </div>
              <div class="col-md-3">
    <h3 style="font-size: 1.2rem; margin-bottom: 20px; position: relative; padding-bottom: 10px; border-bottom: 2px solid #2563eb;">metode pembayaran</h3>
    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
        <img src="media/metode pembayaran/dana.jpg" alt="DANA" style="width: 60px; height: 30px; object-fit: contain;">
        <img src="media/metode pembayaran/shope pay.png" alt="Shopee Pay" style="width: 60px; height: 30px; object-fit: contain;">
        <img src="media/metode pembayaran/bca mobile.jpg" alt="BRI" style="width: 60px; height: 30px; object-fit: contain;">
        <img src="media/metode pembayaran/gopay.png" alt="QRIS" style="width: 60px; height: 30px; object-fit: contain;">
        <img src="media/metode pembayaran/payment.png" alt="E-Wallet" style="width: 60px; height: 30px; object-fit: contain;">
    </div>
</div>
                <div class="col-md-3">
                    <h3 style="font-size: 1.2rem; margin-bottom: 20px; position: relative; padding-bottom: 10px; border-bottom: 2px solid #2563eb;">Contact Us</h3>
                    <div>
                        <p style="color: #d1d5db; margin-bottom: 15px; display: flex; align-items: flex-start; gap: 10px;"><i class="fas fa-map-marker-alt"></i>sumatera utara, kabupaten langkat kec.padang tualang desa kwala pesilam</p>
                        <p style="color: #d1d5db; margin-bottom: 15px; display: flex; align-items: flex-start; gap: 10px;"><i class="fas fa-phone-alt"></i> +62 81360337759</p>
                        <p style="color: #d1d5db; margin-bottom: 15px; display: flex; align-items: flex-start; gap: 10px;"><i class="fas fa-envelope"></i> info@EXXNZZItiketku.com</p>
                       
                    </div>
                </div>
            </div>
            <div class="text-center" style="padding-top: 20px; border-top: 1px solid #374151; color: #9ca3af; font-size: 0.9rem;">
                <p>&copy;2025 EXXNZZItravel. Semua Hak Dilindungi Undang-Undang.</p>
            </div>
        </div>
    </footer>

      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>

</body>
</html>
<?php include "footer.php"; ?>