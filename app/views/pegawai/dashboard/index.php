<?php
session_start();
require_once __DIR__ . '/../../../config/koneksi.php';

$database = new Database();
$conn = $database->getConnection();

$id_pegawai = $_SESSION['id_pegawai'] ?? null;
$base_url = '/simpeg_seruyan';

// Debug log
error_log("=== DASHBOARD PEGAWAI DEBUG ===");
error_log("Session id_pegawai: " . var_export($_SESSION['id_pegawai'] ?? 'NOT SET', true));
error_log("Variable id_pegawai: " . var_export($id_pegawai, true));
error_log("Check (!id_pegawai): " . var_export(!$id_pegawai, true));

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';

if(!$id_pegawai) {
    ?>
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body text-center py-5">
            <i class="ti ti-alert-circle text-warning" style="font-size: 64px;"></i>
            <h4 class="mt-3">Akun Anda Belum Terhubung dengan Data Pegawai</h4>
            <p class="text-muted mb-4">
              Akun Anda belum terhubung dengan data pegawai di sistem.<br>
              Silakan hubungi Administrator untuk menghubungkan akun Anda dengan data pegawai.
            </p>
            <a href="<?php echo $base_url; ?>/app/controllers/AuthController?action=logout" class="btn btn-primary">
              <i class="ti ti-logout"></i> Logout
            </a>
          </div>
        </div>
      </div>
    </div>
    <?php
    include '../../layouts/footer.php';
    exit();
}

$query_pegawai = "SELECT p.*, b.nama_bidang, pk.nama_pangkat, pk.golongan 
                 FROM tb_pegawai p
                 LEFT JOIN tb_bidang b ON p.id_bidang = b.id_bidang
                 LEFT JOIN tb_pangkat pk ON p.id_pangkat = pk.id_pangkat
                 WHERE p.id_pegawai = :id_pegawai";
$stmt = $conn->prepare($query_pegawai);
$stmt->bindParam(':id_pegawai', $id_pegawai);
$stmt->execute();
$pegawai = $stmt->fetch();

$bulan_ini = date('F');
$tahun_ini = date('Y');
$query_gaji = "SELECT * FROM tb_gaji 
               WHERE id_pegawai = :id_pegawai 
               AND bulan = :bulan 
               AND tahun = :tahun 
               LIMIT 1";
$stmt_gaji = $conn->prepare($query_gaji);
$stmt_gaji->bindParam(':id_pegawai', $id_pegawai);
$stmt_gaji->bindParam(':bulan', $bulan_ini);
$stmt_gaji->bindParam(':tahun', $tahun_ini);
$stmt_gaji->execute();
$gaji = $stmt_gaji->fetch();

// Penilaian terakhir
$query_penilaian = "SELECT * FROM tb_penilaian_pegawai 
                   WHERE id_pegawai = :id_pegawai 
                   ORDER BY id_penilaian DESC 
                   LIMIT 1";
$stmt_nilai = $conn->prepare($query_penilaian);
$stmt_nilai->bindParam(':id_pegawai', $id_pegawai);
$stmt_nilai->execute();
$penilaian = $stmt_nilai->fetch();

// Riwayat penilaian (5 terakhir)
$query_riwayat = "SELECT * FROM tb_penilaian_pegawai 
                  WHERE id_pegawai = :id_pegawai 
                  ORDER BY periode DESC 
                  LIMIT 5";
$stmt_riwayat = $conn->prepare($query_riwayat);
$stmt_riwayat->bindParam(':id_pegawai', $id_pegawai);
$stmt_riwayat->execute();
$riwayat_penilaian = $stmt_riwayat->fetchAll();

// Total penilaian
$query_total = "SELECT COUNT(*) as total FROM tb_penilaian_pegawai WHERE id_pegawai = :id_pegawai";
$stmt_total = $conn->prepare($query_total);
$stmt_total->bindParam(':id_pegawai', $id_pegawai);
$stmt_total->execute();
$total_penilaian = $stmt_total->fetch()['total'];

