<?php
require_once __DIR__ . '/../../../models/Gaji.php';

$gajiModel = new Gaji();

$filter_bulan = $_GET['bulan'] ?? '';
$filter_tahun = $_GET['tahun'] ?? '';
$filter_status = $_GET['status'] ?? '';

$data_gaji = $gajiModel->getAll($filter_bulan, $filter_tahun, $filter_status);
$stats = $gajiModel->getTotalByStatus();
$stats_dibayar = $gajiModel->getTotalByStatus('Dibayar');
$stats_belum = $gajiModel->getTotalByStatus('Belum Dibayar');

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

$bulan_list = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
?>

<div class="row">
  <!-- Statistik -->
  <div class="col-lg-4 col-md-6">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="rounded-circle bg-primary-subtle p-3">
            <iconify-icon icon="solar:wallet-money-bold-duotone" class="fs-7 text-primary"></iconify-icon>
          </div>
          <div class="ms-3">
            <h3 class="mb-0"><?php echo $stats['total']; ?></h3>
            <span class="text-muted">Total Data Gaji</span>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-lg-4 col-md-6">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="rounded-circle bg-success-subtle p-3">
            <iconify-icon icon="solar:check-circle-bold-duotone" class="fs-7 text-success"></iconify-icon>
          </div>
          <div class="ms-3">
            <h3 class="mb-0"><?php echo $stats_dibayar['total']; ?></h3>
            <span class="text-muted">Sudah Dibayar</span>
            <p class="mb-0 small text-success">Rp <?php echo number_format($stats_dibayar['total_nominal'] ?? 0, 0, ',', '.'); ?></p>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-lg-4 col-md-6">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="rounded-circle bg-warning-subtle p-3">
            <iconify-icon icon="solar:clock-circle-bold-duotone" class="fs-7 text-warning"></iconify-icon>
          </div>
          <div class="ms-3">
            <h3 class="mb-0"><?php echo $stats_belum['total']; ?></h3>
            <span class="text-muted">Belum Dibayar</span>
            <p class="mb-0 small text-warning">Rp <?php echo number_format($stats_belum['total_nominal'] ?? 0, 0, ',', '.'); ?></p>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Data Gaji -->
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h5 class="card-title mb-0">Data Penggajian</h5>
          <a href="create" class="btn btn-primary">
            <i class="ti ti-plus"></i> Tambah Data Gaji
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
        
        <!-- Filter -->
        <form method="GET" class="row g-3 mb-4">
          <div class="col-md-3">
            <select name="bulan" class="form-select">
              <option value="">Semua Bulan</option>
              <?php foreach($bulan_list as $b): ?>
              <option value="<?php echo $b; ?>" <?php echo $filter_bulan == $b ? 'selected' : ''; ?>>
                <?php echo $b; ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <select name="tahun" class="form-select">
              <option value="">Semua Tahun</option>
              <?php for($y = date('Y'); $y >= 2020; $y--): ?>
              <option value="<?php echo $y; ?>" <?php echo $filter_tahun == $y ? 'selected' : ''; ?>>
                <?php echo $y; ?>
              </option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="col-md-3">
            <select name="status" class="form-select">
              <option value="">Semua Status</option>
              <option value="Dibayar" <?php echo $filter_status == 'Dibayar' ? 'selected' : ''; ?>>Dibayar</option>
              <option value="Belum Dibayar" <?php echo $filter_status == 'Belum Dibayar' ? 'selected' : ''; ?>>Belum Dibayar</option>
            </select>
          </div>
          <div class="col-md-3">
            <button type="submit" class="btn btn-info w-100">
              <i class="ti ti-filter"></i> Filter
            </button>
            <a href="index" class="btn btn-secondary w-100 mt-2">Reset</a>
          </div>
        </form>
        
        <div class="table-responsive">
          <table id="tableGaji" class="table table-striped table-hover">
            <thead>
              <tr>
                <th>No</th>
                <th>Periode</th>
                <th>NIP</th>
                <th>Nama Pegawai</th>
                <th>Gaji Pokok</th>
                <th>Tunjangan</th>
                <th>Potongan</th>
                <th>Total Gaji</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $no = 1;
              foreach($data_gaji as $row): 
              ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row['bulan']; ?> <?php echo $row['tahun']; ?></td>
                <td><?php echo htmlspecialchars($row['nip'] ?? '-'); ?></td>
                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                <td>Rp <?php echo number_format($row['gaji_pokok'], 0, ',', '.'); ?></td>
                <td class="text-success">+ Rp <?php echo number_format($row['tunjangan'], 0, ',', '.'); ?></td>
                <td class="text-danger">- Rp <?php echo number_format($row['potongan'], 0, ',', '.'); ?></td>
                <td><strong>Rp <?php echo number_format($row['total_gaji'], 0, ',', '.'); ?></strong></td>
                <td>
                  <span class="badge bg-<?php echo $row['status_pembayaran'] == 'Dibayar' ? 'success' : 'warning'; ?>">
                    <?php echo $row['status_pembayaran']; ?>
                  </span>
                </td>
                <td>
                  <div class="btn-group" role="group">
                    <a href="detail?id=<?php echo $row['id_gaji']; ?>" 
                       class="btn btn-sm btn-info" title="Slip Gaji" target="_blank">
                      <i class="ti ti-file-text"></i>
                    </a>
                    <a href="edit?id=<?php echo $row['id_gaji']; ?>" 
                       class="btn btn-sm btn-warning" title="Edit">
                      <i class="ti ti-edit"></i>
                    </a>
                    <a href="<?php echo $base_url; ?>/app/controllers/admin/GajiController?action=delete&id=<?php echo $row['id_gaji']; ?>" 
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
    $('#tableGaji').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        },
        pageLength: 10,
        order: [[1, 'desc']]
    });
});
</script>
