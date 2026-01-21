<style>
.card-meja {
    border-radius: 15px;
    transition: all 0.3s;
    border: none;
    overflow: hidden;
}

.card-meja:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15) !important;
}

.card-meja-tersedia {
    border-left: 5px solid #4CAF50;
}

.card-meja-terisi {
    border-left: 5px solid #FF5733;
}

.meja-icon {
    font-size: 3.5rem;
    margin-bottom: 15px;
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.stat-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 20px;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: bold;
    margin-bottom: 5px;
}

.action-btn {
    transition: all 0.3s;
}

.action-btn:hover {
    transform: scale(1.05);
}

.modal-header-custom {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.filter-btn.active {
    background: #FF5733;
    color: white;
    border-color: #FF5733;
}
</style>

<div class="container-fluid">
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-number"><?php echo count($daftar_meja); ?></div>
                        <div>Total Meja</div>
                    </div>
                    <i class="fas fa-chair" style="font-size: 3rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #4CAF50 0%, #66bb6a 100%);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-number">
                            <?php 
                            $tersedia = array_filter($daftar_meja, function($m) { return $m['status'] == 'tersedia'; });
                            echo count($tersedia); 
                            ?>
                        </div>
                        <div>Tersedia</div>
                    </div>
                    <i class="fas fa-check-circle" style="font-size: 3rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #FF5733 0%, #ff7961 100%);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-number">
                            <?php 
                            $terisi = array_filter($daftar_meja, function($m) { return $m['status'] == 'terisi'; });
                            echo count($terisi); 
                            ?>
                        </div>
                        <div>Terisi</div>
                    </div>
                    <i class="fas fa-users" style="font-size: 3rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #FFA726 0%, #ffb74d 100%);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-number">
                            <?php 
                            $total_kapasitas = array_sum(array_column($daftar_meja, 'kapasitas'));
                            echo $total_kapasitas; 
                            ?>
                        </div>
                        <div>Kapasitas Total</div>
                    </div>
                    <i class="fas fa-user-friends" style="font-size: 3rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Bar -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-0"><i class="fas fa-chair"></i> Kelola Meja Restoran</h5>
                    <small class="text-muted">Atur dan pantau status semua meja</small>
                </div>
                <div class="col-md-4 text-right">
                    <button class="btn btn-success action-btn" data-toggle="modal" data-target="#modalTambahMeja">
                        <i class="fas fa-plus-circle"></i> Tambah Meja
                    </button>
                    <button class="btn btn-warning action-btn" onclick="confirmResetAll()">
                        <i class="fas fa-sync"></i> Reset Semua
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="mb-4">
        <button class="btn btn-sm btn-outline-primary filter-btn active" onclick="filterMeja('all')">
            <i class="fas fa-th"></i> Semua
        </button>
        <button class="btn btn-sm btn-outline-success filter-btn" onclick="filterMeja('tersedia')">
            <i class="fas fa-check"></i> Tersedia
        </button>
        <button class="btn btn-sm btn-outline-danger filter-btn" onclick="filterMeja('terisi')">
            <i class="fas fa-times"></i> Terisi
        </button>
    </div>

    <!-- Meja Grid -->
    <div class="row" id="mejaGrid">
        <?php if (empty($daftar_meja)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-chair" style="font-size: 5rem; opacity: 0.2;"></i>
                <h4 class="mt-3 text-muted">Belum ada meja</h4>
                <p class="text-muted">Klik tombol "Tambah Meja" untuk menambahkan meja baru</p>
            </div>
        <?php else: ?>
            <?php foreach ($daftar_meja as $meja): ?>
            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-4 meja-item" data-status="<?php echo $meja['status']; ?>">
                <div class="card card-meja card-meja-<?php echo $meja['status']; ?> shadow-sm h-100">
                    <div class="card-body text-center p-3">
                        <div class="meja-icon">
                            <?php echo ($meja['status'] == 'tersedia') ? '🪑' : '🔴'; ?>
                        </div>
                        
                        <h4 class="mb-2 font-weight-bold">Meja <?php echo $meja['nomor_meja']; ?></h4>
                        
                        <div class="mb-3">
                            <span class="badge badge-<?php echo ($meja['status'] == 'tersedia') ? 'success' : 'danger'; ?> px-3 py-2" style="font-size: 0.9rem;">
                                <?php echo ($meja['status'] == 'tersedia') ? '✓ Tersedia' : '✗ Terisi'; ?>
                            </span>
                        </div>
                        
                        <p class="text-muted mb-3">
                            <i class="fas fa-users"></i> <?php echo $meja['kapasitas']; ?> orang
                        </p>
                        
                        <!-- Action Buttons -->
                        <div class="btn-group-vertical w-100" role="group">
                            <button class="btn btn-sm btn-info mb-1" 
                                    onclick="toggleStatus(<?php echo $meja['id_meja']; ?>, '<?php echo $meja['status']; ?>', <?php echo $meja['nomor_meja']; ?>)"
                                    title="Ubah Status">
                                <i class=""></i> 
                                <?php echo ($meja['status'] == 'tersedia') ? 'Set Terisi' : 'Set Tersedia'; ?>
                            </button>
                            
                            <button class="btn btn-sm btn-primary mb-1" 
                                    data-toggle="modal" 
                                    data-target="#modalEditMeja<?php echo $meja['id_meja']; ?>"
                                    title="Edit Meja">
                                <i class=""></i> Edit
                            </button>
                            
                            <a href="<?php echo site_url('admin/qr_generator'); ?>" 
                               class="btn btn-sm btn-success mb-1" 
                               title="Lihat QR Code">
                                <i class=""></i> QR Code
                            </a>
                            
                            <button class="btn btn-sm btn-danger" 
                                    onclick="confirmDelete(<?php echo $meja['id_meja']; ?>, <?php echo $meja['nomor_meja']; ?>)"
                                    title="Hapus Meja">
                                <i class=""></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Modal Edit Meja -->
            <div class="modal fade" id="modalEditMeja<?php echo $meja['id_meja']; ?>" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header modal-header-custom">
                            <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Meja <?php echo $meja['nomor_meja']; ?></h5>
                            <button type="button" class="close text-white" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        
                        <form action="<?php echo site_url('admin/update_meja/'.$meja['id_meja']); ?>" method="post">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Nomor Meja</label>
                                    <input type="number" 
                                           class="form-control" 
                                           name="nomor_meja" 
                                           value="<?php echo $meja['nomor_meja']; ?>"
                                           min="1" 
                                           max="999" 
                                           required>
                                </div>
                                
                                <div class="form-group">
                                    <label>Kapasitas</label>
                                    <select class="form-control" name="kapasitas" required>
                                        <?php for ($i = 2; $i <= 12; $i += 2): ?>
                                            <option value="<?php echo $i; ?>" <?php echo ($meja['kapasitas'] == $i) ? 'selected' : ''; ?>>
                                                <?php echo $i; ?> Orang
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control" name="status" required>
                                        <option value="tersedia" <?php echo ($meja['status'] == 'tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                                        <option value="terisi" <?php echo ($meja['status'] == 'terisi') ? 'selected' : ''; ?>>Terisi</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    <i class="fas fa-times"></i> Batal
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<!-- Modal Tambah Meja -->
<div class="modal fade" id="modalTambahMeja" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Tambah Meja Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            
            <form action="<?php echo site_url('admin/add_meja'); ?>" method="post" id="formTambahMeja">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Setelah menambahkan meja, Anda bisa generate QR code di menu <strong>QR Code Generator</strong>
                    </div>
                    
                    <div class="form-group">
                        <label for="nomor_meja">Nomor Meja <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control form-control-lg" 
                               id="nomor_meja" 
                               name="nomor_meja" 
                               min="1" 
                               max="999" 
                               required
                               placeholder="Contoh: 21">
                        <small class="form-text text-muted">Nomor harus unik dan belum digunakan</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="kapasitas">Kapasitas (Jumlah Orang) <span class="text-danger">*</span></label>
                        <select class="form-control form-control-lg" id="kapasitas" name="kapasitas" required>
                            <option value="2">2 Orang</option>
                            <option value="4" selected>4 Orang</option>
                            <option value="6">6 Orang</option>
                            <option value="8">8 Orang</option>
                            <option value="10">10 Orang</option>
                            <option value="12">12 Orang</option>
                        </select>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> Status meja baru otomatis akan diset <strong>Tersedia</strong>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Tambah Meja
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Filter meja berdasarkan status
function filterMeja(status) {
    $('.filter-btn').removeClass('active');
    event.target.classList.add('active');
    
    if (status === 'all') {
        $('.meja-item').fadeIn(300);
    } else {
        $('.meja-item').hide();
        $('.meja-item[data-status="' + status + '"]').fadeIn(300);
    }
}

// Toggle status meja
function toggleStatus(idMeja, currentStatus, nomorMeja) {
    const newStatus = (currentStatus === 'tersedia') ? 'terisi' : 'tersedia';
    const message = 'Ubah status Meja ' + nomorMeja + ' menjadi ' + newStatus.toUpperCase() + '?';
    
    if (confirm(message)) {
        window.location.href = '<?php echo site_url('admin/toggle_status_meja/'); ?>' + idMeja;
    }
}

// Confirm delete
function confirmDelete(idMeja, nomorMeja) {
    const confirmation = confirm(
        '⚠️ PERINGATAN!\n\n' +
        'Yakin ingin menghapus Meja ' + nomorMeja + '?\n\n' +
        '• QR Code untuk meja ini akan tidak berfungsi\n' +
        '• Data pesanan lama akan tetap tersimpan\n' +
        '• Aksi ini tidak dapat dibatalkan'
    );
    
    if (confirmation) {
        window.location.href = '<?php echo site_url('admin/delete_meja/'); ?>' + idMeja;
    }
}

// Confirm reset all
function confirmResetAll() {
    const confirmation = confirm(
        '🔄 Reset Semua Meja\n\n' +
        'Yakin ingin mengubah status SEMUA meja menjadi TERSEDIA?\n\n' +
        'Gunakan fitur ini untuk mereset status meja di awal hari atau shift baru.'
    );
    
    if (confirmation) {
        window.location.href = '<?php echo site_url('admin/reset_all_meja'); ?>';
    }
}

// Auto-hide alerts after 5 seconds
$(document).ready(function() {
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
});
</script>

</div> <!-- Close main-content dari v_layout -->
</body>
</html>