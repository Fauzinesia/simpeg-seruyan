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
$id_penilaian = (int)($_GET['id'] ?? 0);

if(!$id_pegawai || !$id_penilaian) {
    header("Location: /simpeg_seruyan/app/views/pegawai/penilaian/index");
    exit();
}

// Get data penilaian
$query = "SELECT * FROM tb_penilaian_pegawai 
          WHERE id_penilaian = :id_penilaian AND id_pegawai = :id_pegawai";
$stmt = $conn->prepare($query);
$stmt->bindParam(':id_penilaian', $id_penilaian);
$stmt->bindParam(':id_pegawai', $id_pegawai);
$stmt->execute();
$penilaian = $stmt->fetch();

if(!$penilaian) {
    $_SESSION['error'] = "Data penilaian tidak ditemukan!";
    header("Location: /simpeg_seruyan/app/views/pegawai/penilaian/index");
    exit();
}

// Badge color
$badge_color = 'secondary';
switch($penilaian['kategori']) {
    case 'Sangat Baik': $badge_color = 'success'; break;
    case 'Baik': $badge_color = 'primary'; break;
    case 'Cukup': $badge_color = 'warning'; break;
    case 'Kurang': $badge_color = 'danger'; break;
}

$base_url = '/simpeg_seruyan';
include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';
?>

