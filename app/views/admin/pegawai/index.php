<?php
require_once __DIR__ . '/../../../models/Pegawai.php';

$pegawaiModel = new Pegawai();
$data_pegawai = $pegawaiModel->getAll();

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
          <h5 class="card-title mb-0">Data Pegawai</h5>
          <a href="create" class="btn btn-primary">
            <i class="ti ti-plus"></i> Tambah Pegawai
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
          <table id="tablePegawai" class="table table-striped table-hover">
            <thead>
              <tr>
                <th width="3%">No</th>
                <th width="10%">NIP</th>
                <th width="20%">Nama</th>
                <th width="15%">Jabatan</th>
                <th width="15%">Bidang</th>
                <th width="12%">Status</th>
                <th width="10%">Status Aktif</th>
                <th width="15%">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $no = 1;
              foreach($data_pegawai as $row): 
              ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($row['nip'] ?: '-'); ?></td>
                <td>
                  <div class="d-flex align-items-center">
                    <?php if($row['foto']): ?>
                      <img src="<?php echo $base_url; ?>/uploads/foto_pegawai/<?php echo $row['foto']; ?>" 
                           class="rounded-circle me-2" width="35" height="35" alt="">
                    <?php else: ?>
                      <img src="<?php echo $base_url; ?>/assets/images/profile/user-1.jpg" 
                           class="rounded-circle me-2" width="35" height="35" alt="">
                    <?php endif; ?>
                    <span><?php echo htmlspecialchars($row['nama']); ?></span>
                  </div>
                </td>
                <td><?php echo htmlspecialchars($row['jabatan'] ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row['nama_bidang'] ?: '-'); ?></td>
                <td>
                  <span class="badge bg-<?php 
                    echo $row['status_kepegawaian'] == 'PNS' ? 'success' : 
                        ($row['status_kepegawaian'] == 'PPPK' ? 'warning' : 'info'); 
                  ?>">
                    <?php echo $row['status_kepegawaian']; ?>
                  </span>
                </td>
                <td>
                  <span class="badge bg-<?php echo $row['status_aktif'] == 'Aktif' ? 'success' : 'secondary'; ?>">
                    <?php echo $row['status_aktif']; ?>
                  </span>
                </td>
                <td>
                  <div class="btn-group" role="group">
                    <a href="detail?id=<?php echo $row['id_pegawai']; ?>" 
                       class="btn btn-sm btn-info" title="Detail">
                      <i class="ti ti-eye"></i>
                    </a>
                    <a href="edit?id=<?php echo $row['id_pegawai']; ?>" 
                       class="btn btn-sm btn-warning" title="Edit">
                      <i class="ti ti-edit"></i>
                    </a>
                    <a href="<?php echo $base_url; ?>/app/controllers/admin/PegawaiController?action=delete&id=<?php echo $row['id_pegawai']; ?>" 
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
    $('#tablePegawai').DataTable({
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
        order: [[0, 'asc']]
    });
});
</script>
