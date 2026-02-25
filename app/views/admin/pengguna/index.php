<?php
require_once __DIR__ . '/../../../models/Pengguna.php';

$penggunaModel = new Pengguna();
$data_pengguna = $penggunaModel->getAll();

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

$base_url = '/simpeg_seruyan';
include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';
?>

<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h5 class="card-title mb-0">Data Pengguna</h5>
          <a href="create" class="btn btn-primary">
            <i class="ti ti-plus"></i> Tambah Pengguna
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
          <table id="tablePengguna" class="table table-striped table-hover">
            <thead>
              <tr>
                <th width="5%">No</th>
                <th width="15%">Username</th>
                <th width="20%">Nama Lengkap</th>
                <th width="10%">Role</th>
                <th width="20%">Pegawai</th>
                <th width="15%">NIP</th>
                <th width="15%">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $no = 1;
              foreach($data_pengguna as $row): 
              ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td>
                  <strong><?php echo htmlspecialchars($row['username']); ?></strong>
                </td>
                <td><?php echo htmlspecialchars($row['nama_lengkap'] ?: '-'); ?></td>
                <td>
                  <span class="badge bg-<?php echo $row['role'] == 'Admin' ? 'primary' : 'success'; ?>">
                    <?php echo $row['role']; ?>
                  </span>
                </td>
                <td><?php echo htmlspecialchars($row['nama_pegawai'] ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row['nip'] ?: '-'); ?></td>
                <td>
                  <div class="btn-group" role="group">
                    <a href="detail?id=<?php echo $row['id_pengguna']; ?>" 
                       class="btn btn-sm btn-info" title="Detail">
                      <i class="ti ti-eye"></i>
                    </a>
                    <a href="edit?id=<?php echo $row['id_pengguna']; ?>" 
                       class="btn btn-sm btn-warning" title="Edit">
                      <i class="ti ti-edit"></i>
                    </a>
                    <?php if($row['id_pengguna'] != $_SESSION['id_pengguna']): ?>
                    <a href="<?php echo $base_url; ?>/app/controllers/admin/PenggunaController?action=delete&id=<?php echo $row['id_pengguna']; ?>" 
                       class="btn btn-sm btn-danger" 
                       onclick="return confirm('Yakin ingin menghapus pengguna ini?')" 
                       title="Hapus">
                      <i class="ti ti-trash"></i>
                    </a>
                    <?php else: ?>
                    <button class="btn btn-sm btn-secondary" disabled title="Tidak dapat menghapus diri sendiri">
                      <i class="ti ti-trash"></i>
                    </button>
                    <?php endif; ?>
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
    $('#tablePengguna').DataTable({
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
