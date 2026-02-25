<?php
require_once __DIR__ . '/../../../models/Bidang.php';

$bidangModel = new Bidang();
$data_bidang = $bidangModel->getAll();

$success = '';
$error = '';
if(isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
if(isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';
?>

<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h5 class="card-title mb-0">Data Bidang</h5>
          <a href="create" class="btn btn-primary">
            <i class="ti ti-plus"></i> Tambah Bidang
          </a>
        </div>
        
        <?php if($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?php echo $success; ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <?php if($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?php echo $error; ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <div class="table-responsive">
          <table id="tableBidang" class="table table-striped table-hover">
            <thead>
              <tr>
                <th width="5%">No</th>
                <th width="25%">Nama Bidang</th>
                <th width="50%">Keterangan</th>
                <th width="10%">Jumlah Pegawai</th>
                <th width="10%">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $no = 1;
              foreach($data_bidang as $row): 
                $jumlah_pegawai = $bidangModel->countPegawai($row['id_bidang']);
              ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><strong><?php echo htmlspecialchars($row['nama_bidang']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['keterangan'] ?? '-'); ?></td>
                <td class="text-center">
                  <span class="badge bg-primary"><?php echo $jumlah_pegawai; ?> Pegawai</span>
                </td>
                <td>
                  <div class="btn-group" role="group">
                    <a href="edit?id=<?php echo $row['id_bidang']; ?>" 
                       class="btn btn-sm btn-warning" title="Edit">
                      <i class="ti ti-edit"></i>
                    </a>
                    <a href="<?php echo $base_url; ?>/app/controllers/admin/BidangController?action=delete&id=<?php echo $row['id_bidang']; ?>" 
                       class="btn btn-sm btn-danger" 
                       onclick="return confirm('Yakin ingin menghapus data ini?')" 
                       title="Hapus">
                      <i class="ti ti-trash"></i>
                    </a>
                  </div>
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

<?php include '../../layouts/footer.php'; ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#tableBidang').DataTable({
        language: {
            "sProcessing": "Sedang memproses...",
            "sLengthMenu": "Tampilkan _MENU_ data",
            "sZeroRecords": "Tidak ditemukan data yang sesuai",
            "sInfo": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "sInfoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
            "sInfoFiltered": "(disaring dari _MAX_ total data)",
            "sSearch": "Cari:",
            "oPaginate": {
                "sFirst": "Pertama",
                "sPrevious": "Sebelumnya",
                "sNext": "Selanjutnya",
                "sLast": "Terakhir"
            }
        },
        pageLength: 10,
        order: [[1, 'asc']]
    });
});
</script>