<div class="row">
  <div class="col-lg-12 mb-3">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h4 class="mb-0"><i class="ti ti-file-text"></i> Detail Penilaian</h4>
        <p class="text-muted mb-0"><?php echo date('F Y', strtotime($penilaian['periode'] . '-01')); ?></p>
      </div>
      <a href="index" class="btn btn-secondary">
        <i class="ti ti-arrow-left"></i> Kembali
      </a>
    </div>
  </div>
  
  <!-- Summary Card -->
  <div class="col-lg-4">
    <div class="card text-center">
      <div class="card-body">
        <div class="mb-3">
          <div class="bg-<?php echo $badge_color; ?>-subtle text-<?php echo $badge_color; ?> rounded-circle d-inline-flex align-items-center justify-content-center" 
               style="width: 100px; height: 100px;">
            <i class="ti ti-star" style="font-size: 50px;"></i>
          </div>
        </div>
        
        <h5 class="mb-2">Periode Penilaian</h5>
        <h4 class="mb-3"><?php echo date('F Y', strtotime($penilaian['periode'] . '-01')); ?></h4>
        
        <div class="mb-3">
          <span class="badge bg-<?php echo $badge_color; ?> fs-4 px-4 py-2">
            <?php echo $penilaian['kategori']; ?>
          </span>
        </div>
        
        <div class="bg-light p-3 rounded">
          <h2 class="mb-0 text-<?php echo $badge_color; ?>"><?php echo $penilaian['total_nilai']; ?></h2>
          <small class="text-muted">Total Nilai dari 300</small>
        </div>
      </div>
    </div>
    
    <!-- Info Evaluator -->
    <div class="card mt-3">
      <div class="card-body">
        <h6 class="card-title"><i class="ti ti-user-check"></i> Informasi Evaluasi</h6>
        <hr>
        
        <div class="mb-3">
          <small class="text-muted">Penilai/Evaluator</small>
          <p class="mb-0"><strong><?php echo htmlspecialchars($penilaian['evaluator'] ?: '-'); ?></strong></p>
        </div>
        
        <div class="mb-0">
          <small class="text-muted">Tanggal Evaluasi</small>
          <p class="mb-0"><strong><?php echo date('d F Y', strtotime($penilaian['periode'] . '-01')); ?></strong></p>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Detail Penilaian -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4"><i class="ti ti-chart-bar"></i> Rincian Penilaian</h5>
        
        <!-- Kedisiplinan -->
        <div class="mb-4">
          <div class="d-flex justify-content-between mb-2">
            <h6 class="mb-0"><i class="ti ti-clock text-primary"></i> Kedisiplinan</h6>
            <h5 class="mb-0 text-primary"><?php echo $penilaian['kedisiplinan']; ?>/100</h5>
          </div>
          <div class="progress" style="height: 20px;">
            <div class="progress-bar bg-primary" 
                 style="width: <?php echo $penilaian['kedisiplinan']; ?>%"
                 role="progressbar">
              <?php echo $penilaian['kedisiplinan']; ?>%
            </div>
          </div>
          <small class="text-muted">Penilaian kehadiran, ketepatan waktu, dan kepatuhan terhadap aturan</small>
        </div>
        
        <!-- Kinerja -->
        <div class="mb-4">
          <div class="d-flex justify-content-between mb-2">
            <h6 class="mb-0"><i class="ti ti-briefcase text-info"></i> Kinerja</h6>
            <h5 class="mb-0 text-info"><?php echo $penilaian['kinerja']; ?>/100</h5>
          </div>
          <div class="progress" style="height: 20px;">
            <div class="progress-bar bg-info" 
                 style="width: <?php echo $penilaian['kinerja']; ?>%"
                 role="progressbar">
              <?php echo $penilaian['kinerja']; ?>%
            </div>
          </div>
          <small class="text-muted">Penilaian hasil kerja, produktivitas, dan pencapaian target</small>
        </div>
        
        <!-- Perilaku -->
        <div class="mb-4">
          <div class="d-flex justify-content-between mb-2">
            <h6 class="mb-0"><i class="ti ti-users text-success"></i> Perilaku</h6>
            <h5 class="mb-0 text-success"><?php echo $penilaian['perilaku']; ?>/100</h5>
          </div>
          <div class="progress" style="height: 20px;">
            <div class="progress-bar bg-success" 
                 style="width: <?php echo $penilaian['perilaku']; ?>%"
                 role="progressbar">
              <?php echo $penilaian['perilaku']; ?>%
            </div>
          </div>
          <small class="text-muted">Penilaian sikap, kerjasama tim, dan integritas</small>
        </div>
        
        <hr>
        
        <!-- Total -->
        <div class="bg-<?php echo $badge_color; ?>-subtle p-4 rounded">
          <div class="row align-items-center">
            <div class="col-md-6">
              <h5 class="mb-2">Total Nilai</h5>
              <h2 class="text-<?php echo $badge_color; ?> mb-0"><?php echo $penilaian['total_nilai']; ?>/300</h2>
            </div>
            <div class="col-md-6 text-end">
              <h5 class="mb-2">Kategori</h5>
              <h3 class="mb-0">
                <span class="badge bg-<?php echo $badge_color; ?>"><?php echo $penilaian['kategori']; ?></span>
              </h3>
            </div>
          </div>
        </div>
        
        <!-- Catatan -->
        <?php if($penilaian['catatan']): ?>
        <div class="mt-4">
          <h6 class="mb-3"><i class="ti ti-note"></i> Catatan Evaluator</h6>
          <div class="alert alert-light border">
            <p class="mb-0"><?php echo nl2br(htmlspecialchars($penilaian['catatan'])); ?></p>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>
    
    <!-- Interpretasi Kategori -->
    <div class="card mt-3">
      <div class="card-body">
        <h6 class="card-title"><i class="ti ti-info-circle"></i> Interpretasi Kategori Penilaian</h6>
        <hr>
        
        <div class="row">
          <div class="col-md-6 mb-2">
            <span class="badge bg-success me-2">Sangat Baik</span>
            <small class="text-muted">270 - 300 poin</small>
          </div>
          <div class="col-md-6 mb-2">
            <span class="badge bg-primary me-2">Baik</span>
            <small class="text-muted">210 - 269 poin</small>
          </div>
          <div class="col-md-6 mb-2">
            <span class="badge bg-warning me-2">Cukup</span>
            <small class="text-muted">150 - 209 poin</small>
          </div>
          <div class="col-md-6 mb-2">
            <span class="badge bg-danger me-2">Kurang</span>
            <small class="text-muted">0 - 149 poin</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>
