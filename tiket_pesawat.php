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


    <!-- Modal Booking -->
   <body>
    <!-- Modal Pemesanan -->
    <!-- Modal Form Pemesanan -->
<div class="modal fade" id="bookingModal" tabindex="-1" role="dialog" aria-labelledby="bookingModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <form method="POST" action="proses_pemesanan_tiket.php">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" id="bookingModalLabel">Form Pemesanan tiket</h4>
                </div> 

                <div class="modal-body">
                    <div class="form-group">
                        <label>nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="form-group">
                        <label>email</label>
                        <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                    </div>

                    <div class="form-group">
                        <label>nomor Telepon</label>
                        <input type="tel" name="nomor_telepon" class="form-control" placeholder="Masukkan nomor telepon" required>
                    </div>

                    <div class="form-group">
                        <label>tanggal keberangkatan</label>
                        <input type="date" name="tanggal_keberangkatan" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>jumlah penumpang</label>
                        <select name="jumlah_penumpang" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <?php for($i=1; $i<=10; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?> penumpang</option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>tipe pesawat</label>
                        <select name="tipe_pesawat" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option >garuda</option>
                            <option >lion air</option>
                            <option >air asia</option>
                            <option >batik</option>
                        </select>
                    </div>

                      <div class="form-group">
                        <label>pilihan liburan lokal</label>
                        <select name="pilihan_liburan_lokal" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option >candi borobudur</option>
                            <option >pantai sanur</option>
                            <option >raja ampat</option>
                            <option >sabang</option>
                             <option >pantai kelingking</option>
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
                <p>Pesanan tiket Anda berhasil dikirim.</p>
                <p>Detail pemesanan akan dikirim ke email Anda.</p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary" data-dismiss="modal">OK</button>
            </div>

        </div>
    </div>
</div>

 <img src="media/awal/candi bali.jpg" 
         alt="Background Travel" 
         style="position:fixed; top:0; left:0; width:100%; height:100%; z-index:-1; opacity:0.8;">
          <div class="container" style="background-color:rgba(250, 247, 247, 0.7); padding:20px; margin-top:20px; border-radius:5px;">
  
    <div class="container" style="background-color:rgba(241, 246, 247, 0.8); padding:20px; margin-top:20px; border-radius:5px;">
        <h2 class="text-center">Daftar Tiket Perjalanan liburan anda</h2>
        
        <div class="row">
            <!-- Tiket 1 - Candi Borobudur -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/tiket pesawat/candi borobudur.jpg" alt="Candi Borobudur" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                            candi borobudur
                            <a href="https://maps.app.goo.gl/XvbqFi3ACD1cg6Nj7" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                        <P><B>Rp 10.000.000 PP</B></P> 
                        <P>sudah termasuk jalan jalan keliling kota dengan travel kami selama 5 hari, kami juga menyediakan hotel berbintang terdekat tempat wisata, tim travel kami akan menjemput anda di bandara dan mengantar anda ke hotel yang anda pesan lewat website kami </P>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                        <a href="pesan_hotel1.php" class="btn btn-primary btn-block">pesan hotel</a>
                    </div>
                </div>
            </div>

            <!-- Tiket 2 - Danau Toba -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/tiket pesawat/danau toba.jpg" alt="Danau Toba" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                            danau toba
                            <a href="https://maps.app.goo.gl/qiCS3zcVk2sEXSYJA?g_st=aw" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                        <P><B>Rp 9.000.000 PP</B></P>
                        <p>sudah termasuk pemandu wisata dan juga 3 jet ski 2 jam sehari untuk pengalaman liburan anda dengan keluarga atau teman lebih bermakna, kami juga menyediakan hotel terdekat untuk bermalam anda, tim travel kami aka menjemput anda di bandara dan tim kami akan mengantar anda ke hotel yang anda pesan lewat website kami </P>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                        <a href="pesan_hotel1.php" class="btn btn-primary btn-block">pesan hotel</a>
                    </div>
                </div>
            </div>

            <!-- Tiket 3 - Pantai Bali -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/tiket pesawat/pantai sanur.jpg" alt="Pantai Bali" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                            pantai sanur
                            <a href="https://maps.app.goo.gl/7q2BoMbnTjJPFG9TA?g_st=aw" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                        <P><B>Rp 8.000.000 PP</B></P> 
                            sudah termasuk pemandu wisata juga transportasi mobil dari kami untuk jalan jalan selama 3 hari tidak termasuk biaya bbm, tim travel kami akan menjemput anda di bandara dan mengantar anda ke hotel yang anda pesan lewat website kami</P>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                      <a href="pesan_hotel1.php" class="btn btn-primary btn-block">pesan hotel</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" style="margin-top:20px;">
            <!-- Tiket 4 - Benteng Montjuic -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/tiket pesawat/raja ampat.jpg" alt="Benteng Montjuic" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                            raja ampat
                            <a href="https://maps.app.goo.gl/sHAF2YmKwCFY17ew5?g_st=aw" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                        <P><B>Rp 10.000.000 PP</B></P>
                        <p>sudah termasuk biaya pemandu wisata lokal dan juga transportasi mobil untuk jalan jalan tidak termasuk biaya bbm selama 3 hari, tim travel kami akan menjemput anda di bandara dan tim kami akan mengantar anda ke hotel yang anda pesan lewat website kami</P>
                       <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                    <a href="pesan_hotel1.php" class="btn btn-primary btn-block">pesan hotel</a>
                    </div>
                </div>
            </div>

            <!-- Tiket 5 - Pantai Barcelonetta -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/tiket pesawat/sabang.jpg" alt="Pantai Barcelonetta" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                            sabang
                            <a href="https://goo.gl/maps/9Z8Y7X6W5V4U3T2S1" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                        <P><B>Rp 9.000.000 PP</B></P>
                        <P> sudah termasuk pemandu wisata,transportasi untuk jalan jalan selama 4 hari, tim travel kami akan menjemput anda di bandara dan tim kami akan mengatar anda ke hotel yang anda pesan lewat website kami </P>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                    <a href="pesan_hotel1.php" class="btn btn-primary btn-block">pesan hotel</a>
                    </div>
                </div>
            </div>

            <!-- Tiket 6 - Plaza Mayor -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/tiket pesawat/pantai kelingking.jpg" alt="Plaza Mayor" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                            pantai kelingking 
                            <a href="https://goo.gl/maps/2S3D4F5G6H7J8K9L0" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                        <P><B>Rp 14.000.000 PP</B></P>
                        <P>sudah termasuk pemandu wisata dan transportai mobbil keluarga untuk jalan jaan selama 3 hari tidak termasuk biaya bbm, penjeputan oleh tim travel kami di bandara anda dan tim travel kami akan mengantar anda ke hotel yang anda pesan lewat website kami  </P>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                         <a href="pesan_hotel1.php" class="btn btn-primary btn-block">pesan hotel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Banner Section -->
    <section class="banner" style="padding: 80px 0; background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); color: white; text-align: center; position: relative; overflow: hidden;">
        <div class="container">
            <h2 style="font-size: 2.5rem; margin-bottom: 20px;">Diskon Musim Panas Hingga 50%</h2>
            <p style="font-size: 1.2rem; margin-bottom: 30px; max-width: 700px; margin-left: auto; margin-right: auto;">Jangan lewatkan penjualan tiket pesawat dan hotel termurah kami di musim panas.</p>
            
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials" style="padding: 80px 0;">
        <div class="container">
            <h2 class="text-center" style="font-size: 2rem; margin-bottom: 2rem; position: relative;">logo perusahaan kami</h2>
            <div style="text-align: center;">
                <img src="media/awal/exxnzzi.jpg.jpg" width="200" height="250">
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
   

    <!-- Footer Section -->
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