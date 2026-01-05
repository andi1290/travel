

<body>
<div class="modal fade" id="bookingModal" tabindex="-1" role="dialog" aria-labelledby="bookingModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="bookingModalLabel">Form Pemesanan Hotel</h4>
                </div>
                <form>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" placeholder="Masukkan nama lengkap">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" placeholder="Masukkan email">
                        </div>
                        <div class="form-group">
                            <label for="notelp">Nomor Telepon</label>
                            <input type="tel" class="form-control" id="notelp" placeholder="Masukkan nomor telepon">
                        </div>
                        <div class="form-group">
                            <label for="checkin">Tanggal Check-in</label>
                            <input type="date" class="form-control" id="checkin">
                        </div>
                        <div class="form-group">
                            <label for="malam">Jumlah Malam</label>
                            <select class="form-control" id="malam">
                                <option>0</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                                <option>6</option>
                                <option>7</option>
                                <option>8</option>
                                <option>9</option>
                                <option>10</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="kamar">Jumlah Kamar</label>
                            <select class="form-control" id="kamar">
                                <option>0</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                            </select>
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

    <!-- Modal Pesanan Berhasil -->
    <div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="successModalLabel">Pesanan Berhasil</h4>
                </div>
                <div class="modal-body">
                    <p>Pesanan hotel anda berhasil terkirim!</p>
                    <p>Kami telah mengirimkan detail pemesanan ke email Anda.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
</body>