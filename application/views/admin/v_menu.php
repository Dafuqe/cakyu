<div class="card shadow-sm mb-4">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-dark">Daftar Menu Makanan</h5>
        <button class="btn btn-cakyu" data-toggle="modal" data-target="#addMenuModal">
            <i class="fas fa-plus mr-1"></i> Tambah Menu Baru
        </button>
    </div>
    
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success mt-3 mx-3"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger mt-3 mx-3"><?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>
    
    </div>

<div class="modal fade" id="addMenuModal" tabindex="-1" role="dialog" aria-labelledby="addMenuModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="addMenuModalLabel">Tambah Menu Baru</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <?php echo form_open_multipart('menuadmin/create'); ?> 
      <div class="modal-body">
          
        <div class="form-group">
            <label>Nama Menu</label>
            <input type="text" name="nama_menu" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
                <option value="">Pilih Kategori</option>
                <option value="Makanan">Makanan</option>
                <option value="Minuman">Minuman</option>
                <option value="Gorengan">Gorengan</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Harga (IDR)</label>
            <input type="number" name="harga" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
        </div>
        
        <div class="form-group">
            <label>Status Ketersediaan</label>
            <select name="status" class="form-control" required>
                <option value="tersedia">Tersedia</option>
                <option value="habis">Habis</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Foto Menu (Max 2MB, JPG/PNG)</label>
            <input type="file" name="foto_menu" class="form-control-file" required>
        </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-cakyu">Simpan Menu</button>
      </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>
<div class="modal fade" id="editMenuModal" tabindex="-1" role="dialog" aria-labelledby="editMenuModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="editMenuModalLabel">Edit Menu ID: <span id="menuIdEdit"></span></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <?php echo form_open_multipart('', array('id' => 'formEditMenu')); ?> 
      <div class="modal-body">
          
        <div class="text-center mb-3">
            <img id="currentFoto" src="" alt="Foto Menu" style="width: 100px; height: 100px; object-fit: cover; border: 1px solid #ccc; border-radius: 5px;">
            <p class="small mt-1 text-muted">Foto Saat Ini</p>
        </div>

        <div class="form-group">
            <label>Nama Menu</label>
            <input type="text" name="nama_menu" id="nama_menu_edit" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" id="kategori_edit" class="form-control" required>
                <option value="Makanan">Makanan</option>
                <option value="Minuman">Minuman</option>
                <option value="Gorengan">Gorengan</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Harga (IDR)</label>
            <input type="number" name="harga" id="harga_edit" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi_edit" class="form-control" rows="3"></textarea>
        </div>
        
        <div class="form-group">
            <label>Status Ketersediaan</label>
            <select name="status" id="status_edit" class="form-control" required>
                <option value="tersedia">Tersedia</option>
                <option value="habis">Habis</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Ganti Foto Menu (Opsional)</label>
            <input type="file" name="foto_menu" class="form-control-file">
            <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
        </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-info">Simpan Perubahan</button>
      </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($menus as $menu): ?>
                    <tr>
                        <td><?php echo $menu['IdMenu']; ?></td>
                        <td>
                            <img src="<?php echo base_url('assets/img/').html_escape($menu['Foto']); ?>" 
                                 alt="Foto Menu" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                        </td>
                        <td><?php echo $menu['NamaMenu']; ?></td>
                        <td><?php echo $menu['Kategori']; ?></td>
                        <td>Rp <?php echo number_format($menu['Harga'], 0, ',', '.'); ?></td>
                        <td>
                            <?php 
                                $badge_class = ($menu['Status'] == 'tersedia') ? 'badge-success' : 'badge-danger';
                            ?>
                            <span class="badge <?php echo $badge_class; ?> p-2">
                                <?php echo ucfirst($menu['Status']); ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-info btn-edit"
                                data-toggle="modal" 
                                data-target="#editMenuModal"
                                data-id="<?php echo $menu['IdMenu']; ?>"
                                data-nama="<?php echo html_escape($menu['NamaMenu']); ?>"
                                data-kategori="<?php echo html_escape($menu['Kategori']); ?>"
                                data-harga="<?php echo html_escape($menu['Harga']); ?>"
                                data-deskripsi="<?php echo html_escape($menu['Deskripsi']); ?>"
                                data-status="<?php echo html_escape($menu['Status']); ?>"
                                data-foto="<?php echo base_url('assets/img/').html_escape($menu['Foto']); ?>">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <a href="<?php echo site_url('menuadmin/delete/'.$menu['IdMenu']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus menu <?php echo $menu['NamaMenu']; ?>?');"><i class="fas fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</div> 
    </div>
    
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
$(document).ready(function() {
    // ... (Kode JS sebelumnya jika ada) ...

    // Logika untuk mengisi data di Modal Edit
    $('.btn-edit').on('click', function() {
        // Ambil data dari data-attribute tombol yang diklik
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        var kategori = $(this).data('kategori');
        var harga = $(this).data('harga');
        var deskripsi = $(this).data('deskripsi');
        var status = $(this).data('status');
        var foto = $(this).data('foto');
        
        // Isi nilai ke form modal edit
        $('#menuIdEdit').text(id); // Tampilkan ID di header modal
        $('#nama_menu_edit').val(nama);
        $('#kategori_edit').val(kategori);
        $('#harga_edit').val(harga);
        $('#deskripsi_edit').val(deskripsi);
        $('#status_edit').val(status);
        $('#currentFoto').attr('src', foto);
        
        // Atur action form agar mengarah ke MenuAdmin/update/ID_MENU
        var update_url = "<?php echo site_url('menuadmin/update/'); ?>" + id;
        $('#formEditMenu').attr('action', update_url);

        // Tampilkan Modal
        $('#editMenuModal').modal('show');
    });
});
</script>
</body>
</html>