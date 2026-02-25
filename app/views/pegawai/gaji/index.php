<?php
session_start();
require_once __DIR__ . '/../../../config/koneksi.php';

if(!isset($_SESSION['id_pengguna']) || $_SESSION['role'] != 'Pegawai') {
    header("Location: /simpeg_seruyan/login");
    exit();
}

$database = new Database();
$conn = $database->getConnection();

$id_pegawai = $_SESSION['id_pegawai'] ?? null;

if(!$id_pegawai) {
    header("Location: /simpeg_seruyan/app/views/pegawai/dashboard/index");
    exit();
}

// Get filter tahun
$tahun_filter = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Get list tahun yang ada
$query_tahun = "SELECT DISTINCT tahun FROM tb_gaji WHERE id_pegawai = :id_pegawai ORDER BY tahun DESC";
$stmt_tahun = $conn->prepare($query_tahun);
$stmt_tahun->bindParam(':id_pegawai', $id_pegawai);
$stmt_tahun->execute();
$list_tahun = $stmt_tahun->fetchAll();

// Get data gaji
$query = "SELECT * FROM tb_gaji 
          WHERE id_pegawai = :id_pegawai";

if($tahun_filter) {
    $query .= " AND tahun = :tahun";
}

$query .= " ORDER BY tahun DESC, 
            CASE 
                WHEN bulan = 'January' THEN 1
                WHEN bulan = 'February' THEN 2
                WHEN bulan = 'March' THEN 3
                WHEN bulan = 'April' THEN 4
                WHEN bulan = 'May' THEN 5
                WHEN bulan = 'June' THEN 6
                WHEN bulan = 'July' THEN 7
                WHEN bulan = 'August' THEN 8
                WHEN bulan = 'September' THEN 9
                WHEN bulan = 'October' THEN 10
                WHEN bulan = 'November' THEN 11
                WHEN bulan = 'December' THEN 12
            END DESC";

$stmt = $conn->prepare($query);
$stmt->bindParam(':id_pegawai', $id_pegawai);
if($tahun_filter) {
    $stmt->bindParam(':tahun', $tahun_filter);
}
$stmt->execute();
$data_gaji = $stmt->fetchAll();

// Hitung statistik
$query_stat = "SELECT 
               COUNT(*) as total_slip,
               SUM(CASE WHEN status_pembayaran = 'Dibayar' THEN 1 ELSE 0 END) as dibayar,
               SUM(CASE WHEN status_pembayaran = 'Belum Dibayar' THEN 1 ELSE 0 END) as belum_dibayar,
               AVG(total_gaji) as rata_gaji
               FROM tb_gaji 
               WHERE id_pegawai = :id_pegawai";
if($tahun_filter) {
    $query_stat .= " AND tahun = :tahun";
}

$stmt_stat = $conn->prepare($query_stat);
$stmt_stat->bindParam(':id_pegawai', $id_pegawai);
if($tahun_filter) {
    $stmt_stat->bindParam(':tahun', $tahun_filter);
}
$stmt_stat->execute();
$statistik = $stmt_stat->fetch();

$base_url = '/simpeg_seruyan';
include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';
?>

