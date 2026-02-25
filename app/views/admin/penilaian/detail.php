<?php
require_once __DIR__ . '/../../../models/Penilaian.php';

$id = (int)($_GET['id'] ?? 0);

$penilaianModel = new Penilaian();
$penilaian = $penilaianModel->getById($id);

if(!$penilaian) {
    header("Location: index");
    exit();
}

$base_url = '/simpeg_seruyan';
include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';

// Warna badge kategori
$badge_color = 'secondary';
switch($penilaian['kategori']) {
    case 'Sangat Baik': $badge_color = 'success'; break;
    case 'Baik': $badge_color = 'primary'; break;
    case 'Cukup': $badge_color = 'warning'; break;
    case 'Kurang': $badge_color = 'danger'; break;
}
?>

<div class="row">
  <!-- Info Card -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-body text-center">
        <div class="mb-3">
          <div class="bg-<?php echo $badge_color; ?>-subtle text-<?php echo $badge_color; ?> rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
            <i class="ti ti-star" style="font-size: 40px;"></i>
          </div>
        </div>
        
        <h5 class="mb-2"><?php echo htmlspecialchars($penilaian['nama_pegawai']); ?></h5>
        <p class="text-muted mb-3"><?php echo htmlspecialchars($penilaian['nip'] ?: 'Tanpa NIP'); ?></p>
        
        <div class="mb-3">
          <span class="badge bg-<?php echo $badge_color; ?> fs-3">
            <?php echo $penilaian['kategori']; ?>
          </span>
        </div>
        
        <div class="bg-light p-3 rounded mb-3">
          <h2 class="mb-0 text-<?php echo $badge_color; ?>"><?php echo $penilaian['total_nilai']; ?></h2>
          <small class="text-muted">Total Nilai dari 300</small>
        </div>
        
        <div class="d-flex justify-content-center gap-2">
          <a href="edit?id=<?php echo $penilaian['id_penilaian']; ?>" class="btn btn-warning btn-sm">
            <i class="ti ti-edit"></i> Edit
          </a>
          <a href="index" class="btn btn-secondary btn-sm">
            <i class="ti ti-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Detail Content -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">Detail Penilaian</h5>
        
        <!-- Info Pegawai -->
        <h6 class="text-primary mb-3"><i class="ti ti-user"></i> Informasi Pegawai</h6>
        <div class="table-responsive mb-4">
          <table class="table table-borderless">
            <tr>
              <td width="30%" class="fw-semibold">Nama Pegawai</td>
              <td width="5%">:</td>
              <td><?php echo htmlspecialchars($penilaian['nama_pegawai']); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">NIP</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($penilaian['nip'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Jabatan</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($penilaian['jabatan'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Bidang</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($penilaian['nama_bidang'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Periode Penilaian</td>
              <td>:</td>
              <td><strong><?php echo date('F Y', strtotime($penilaian['periode'] . '-01')); ?></strong></td>
            </tr>
          </table>
        </div>
        
        <!-- Rincian Nilai -->
        <h6 class="text-primary mb-3"><i class="ti ti-chart-bar"></i> Rincian Penilaian</h6>
        <div class="row mb-4">
          <div class="col-md-4">
            <div class="bg-light p-3 rounded text-center">
              <h6 class="text-muted mb-2">Kedisiplinan</h6>
              <h3 class="mb-0 text-primary"><?php echo $penilaian['kedisiplinan']; ?></h3>
              <small class="text-muted">dari 100</small>
              <div class="progress mt-2" style="height: 8px;">
                <div class="progress-bar bg-primary" style="width: <?php echo $penilaian['kedisiplinan']; ?>%"></div>
              </div>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="bg-light p-3 rounded text-center">
              <h6 class="text-muted mb-2">Kinerja</h6>
              <h3 class="mb-0 text-info"><?php echo $penilaian['kinerja']; ?></h3>
              <small class="text-muted">dari 100</small>
              <div class="progress mt-2" style="height: 8px;">
                <div class="progress-bar bg-info" style="width: <?php echo $penilaian['kinerja']; ?>%"></div>
              </div>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="bg-light p-3 rounded text-center">
              <h6 class="text-muted mb-2">Perilaku</h6>
              <h3 class="mb-0 text-success"><?php echo $penilaian['perilaku']; ?></h3>
              <small class="text-muted">dari 100</small>
              <div class="progress mt-2" style="height: 8px;">
                <div class="progress-bar bg-success" style="width: <?php echo $penilaian['perilaku']; ?>%"></div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Kesimpulan -->
        <h6 class="text-primary mb-3"><i class="ti ti-award"></i> Kesimpulan</h6>
        <div class="bg-<?php echo $badge_color; ?>-subtle p-4 rounded mb-4">
          <div class="row align-items-center">
            <div class="col-md-6">
              <h4 class="mb-2">Total Nilai</h4>
              <h2 class="text-<?php echo $badge_color; ?> mb-0"><?php echo $penilaian['total_nilai']; ?> / 300</h2>
            </div>
            <div class="col-md-6 text-end">
              <h4 class="mb-2">Kategori</h4>
              <h2 class="mb-0">
                <span class="badge bg-<?php echo $badge_color; ?>"><?php echo $penilaian['kategori']; ?></span>
              </h2>
            </div>
          </div>
        </div>
        
        <!-- Info Tambahan -->
        <h6 class="text-primary mb-3"><i class="ti ti-info-circle"></i> Informasi Tambahan</h6>
        <div class="table-responsive">
          <table class="table table-borderless">
            <tr>
              <td width="30%" class="fw-semibold">Evaluator/Penilai</td>
              <td width="5%">:</td>
              <td><?php echo htmlspecialchars($penilaian['evaluator'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Catatan</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($penilaian['catatan'] ?: '-'); ?></td>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>
