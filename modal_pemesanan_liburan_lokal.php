 
 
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
                                <option value="business">Business Class - Rp 3.000.000</option>
                                <option value="premium">Premium Class - Rp 2.400.000</option>
                                <option value="vvip">VVIP Class - Rp 1.900.000</option>
                                <option value="vip">VIP Class - Rp 1.000.000</option>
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
</bpody>