// Rata-rata penilaian
$query_avg = "SELECT AVG(total_nilai) as rata FROM tb_penilaian_pegawai WHERE id_pegawai = :id_pegawai";
$stmt_avg = $conn->prepare($query_avg);
$stmt_avg->bindParam(':id_pegawai', $id_pegawai);
$stmt_avg->execute();
$rata_penilaian = $stmt_avg->fetch()['rata'];

// Hitung masa kerja dalam tahun
$masa_kerja_tahun = 0;
if(!empty($pegawai['tmt'])) {
    $tmt = new DateTime($pegawai['tmt']);
    $now = new DateTime();
    $diff = $now->diff($tmt);
    $masa_kerja_tahun = $diff->y;
}
?>

<div class="row">
  <div class="col-lg-12 mb-4">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h4 class="mb-1">Selamat Datang, <?php echo htmlspecialchars($pegawai['nama']); ?>!</h4>
        <p class="text-muted mb-0">
          <i class="ti ti-calendar"></i> <?php echo date('l, d F Y'); ?>
        </p>
      </div>
      <div>
        <span class="badge bg-<?php 
          echo $pegawai['status_kepegawaian'] == 'PNS' ? 'success' : 
              ($pegawai['status_kepegawaian'] == 'PPPK' ? 'warning' : 'info'); 
        ?> fs-4 px-3 py-2">
          <?php echo $pegawai['status_kepegawaian']; ?>
        </span>
      </div>
    </div>
  </div>
  
  <!-- Summary Cards -->
  <div class="col-lg-3 col-md-6">
    <div class="card bg-primary text-white">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="me-3">
            <i class="ti ti-briefcase" style="font-size: 40px;"></i>
          </div>
          <div>
            <h6 class="mb-1 text-white-50">Masa Kerja</h6>
            <h3 class="mb-0"><?php echo $masa_kerja_tahun; ?> Tahun</h3>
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
            <i class="ti ti-star" style="font-size: 40px;"></i>
          </div>
          <div>
            <h6 class="mb-1 text-white-50">Total Penilaian</h6>
            <h3 class="mb-0"><?php echo $total_penilaian; ?> Kali</h3>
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
            <i class="ti ti-chart-line" style="font-size: 40px;"></i>
          </div>
          <div>
            <h6 class="mb-1 text-white-50">Rata-rata Nilai</h6>
            <h3 class="mb-0"><?php echo $rata_penilaian ? number_format($rata_penilaian, 1) : '0'; ?></h3>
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
            <i class="ti ti-award" style="font-size: 40px;"></i>
          </div>
          <div>
            <h6 class="mb-1 text-white-50">Kategori Terakhir</h6>
            <h3 class="mb-0 text-truncate" style="font-size: 1.3rem;">
              <?php echo $penilaian ? $penilaian['kategori'] : 'Belum Ada'; ?>
            </h3>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Profil Pegawai -->
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-md-3 text-center">
            <?php if($pegawai['foto']): ?>
              <img src="<?php echo $base_url; ?>/uploads/foto_pegawai/<?php echo $pegawai['foto']; ?>" 
                   class="rounded-circle" width="150" height="150" alt="Foto">
            <?php else: ?>
              <img src="<?php echo $base_url; ?>/assets/images/profile/user-1.jpg" 
                   class="rounded-circle" width="150" height="150" alt="Foto">
            <?php endif; ?>
            <h5 class="mt-3"><?php echo htmlspecialchars($pegawai['nama']); ?></h5>
            <p class="text-muted mb-0"><?php echo htmlspecialchars($pegawai['nip'] ?? '-'); ?></p>
          </div>
          <div class="col-md-9">
            <h5 class="mb-3">Informasi Pegawai</h5>
            <div class="row">
              <div class="col-md-6 mb-3">
                <p class="mb-1 text-muted">Jabatan</p>
                <p class="fw-bold"><?php echo htmlspecialchars($pegawai['jabatan'] ?? '-'); ?></p>
              </div>
              <div class="col-md-6 mb-3">
                <p class="mb-1 text-muted">Bidang</p>
                <p class="fw-bold"><?php echo htmlspecialchars($pegawai['nama_bidang'] ?? '-'); ?></p>
              </div>
              <div class="col-md-6 mb-3">
                <p class="mb-1 text-muted">Pangkat/Golongan</p>
                <p class="fw-bold"><?php echo htmlspecialchars($pegawai['nama_pangkat'] ?? '-'); ?> / <?php echo htmlspecialchars($pegawai['golongan'] ?? '-'); ?></p>
              </div>
              <div class="col-md-6 mb-3">
                <p class="mb-1 text-muted">Status Kepegawaian</p>
                <p class="fw-bold">
                  <span class="badge bg-<?php 
                    echo $pegawai['status_kepegawaian'] == 'PNS' ? 'success' : 
                        ($pegawai['status_kepegawaian'] == 'PPPK' ? 'warning' : 'info'); 
                  ?>">
                    <?php echo $pegawai['status_kepegawaian']; ?>
                  </span>
                </p>
              </div>
              <div class="col-md-6 mb-3">
                <p class="mb-1 text-muted">Masa Kerja</p>
                <p class="fw-bold"><?php echo htmlspecialchars($pegawai['masa_kerja'] ?? '-'); ?></p>
              </div>
              <div class="col-md-6 mb-3">
                <p class="mb-1 text-muted">Pendidikan Terakhir</p>
                <p class="fw-bold"><?php echo htmlspecialchars($pegawai['pendidikan_terakhir'] ?? '-'); ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Card Gaji Bulan Ini -->
  <div class="col-lg-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-3">Gaji Bulan <?php echo date('F Y'); ?></h5>
        <?php if($gaji): ?>
        <div class="mb-2">
          <span>Gaji Pokok:</span>
          <strong class="float-end">Rp <?php echo number_format($gaji['gaji_pokok'], 0, ',', '.'); ?></strong>
        </div>
        <div class="mb-2">
          <span>Tunjangan:</span>
          <strong class="float-end text-success">+ Rp <?php echo number_format($gaji['tunjangan'], 0, ',', '.'); ?></strong>
        </div>
        <div class="mb-2">
          <span>Potongan:</span>
          <strong class="float-end text-danger">- Rp <?php echo number_format($gaji['potongan'], 0, ',', '.'); ?></strong>
        </div>
        <hr>
        <div class="mb-0">
          <h5>Total Gaji:</h5>
          <h4 class="text-primary">Rp <?php echo number_format($gaji['total_gaji'], 0, ',', '.'); ?></h4>
        </div>
        <span class="badge bg-<?php echo $gaji['status_pembayaran'] == 'Dibayar' ? 'success' : 'warning'; ?> mt-2">
          <?php echo $gaji['status_pembayaran']; ?>
        </span>
        <?php else: ?>
        <p class="text-muted">Belum ada data gaji untuk bulan ini</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
  
  <!-- Card Penilaian Terakhir -->
  <div class="col-lg-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-3"><i class="ti ti-star text-warning"></i> Penilaian Terakhir</h5>
        <?php if($penilaian): ?>
        <div class="row mb-3">
          <div class="col-6">
            <small class="text-muted">Periode</small>
            <h6><?php echo date('F Y', strtotime($penilaian['periode'].'-01')); ?></h6>
          </div>
          <div class="col-6 text-end">
            <span class="badge bg-<?php 
              echo $penilaian['kategori'] == 'Sangat Baik' ? 'success' : 
                  ($penilaian['kategori'] == 'Baik' ? 'primary' : 
                  ($penilaian['kategori'] == 'Cukup' ? 'warning' : 'danger')); 
            ?> fs-5 px-3 py-2">
              <?php echo $penilaian['kategori']; ?>
            </span>
          </div>
        </div>
        
        <div class="mb-3">
          <div class="d-flex justify-content-between mb-2">
            <span>Kedisiplinan</span>
            <strong><?php echo $penilaian['kedisiplinan']; ?>/100</strong>
          </div>
          <div class="progress" style="height: 10px;">
            <div class="progress-bar bg-primary" style="width: <?php echo $penilaian['kedisiplinan']; ?>%"></div>
          </div>
        </div>
        
        <div class="mb-3">
          <div class="d-flex justify-content-between mb-2">
            <span>Kinerja</span>
            <strong><?php echo $penilaian['kinerja']; ?>/100</strong>
          </div>
          <div class="progress" style="height: 10px;">
            <div class="progress-bar bg-info" style="width: <?php echo $penilaian['kinerja']; ?>%"></div>
          </div>
        </div>
        
        <div class="mb-3">
          <div class="d-flex justify-content-between mb-2">
            <span>Perilaku</span>
            <strong><?php echo $penilaian['perilaku']; ?>/100</strong>
          </div>
          <div class="progress" style="height: 10px;">
            <div class="progress-bar bg-success" style="width: <?php echo $penilaian['perilaku']; ?>%"></div>
          </div>
        </div>
        
        <hr>
        <div class="d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Total Nilai:</h5>
          <h3 class="mb-0 text-primary"><?php echo $penilaian['total_nilai']; ?>/300</h3>
        </div>
        
        <?php if($penilaian['catatan']): ?>
        <div class="alert alert-light mt-3 mb-0">
          <small class="text-muted"><strong>Catatan:</strong></small><br>
          <small><?php echo htmlspecialchars($penilaian['catatan']); ?></small>
        </div>
        <?php endif; ?>
        
        <?php else: ?>
        <div class="text-center py-4">
          <i class="ti ti-file-off text-muted" style="font-size: 48px;"></i>
          <p class="text-muted mb-0 mt-2">Belum ada data penilaian</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  
  <!-- Riwayat Penilaian -->
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4"><i class="ti ti-history text-info"></i> Riwayat Penilaian</h5>
        
        <?php if(count($riwayat_penilaian) > 0): ?>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th width="15%">Periode</th>
                <th width="15%">Kedisiplinan</th>
                <th width="15%">Kinerja</th>
                <th width="15%">Perilaku</th>
                <th width="15%">Total</th>
                <th width="15%">Kategori</th>
                <th width="10%">Evaluator</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($riwayat_penilaian as $riwayat): ?>
              <tr>
                <td><strong><?php echo date('F Y', strtotime($riwayat['periode'].'-01')); ?></strong></td>
                <td>
                  <span class="badge bg-primary"><?php echo $riwayat['kedisiplinan']; ?></span>
                </td>
                <td>
                  <span class="badge bg-info"><?php echo $riwayat['kinerja']; ?></span>
                </td>
                <td>
                  <span class="badge bg-success"><?php echo $riwayat['perilaku']; ?></span>
                </td>
                <td>
                  <strong class="text-primary"><?php echo $riwayat['total_nilai']; ?></strong>
                </td>
                <td>
                  <span class="badge bg-<?php 
                    echo $riwayat['kategori'] == 'Sangat Baik' ? 'success' : 
                        ($riwayat['kategori'] == 'Baik' ? 'primary' : 
                        ($riwayat['kategori'] == 'Cukup' ? 'warning' : 'danger')); 
                  ?>">
                    <?php echo $riwayat['kategori']; ?>
                  </span>
                </td>
                <td><small><?php echo htmlspecialchars($riwayat['evaluator'] ?: '-'); ?></small></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        
        <?php if($total_penilaian > 5): ?>
        <div class="text-center mt-3">
          <p class="text-muted mb-0">
            <small>Menampilkan 5 dari <?php echo $total_penilaian; ?> penilaian. Untuk melihat semua riwayat, hubungi administrator.</small>
          </p>
        </div>
        <?php endif; ?>
        
        <?php else: ?>
        <div class="text-center py-5">
          <i class="ti ti-clipboard-off text-muted" style="font-size: 64px;"></i>
          <h5 class="mt-3 text-muted">Belum Ada Riwayat Penilaian</h5>
          <p class="text-muted">Penilaian kinerja Anda akan muncul di sini setelah dilakukan evaluasi.</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>
