<div class="container-fluid">
    <h2 class="mb-4">Pengaturan Pembayaran QRIS</h2>
    
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <div class="row">
        <!-- Card Preview QRIS -->
        <div class="col-md-5">
            <div class="card shadow mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Preview QRIS Saat Ini</h6>
                </div>
                <div class="card-body text-center">
                    <?php if ($qris_settings && $qris_settings['qris_image']): ?>
                        <img src="<?php echo base_url('assets/img/qris/').html_escape($qris_settings['qris_image']); ?>" 
                             alt="QRIS Code" 
                             class="img-fluid"
                             style="max-width: 300px; border: 2px solid #ddd; border-radius: 10px; padding: 10px;">
                        <p class="mt-3 text-muted">
                            <small>File: <?php echo $qris_settings['qris_image']; ?></small>
                        </p>
                        <p class="text-muted">
                            <small>Terakhir diupdate: <?php echo date('d/m/Y H:i', strtotime($qris_settings['updated_at'])); ?></small>
                        </p>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> QRIS belum diupload
                        </div>
                        <img src="https://via.placeholder.com/300x300?text=QRIS+Belum+Ada" 
                             alt="No QRIS" 
                             class="img-fluid"
                             style="max-width: 300px; opacity: 0.3;">
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Form Upload QRIS -->
        <div class="col-md-7">
            <div class="card shadow mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-upload"></i> Upload / Update QRIS
                    </h6>
                </div>
                <div class="card-body">
                    <?php echo form_open_multipart('admin/update_qris'); ?>
                    
                    <div class="form-group">
                        <label class="font-weight-bold">
                            <i class="fas fa-qrcode"></i> File Gambar QRIS
                        </label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="qris_image" name="qris_image" required accept="image/*">
                            <label class="custom-file-label" for="qris_image">Pilih file gambar...</label>
                        </div>
                        <small class="form-text text-muted">
                            Format: JPG, PNG, JPEG | Maksimal: 2MB | Rekomendasi: 500x500px
                        </small>
                    </div>

                    <div class="alert alert-info">
                        <strong><i class="fas fa-info-circle"></i> Informasi:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Upload gambar QR Code dari aplikasi merchant Anda (GoPay, OVO, DANA, dll)</li>
                            <li>Pastikan QR Code jelas dan mudah di-scan</li>
                            <li>Gambar ini akan ditampilkan kepada pelanggan saat memilih metode pembayaran QRIS</li>
                        </ul>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-cakyu btn-lg btn-block">
                            <i class="fas fa-save"></i> <?php echo ($qris_settings && $qris_settings['qris_image']) ? 'Update QRIS' : 'Upload QRIS'; ?>
                        </button>
                    </div>

                    <?php echo form_close(); ?>

                    <?php if ($qris_settings && $qris_settings['qris_image']): ?>
                    <hr>
                    <div class="text-center">
                        <a href="<?php echo site_url('admin/delete_qris'); ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Yakin ingin menghapus QRIS? Pelanggan tidak akan bisa bayar via QRIS!');">
                            <i class=""></i> Hapus QRIS
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Info Card -->
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-lightbulb"></i> Tips Mendapatkan QR Code QRIS
                    </h6>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold">Untuk GoPay Merchant:</h6>
                    <ol class="small">
                        <li>Buka aplikasi GoBiz/GoPayMerchant</li>
                        <li>Pilih menu "QRIS"</li>
                        <li>Screenshot atau download QR Code</li>
                        <li>Upload di form di atas</li>
                    </ol>

                    <h6 class="font-weight-bold mt-3">Untuk OVO/DANA/ShopeePay:</h6>
                    <ol class="small">
                        <li>Daftarkan sebagai merchant di aplikasi masing-masing</li>
                        <li>Akses menu "Terima Pembayaran" atau "QRIS"</li>
                        <li>Download atau screenshot QR Code</li>
                        <li>Upload di form di atas</li>
                    </ol>

                    <div class="alert alert-warning mt-3 mb-0">
                        <small><strong>Catatan:</strong> Semua e-wallet modern mendukung QRIS, jadi cukup 1 QR Code untuk semua aplikasi!</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div> 
    </div>
    
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    <script>
        // Update label custom file input saat file dipilih
        $('.custom-file-input').on('change', function() {
            var fileName = $(this).val().split('\\').pop();
            $(this).siblings('.custom-file-label').addClass('selected').html(fileName);
        });
    </script>
</body>
</html>