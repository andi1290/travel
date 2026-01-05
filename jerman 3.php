
<?php include "header.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>tiketku</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

  
    <div class="modal fade" id="bookingModal" tabindex="-1" role="dialog" aria-labelledby="bookingModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="bookingModalLabel">Form Pemesanan Tiket Pesawat</h4>
                </div>
                <form>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" placeholder="Masukkan email" required>
                        </div>
                        <div class="form-group">
                            <label for="notelp">Nomor Telepon</label>
                            <input type="tel" class="form-control" id="notelp" placeholder="Masukkan nomor telepon" required>
                        </div>
                        <div class="form-group">
                            <label for="checkin">Tanggal Keberangkatan</label>
                            <input type="date" class="form-control" id="checkin" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="kelas">Pilihan Kelas</label>
                            <select class="form-control" id="kelas" required>
                                <option value="" disabled selected>Pilih kelas penerbangan</option>
                                <option value="business">Business Class - Rp 5.000.000</option>
                                <option value="premium">Premium Class - Rp 4.400.000</option>
                                <option value="vvip">VVIP Class - Rp 3.900.000</option>
                                <option value="vip">VIP Class - Rp 2.000.000</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Jumlah Penumpang</label>
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="business_qty">Business</label>
                                    <select class="form-control" id="business_qty">
                                        <option>0</option>
                                        <option>1</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="premium_qty">Premium</label>
                                    <select class="form-control" id="premium_qty">
                                        <option>0</option>
                                        <option>1</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="vvip_qty">VVIP</label>
                                    <select class="form-control" id="vvip_qty">
                                        <option>0</option>
                                        <option>1</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="vip_qty">VIP</label>
                                    <select class="form-control" id="vip_qty">
                                        <option>0</option>
                                        <option>1</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" data-toggle="modal" data-target="#successModal" data-dismiss="modal">Pesan Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

  
    <div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="successModalLabel">Pesanan Berhasil</h4>
                </div>
                <div class="modal-body">
                    <p>Pesanan tiket pesawat Anda berhasil terkirim!</p>
                    <p>Kami telah mengirimkan detail pemesanan ke email Anda.</p>
                    <p><strong>Silahkan pesan hotel Anda di menu kami!</strong></p>
                </div>
                <div class="modal-footer">
                    <a href="pesan hotel.html" class="btn btn-primary">Pesan Hotel</a>
                    <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>


    <div class="container" style="background-color:rgba(241, 246, 247, 0.8); padding:20px; margin-top:20px; border-radius:5px;">
        <h2 class="text-center">Daftar Tiket Perjalanan liburan anda</h2>
        
        <div class="row">
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/jerman/jerman.1.jpg" alt="Candi Borobudur" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                             Cologne Cathedral 
                            <a href="https://maps.app.goo.gl/4v5xx4ainQreWV1A7?g_st=aw" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                        <P><B>Rp 18.000.000 PP</B></P> 
                        <P>sudah termasuk jalan jalan keliling kota dengan travel kami selama 3 hari, kami juga menyediakan hotel berbintang terdekat tempat wisata, tim travel kami akan menjemput anda di bandara dan mengantar anda ke hotel yang anda pesan lewat website kami </P>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                        <a href="pesan hotel.html" class="btn btn-primary btn-block">pesan hotel</a>
                    </div>
                </div>
            </div>

           
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/jerman/jerman.3.jpg" alt="Danau Toba" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                             Lindau 
                            <a href="https://maps.app.goo.gl/Mf7p83C4TA688YEdA?g_st=aw" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                        <P><B>Rp 16.500.000 PP</B></P>
                        <p>sudah termasuk pemandu wisata transportasi untuk jalan jalan selama 5 hari untuk pengalaman liburan anda dengan keluarga atau teman lebih bermakna, kami juga menyediakan hotel terdekat untuk bermalam anda, tim travel kami akan menjemput anda di bandara dan tim kami akan mengantar anda ke hotel yang anda pesan lewat website kami </P>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                        <a href="pesan hotel.html" class="btn btn-primary btn-block">pesan hotel</a>
                    </div>
                </div>
            </div>

            
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/jerman/jerman4.jpg" alt="Pantai Bali" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                            Rhine - Romantic River 
                            <a href="https://maps.app.goo.gl/oQf6diw2RJfiKiJU8?g_st=aw" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                        <P><B>Rp 20.000.000 PP</B></P> 
                            sudah termasuk pemandu wisata juga transportasi mobil keluarga dari kami untuk jalan jalan selama 5 hari tidak termasuk biaya bbm, tim travel kami akan menjemput anda di bandara dan mengantar anda ke hotel yang anda pesan lewat website kami</P>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                      <a href="pesan hotel.html" class="btn btn-primary btn-block">pesan hotel</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" style="margin-top:20px;">
           
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/jerman/jerman5.jpg" alt="Benteng Montjuic" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                               Heidelberg Old City 
                            <a href="https://maps.app.goo.gl/u4wPnzaCKP3p2PZ87?g_st=aw" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                        <P><B>Rp 2.500.000 PP</B></P>
                        <p>sudah termasuk biaya pemandu wisata dan juga transportasi mobil untuk jalan jalan tidak termasuk biaya bbm selama 5 hari, tim travel kami akan menjemput anda di bandara dan tim kami akan mengantar anda ke hotel yang anda pesan lewat website kami</P>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                    <a href="pesan hotel.html" class="btn btn-primary btn-block">pesan hotel</a>
                    </div>
                </div>
            </div>

           
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/jerman/jerman6.jpg" alt="Pantai Barcelonetta" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                            Kastil Neuschwanstein (Pegunungan Alpen Bavaria)
                            <a href="https://maps.app.goo.gl/qkgkV8RdpK9scdLdA?g_st=aw" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                        <P><B>Rp 21.790.000 PP</B></P>
                        <P> sudah termasuk pemandu wisata,transportasi untuk jalan jalan selama 4 hari, tim travel kami akan menjemput anda di bandara dan tim kami akan mengantar anda ke hotel yang anda pesan lewat website kami </P>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                    <a href="pesan hotel.html" class="btn btn-primary btn-block">pesan hotel</a>
                    </div>
                </div>
            </div>

           
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/jerman/jerman1.jpg" alt="Plaza Mayor" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>Holstentor 
                             
                            <a href="https://maps.app.goo.gl/VWQBkqccuEeFRabv5?g_st=aw" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                        <P><B>Rp 18.980.000 PP</B></P>
                        <P>sudah termasuk pemandu wisata dan transportai mobbil keluarga untuk jalan jaan selama 3 hari tidak termasuk biaya bbm, penjeputan oleh tim travel kami di bandara anda dan tim travel kami akan mengantar anda ke hotel yang anda pesan lewat website kami  </P>
                        <button class="btn btn-primary btn-block" data-toggle="modal" data-target="#bookingModal">Pesan Sekarang</button>
                    <a href="pesan hotel.html" class="btn btn-primary btn-block">pesan hotel</a>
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
                <img src="exxnzzi.jpg.jpg" width="200" height="250">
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
                <p>&copy;2025 EXXNZZIshpop. Semua Hak Dilindungi Undang-Undang.</p>
            </div>
        </div>
    </footer>

    <script src="bootstrap/js/jQuery.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
<?php include "footer.php"; ?>