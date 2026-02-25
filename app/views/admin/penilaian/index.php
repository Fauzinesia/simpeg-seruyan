<?php
require_once __DIR__ . '/../../../models/Penilaian.php';

$penilaianModel = new Penilaian();
$data_penilaian = $penilaianModel->getAll();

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
          <h5 class="card-title mb-0">Data Penilaian Pegawai</h5>
          <a href="create" class="btn btn-primary">
            <i class="ti ti-plus"></i> Tambah Penilaian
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
          <table id="tablePenilaian" class="table table-striped table-hover">
            <thead>
              <tr>
                <th width="3%">No</th>
                <th width="15%">Pegawai</th>
                <th width="10%">NIP</th>
                <th width="10%">Periode</th>
                <th width="8%">Kedisiplinan</th>
                <th width="8%">Kinerja</th>
                <th width="8%">Perilaku</th>
                <th width="8%">Total</th>
                <th width="12%">Kategori</th>
                <th width="10%">Evaluator</th>
                <th width="8%">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $no = 1;
              foreach($data_penilaian as $row): 
              ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($row['nama_pegawai']); ?></td>
                <td><?php echo htmlspecialchars($row['nip'] ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row['periode'] ?: '-'); ?></td>
                <td class="text-center"><?php echo $row['kedisiplinan'] ?: 0; ?></td>
                <td class="text-center"><?php echo $row['kinerja'] ?: 0; ?></td>
                <td class="text-center"><?php echo $row['perilaku'] ?: 0; ?></td>
                <td class="text-center"><strong><?php echo $row['total_nilai'] ?: 0; ?></strong></td>
                <td>
                  <?php 
                  $badge_color = 'secondary';
                  switch($row['kategori']) {
                      case 'Sangat Baik': $badge_color = 'success'; break;
                      case 'Baik': $badge_color = 'primary'; break;
                      case 'Cukup': $badge_color = 'warning'; break;
                      case 'Kurang': $badge_color = 'danger'; break;
                  }
                  ?>
                  <span class="badge bg-<?php echo $badge_color; ?>">
                    <?php echo $row['kategori'] ?: '-'; ?>
                  </span>
                </td>
                <td><?php echo htmlspecialchars($row['evaluator'] ?: '-'); ?></td>
                <td>
                  <div class="btn-group" role="group">
                    <a href="detail?id=<?php echo $row['id_penilaian']; ?>" 
                       class="btn btn-sm btn-info" title="Detail">
                      <i class="ti ti-eye"></i>
                    </a>
                    <a href="edit?id=<?php echo $row['id_penilaian']; ?>" 
                       class="btn btn-sm btn-warning" title="Edit">
                      <i class="ti ti-edit"></i>
                    </a>
                    <a href="<?php echo $base_url; ?>/app/controllers/admin/PenilaianController?action=delete&id=<?php echo $row['id_penilaian']; ?>" 
                       class="btn btn-sm btn-danger" 
                       onclick="return confirm('Yakin ingin menghapus penilaian ini?')" 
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
    $('#tablePenilaian').DataTable({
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
        order: [[3, 'desc']] // Sort by periode
    });
});
</script>