<div class="row">
  <div class="col-lg-12 mb-3">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h4 class="mb-0"><i class="ti ti-wallet"></i> Slip Gaji</h4>
        <p class="text-muted mb-0">Riwayat dan detail gaji Anda</p>
      </div>
      <div>
        <select class="form-select" id="filterTahun" style="width: 150px;">
          <option value="">Semua Tahun</option>
          <?php foreach($list_tahun as $tahun): ?>
          <option value="<?php echo $tahun['tahun']; ?>" <?php echo $tahun['tahun'] == $tahun_filter ? 'selected' : ''; ?>>
            <?php echo $tahun['tahun']; ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
  </div>
  
  <!-- Statistik Cards -->
  <div class="col-lg-3 col-md-6">
    <div class="card bg-primary text-white">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="me-3">
            <i class="ti ti-file-text" style="font-size: 40px;"></i>
          </div>
          <div>
            <h6 class="mb-1 text-white-50">Total Slip</h6>
            <h3 class="mb-0"><?php echo $statistik['total_slip'] ?? 0; ?></h3>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6">
    <div class="card bg-success text-white">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="me-3">
            <i class="ti ti-check-circle" style="font-size: 40px;"></i>
          </div>
          <div>
            <h6 class="mb-1 text-white-50">Sudah Dibayar</h6>
            <h3 class="mb-0"><?php echo $statistik['dibayar'] ?? 0; ?></h3>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6">
    <div class="card bg-warning text-white">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="me-3">
            <i class="ti ti-clock" style="font-size: 40px;"></i>
          </div>
          <div>
            <h6 class="mb-1 text-white-50">Belum Dibayar</h6>
            <h3 class="mb-0"><?php echo $statistik['belum_dibayar'] ?? 0; ?></h3>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6">
    <div class="card bg-info text-white">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="me-3">
            <i class="ti ti-chart-line" style="font-size: 40px;"></i>
          </div>
          <div>
            <h6 class="mb-1 text-white-50">Rata-rata</h6>
            <h3 class="mb-0" style="font-size: 1.2rem;">
              Rp <?php echo number_format($statistik['rata_gaji'] ?? 0, 0, ',', '.'); ?>
            </h3>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Daftar Slip Gaji -->
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">
          <i class="ti ti-list"></i> Daftar Slip Gaji
          <?php if($tahun_filter): ?>
            <span class="badge bg-primary"><?php echo $tahun_filter; ?></span>
          <?php endif; ?>
        </h5>
        
        <?php if(count($data_gaji) > 0): ?>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th width="5%">No</th>
                <th width="15%">Periode</th>
                <th width="20%">Gaji Pokok</th>
                <th width="15%">Tunjangan</th>
                <th width="15%">Potongan</th>
                <th width="20%">Total Gaji</th>
                <th width="15%">Status</th>
                <th width="10%">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $no = 1;
              foreach($data_gaji as $gaji): 
              ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><strong><?php echo $gaji['bulan'] . ' ' . $gaji['tahun']; ?></strong></td>
                <td>Rp <?php echo number_format($gaji['gaji_pokok'], 0, ',', '.'); ?></td>
                <td class="text-success">+ Rp <?php echo number_format($gaji['tunjangan'], 0, ',', '.'); ?></td>
                <td class="text-danger">- Rp <?php echo number_format($gaji['potongan'], 0, ',', '.'); ?></td>
                <td><strong class="text-primary">Rp <?php echo number_format($gaji['total_gaji'], 0, ',', '.'); ?></strong></td>
                <td>
                  <span class="badge bg-<?php echo $gaji['status_pembayaran'] == 'Dibayar' ? 'success' : 'warning'; ?>">
                    <?php echo $gaji['status_pembayaran']; ?>
                  </span>
                </td>
                <td>
                  <a href="detail?id=<?php echo $gaji['id_gaji']; ?>" class="btn btn-sm btn-primary" title="Lihat Detail">
                    <i class="ti ti-eye"></i>
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
          <i class="ti ti-file-off text-muted" style="font-size: 64px;"></i>
          <h5 class="mt-3 text-muted">Belum Ada Data Gaji</h5>
          <p class="text-muted">
            <?php if($tahun_filter): ?>
              Tidak ada data gaji untuk tahun <?php echo $tahun_filter; ?>
            <?php else: ?>
              Data gaji Anda akan muncul di sini setelah diproses oleh Admin
            <?php endif; ?>
          </p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>

<script>
// Filter tahun
document.getElementById('filterTahun').addEventListener('change', function() {
    const tahun = this.value;
    if(tahun) {
        window.location.href = '?tahun=' + tahun;
    } else {
        window.location.href = 'index';
    }
});
</script>
