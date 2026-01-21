<div class="container-fluid">
    <h2 class="mb-4">Manajemen Pesanan Pelanggan</h2>
    
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pesanan Terbaru</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="ordersTable">
                    <thead class="thead-light">
                        <tr>
                            <th>ID Order</th>
                            <th>Meja</th>
                            <th>Pelanggan</th>
                            <th>Waktu Order</th>
                            <th>Total Harga</th>
                            <th>Metode Bayar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftar_orders as $order): ?>
                        <tr>
                            <td><?php echo $order['IdOrder']; ?></td>
                            <td><strong>Meja <?php echo $order['NomorMeja']; ?></strong></td>
                            <td><?php echo $order['NamaPelanggan']; ?></td>
                            <td><?php echo date('d M H:i', strtotime($order['TanggalOrder'])); ?></td>
                            <td>
                                Rp <?php 
                                    $harga = isset($order['TotalHarga']) ? $order['TotalHarga'] : 0;
                                    echo number_format((float)$harga, 0, ',', '.'); 
                                ?>
                            </td>
                            
                            <td>
                                <?php 
                                    $metode = isset($order['Metode']) ? $order['Metode'] : '-';
                                    $icon = '';
                                    if ($metode == 'QRIS') {
                                        $icon = '';
                                        $badge = 'badge-info';
                                    } elseif ($metode == 'COD') {
                                        $icon = '';
                                        $badge = 'badge-secondary';
                                    } else {
                                        $badge = 'badge-light';
                                    }
                                ?>
                                <span class="badge <?php echo $badge; ?> p-2">
                                    <?php echo $icon . ' ' . $metode; ?>
                                </span>
                            </td>
                            
                            <td>
                                <?php 
                                    $badge_class = '';
                                    if ($order['Status'] == 'Menunggu Konfirmasi') $badge_class = 'badge-warning';
                                    elseif ($order['Status'] == 'Diproses') $badge_class = 'badge-primary';
                                    elseif ($order['Status'] == 'Selesai') $badge_class = 'badge-success';
                                    else $badge_class = 'badge-danger';
                                ?>
                                <span class="badge <?php echo $badge_class; ?> p-2"><?php echo $order['Status']; ?></span>
                            </td>
                            
                            <td>
                                <button class="btn btn-sm btn-info btn-detail" 
                                        data-id="<?php echo $order['IdOrder']; ?>"
                                        data-meja="<?php echo $order['NomorMeja']; ?>"
                                        data-pelanggan="<?php echo $order['NamaPelanggan']; ?>"
                                        data-tanggal="<?php echo date('d/m/Y H:i', strtotime($order['TanggalOrder'])); ?>"
                                        data-metode="<?php echo $metode; ?>"
                                        data-status="<?php echo $order['Status']; ?>"
                                        data-catatan="<?php echo isset($order['Catatan']) ? html_escape($order['Catatan']) : ''; ?>">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                        
                                
                                <?php if ($order['Status'] == 'Menunggu Konfirmasi'): ?>
                                    <a href="<?php echo site_url('admin/update_status/'.$order['IdOrder'].'/Diproses'); ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-check"></i> Proses
                                    </a>
                                <?php elseif ($order['Status'] == 'Diproses'): ?>
                                    <a href="<?php echo site_url('admin/update_status/'.$order['IdOrder'].'/Selesai'); ?>" class="btn btn-sm btn-success">
                                        <i class="fas fa-check-double"></i> Selesai
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Pesanan -->
<div class="modal fade" id="orderDetailModal" tabindex="-1" role="dialog" aria-labelledby="orderDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="orderDetailModalLabel">
            <i class="fas fa-receipt"></i> Detail Pesanan #<span id="modalOrderId"></span>
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
        <!-- Info Pesanan -->
        <div class="card mb-3">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Pesanan</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="120"><strong>Nomor Meja:</strong></td>
                                <td><span class="badge badge-success p-2" id="modalMeja"></span></td>
                            </tr>
                            <tr>
                                <td><strong>Nama Pelanggan:</strong></td>
                                <td id="modalPelanggan"></td>
                            </tr>
                            <tr>
                                <td><strong>Waktu Order:</strong></td>
                                <td id="modalTanggal"></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="120"><strong>Metode Bayar:</strong></td>
                                <td><span id="modalMetode"></span></td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td><span id="modalStatus"></span></td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <!-- Catatan Umum Pesanan -->
                <div id="catatanSection" style="display: none;">
                    <hr>
                    <div class="alert alert-info mb-0">
                        <strong><i class="fas fa-sticky-note"></i> Catatan Umum Pesanan:</strong>
                        <p class="mb-0 mt-2" id="modalCatatan"></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Item Pesanan -->
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-utensils"></i> Item Pesanan</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th width="60">No</th>
                                <th>Foto</th>
                                <th>Nama Menu</th>
                                <th width="100" class="text-center">Jumlah</th>
                                <th width="150" class="text-right">Harga Satuan</th>
                                <th width="150" class="text-right">SubTotal</th>
                            </tr>
                        </thead>
                        <tbody id="detailTableBody">
                            <!-- Data akan diisi via AJAX -->
                        </tbody>
                        <tfoot>
                            <tr class="table-active">
                                <th colspan="5" class="text-right">
                                    <h5 class="mb-0">Total Pembayaran:</h5>
                                </th>
                                <th class="text-right">
                                    <h5 class="mb-0 text-primary" id="modalTotalHarga"></h5>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
            <i class="fas fa-times"></i> Tutup
        </button>
        <button type="button" class="btn btn-success btn-print-struk" id="btnPrintStruk" style="display: none;">
            <i class="fas fa-receipt"></i> Cetak Struk COD
        </button>
        <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print"></i> Print Detail
        </button>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
$(document).ready(function() {
    $('.btn-detail').on('click', function() {
        var idOrder = $(this).data('id');
        var meja = $(this).data('meja');
        var pelanggan = $(this).data('pelanggan');
        var tanggal = $(this).data('tanggal');
        var metode = $(this).data('metode');
        var status = $(this).data('status');
        var catatan = $(this).data('catatan');
        
        // Update info pesanan
        $('#modalOrderId').text(idOrder);
        $('#modalMeja').text('Meja ' + meja);
        $('#modalPelanggan').text(pelanggan);
        $('#modalTanggal').text(tanggal);
        
        // Badge metode pembayaran
        var metodeBadge = '';
        if (metode === 'QRIS') {
            metodeBadge = '<span class="badge badge-info p-2">📱 QRIS</span>';
        } else if (metode === 'COD') {
            metodeBadge = '<span class="badge badge-secondary p-2">💵 Cash</span>';
        } else {
            metodeBadge = '<span class="badge badge-light p-2">' + metode + '</span>';
        }
        $('#modalMetode').html(metodeBadge);
        
        // Badge status
        var statusBadge = '';
        var badgeClass = '';
        if (status === 'Menunggu Konfirmasi') badgeClass = 'badge-warning';
        else if (status === 'Diproses') badgeClass = 'badge-primary';
        else if (status === 'Selesai') badgeClass = 'badge-success';
        else badgeClass = 'badge-danger';
        statusBadge = '<span class="badge ' + badgeClass + ' p-2">' + status + '</span>';
        $('#modalStatus').html(statusBadge);
        
        // Tampilkan catatan umum pesanan jika ada
        if (catatan && catatan.trim() !== '') {
            $('#modalCatatan').text(catatan);
            $('#catatanSection').show();
        } else {
            $('#catatanSection').hide();
        }
        
        // Tampilkan tombol cetak struk jika metode COD
        if (metode === 'COD') {
            $('#btnPrintStruk').show();
            $('#btnPrintStruk').off('click').on('click', function() {
                window.open('<?php echo site_url("admin/print_struk_cod/"); ?>' + idOrder, '_blank');
            });
        } else {
            $('#btnPrintStruk').hide();
        }
        
        // Load detail items via AJAX
        var base_url = '<?php echo site_url("admin/get_order_detail_ajax/"); ?>' + idOrder;
        
        $('#detailTableBody').html('<tr><td colspan="6" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>');
        var totalHarga = 0;

        $.ajax({
            url: base_url,
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data.error) {
                    $('#detailTableBody').html('<tr><td colspan="6" class="text-center text-danger">Gagal memuat detail pesanan.</td></tr>');
                    return;
                }
                
                var rows = '';
                var no = 1;
                $.each(data, function(index, item) {
                    var subTotal = parseFloat(item.SubTotal); 
                    var harga = parseFloat(item.Harga);
                    totalHarga += subTotal;
                    
                    // Base URL untuk gambar
                    var imgUrl = '<?php echo base_url("assets/img/"); ?>' + item.Foto;
                    
                    // Cek apakah ada catatan khusus untuk item ini
                    var catatanItem = '';
                    if (item.Catatan && item.Catatan.trim() !== '') {
                        catatanItem = '<div class="item-note-badge">' +
                                     '<i class="fas fa-sticky-note text-warning"></i> ' +
                                     '<span class="text-muted">' + item.Catatan + '</span>' +
                                     '</div>';
                    }
                    
                    rows += '<tr>' +
                            '<td class="text-center">' + no + '</td>' +
                            '<td><img src="' + imgUrl + '" alt="' + item.NamaMenu + '" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;"></td>' +
                            '<td>' +
                                '<div><strong>' + item.NamaMenu + '</strong></div>' +
                                catatanItem +
                            '</td>' +
                            '<td class="text-center"><span class="badge badge-primary">' + item.Jumlah + 'x</span></td>' +
                            '<td class="text-right">Rp ' + harga.toLocaleString('id-ID') + '</td>' +
                            '<td class="text-right"><strong>Rp ' + subTotal.toLocaleString('id-ID') + '</strong></td>' +
                            '</tr>';
                    no++;
                });
                
                $('#detailTableBody').html(rows);
                $('#modalTotalHarga').text('Rp ' + totalHarga.toLocaleString('id-ID'));
                
                // Tampilkan Modal
                $('#orderDetailModal').modal('show');
            },
            error: function(xhr, status, error) {
                $('#detailTableBody').html('<tr><td colspan="6" class="text-center text-danger">Terjadi kesalahan: ' + error + '</td></tr>');
            }
        });
    });
});
</script>

<style>
/* Item note badge styling */
.item-note-badge {
    background-color: #fff8f5;
    border-left: 3px solid #ffc107;
    padding: 6px 10px;
    margin-top: 8px;
    border-radius: 4px;
    font-size: 0.85rem;
    display: inline-block;
    max-width: 100%;
}

.item-note-badge i {
    margin-right: 5px;
}

.item-note-badge .text-muted {
    color: #666 !important;
    font-style: italic;
}

/* Print styling */
@media print {
    .modal-header, .modal-footer, .btn-detail {
        display: none !important;
    }
    .modal-dialog {
        max-width: 100%;
        margin: 0;
    }
    .modal-content {
        border: none;
        box-shadow: none;
    }
    .item-note-badge {
        border: 1px solid #ffc107;
        page-break-inside: avoid;
    }
}
</style>

</body>
</html>