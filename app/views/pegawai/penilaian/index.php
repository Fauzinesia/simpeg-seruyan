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
$tahun_filter = isset($_GET['tahun']) ? $_GET['tahun'] : '';

// Get list tahun
$query_tahun = "SELECT DISTINCT YEAR(STR_TO_DATE(CONCAT(periode, '-01'), '%Y-%m-%d')) as tahun 
                FROM tb_penilaian_pegawai 
                WHERE id_pegawai = :id_pegawai 
                ORDER BY tahun DESC";
$stmt_tahun = $conn->prepare($query_tahun);
$stmt_tahun->bindParam(':id_pegawai', $id_pegawai);
$stmt_tahun->execute();
$list_tahun = $stmt_tahun->fetchAll();

// Get data penilaian
$query = "SELECT * FROM tb_penilaian_pegawai 
          WHERE id_pegawai = :id_pegawai";

if($tahun_filter) {
    $query .= " AND YEAR(STR_TO_DATE(CONCAT(periode, '-01'), '%Y-%m-%d')) = :tahun";
}

$query .= " ORDER BY periode DESC";

$stmt = $conn->prepare($query);
$stmt->bindParam(':id_pegawai', $id_pegawai);
if($tahun_filter) {
    $stmt->bindParam(':tahun', $tahun_filter);
}
$stmt->execute();
$data_penilaian = $stmt->fetchAll();

// Get statistik
$query_stat = "SELECT 
               COUNT(*) as total_penilaian,
               AVG(kedisiplinan) as avg_kedisiplinan,
               AVG(kinerja) as avg_kinerja,
               AVG(perilaku) as avg_perilaku,
               AVG(total_nilai) as avg_total,
               MAX(total_nilai) as max_nilai,
               MIN(total_nilai) as min_nilai
               FROM tb_penilaian_pegawai 
               WHERE id_pegawai = :id_pegawai";

if($tahun_filter) {
    $query_stat .= " AND YEAR(STR_TO_DATE(CONCAT(periode, '-01'), '%Y-%m-%d')) = :tahun";
}

$stmt_stat = $conn->prepare($query_stat);
$stmt_stat->bindParam(':id_pegawai', $id_pegawai);
if($tahun_filter) {
    $stmt_stat->bindParam(':tahun', $tahun_filter);
}
$stmt_stat->execute();
$statistik = $stmt_stat->fetch();

// Tentukan kategori rata-rata
$avg_total = $statistik['avg_total'] ?? 0;
if($avg_total >= 270) {
    $kategori_avg = 'Sangat Baik';
    $badge_avg = 'success';
} elseif($avg_total >= 210) {
    $kategori_avg = 'Baik';
    $badge_avg = 'primary';
} elseif($avg_total >= 150) {
    $kategori_avg = 'Cukup';
    $badge_avg = 'warning';
} else {
    $kategori_avg = $avg_total > 0 ? 'Kurang' : '-';
    $badge_avg = $avg_total > 0 ? 'danger' : 'secondary';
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
        <h4 class="mb-0"><i class="ti ti-star"></i> Penilaian Saya</h4>
        <p class="text-muted mb-0">Riwayat penilaian kinerja Anda</p>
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
            <i class="ti ti-clipboard-text" style="font-size: 40px;"></i>
          </div>
          <div>
            <h6 class="mb-1 text-white-50">Total Penilaian</h6>
            <h3 class="mb-0"><?php echo $statistik['total_penilaian'] ?? 0; ?> Kali</h3>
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
            <i class="ti ti-chart-line" style="font-size: 40px;"></i>
          </div>
          <div>
            <h6 class="mb-1 text-white-50">Rata-rata Total</h6>
            <h3 class="mb-0"><?php echo number_format($avg_total, 1); ?>/300</h3>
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
            <i class="ti ti-award" style="font-size: 40px;"></i>
          </div>
          <div>
            <h6 class="mb-1 text-white-50">Kategori Rata-rata</h6>
            <h3 class="mb-0" style="font-size: 1.3rem;"><?php echo $kategori_avg; ?></h3>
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
            <i class="ti ti-trophy" style="font-size: 40px;"></i>
          </div>
          <div>
            <h6 class="mb-1 text-white-50">Nilai Tertinggi</h6>
            <h3 class="mb-0"><?php echo $statistik['max_nilai'] ?? 0; ?>/300</h3>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Grafik Perkembangan -->
  <?php if(count($data_penilaian) > 0): ?>
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">
          <i class="ti ti-chart-dots"></i> Grafik Perkembangan Nilai
        </h5>
        <canvas id="chartPenilaian" style="max-height: 300px;"></canvas>
      </div>
    </div>
  </div>
  <?php endif; ?>
  
  <!-- Riwayat Penilaian -->
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">
          <i class="ti ti-list"></i> Riwayat Penilaian
          <?php if($tahun_filter): ?>
            <span class="badge bg-primary"><?php echo $tahun_filter; ?></span>
          <?php endif; ?>
        </h5>
        
        <?php if(count($data_penilaian) > 0): ?>
        <div class="row">
          <?php foreach($data_penilaian as $penilaian): 
            // Tentukan badge color
            $badge_color = 'secondary';
            switch($penilaian['kategori']) {
                case 'Sangat Baik': $badge_color = 'success'; break;
                case 'Baik': $badge_color = 'primary'; break;
                case 'Cukup': $badge_color = 'warning'; break;
                case 'Kurang': $badge_color = 'danger'; break;
            }
          ?>
          <div class="col-lg-6 mb-3">
            <div class="card border">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h6 class="mb-0">
                    <i class="ti ti-calendar"></i> 
                    <?php echo date('F Y', strtotime($penilaian['periode'] . '-01')); ?>
                  </h6>
                  <span class="badge bg-<?php echo $badge_color; ?> px-3 py-2">
                    <?php echo $penilaian['kategori']; ?>
                  </span>
                </div>
                
                <!-- Progress Bars -->
                <div class="mb-3">
                  <div class="d-flex justify-content-between mb-1">
                    <small>Kedisiplinan</small>
                    <small><strong><?php echo $penilaian['kedisiplinan']; ?>/100</strong></small>
                  </div>
                  <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-primary" style="width: <?php echo $penilaian['kedisiplinan']; ?>%"></div>
                  </div>
                </div>
                
                <div class="mb-3">
                  <div class="d-flex justify-content-between mb-1">
                    <small>Kinerja</small>
                    <small><strong><?php echo $penilaian['kinerja']; ?>/100</strong></small>
                  </div>
                  <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-info" style="width: <?php echo $penilaian['kinerja']; ?>%"></div>
                  </div>
                </div>
                
                <div class="mb-3">
                  <div class="d-flex justify-content-between mb-1">
                    <small>Perilaku</small>
                    <small><strong><?php echo $penilaian['perilaku']; ?>/100</strong></small>
                  </div>
                  <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-success" style="width: <?php echo $penilaian['perilaku']; ?>%"></div>
                  </div>
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <small class="text-muted">Total Nilai</small>
                    <h4 class="mb-0 text-primary"><?php echo $penilaian['total_nilai']; ?><small>/300</small></h4>
                  </div>
                  <a href="detail?id=<?php echo $penilaian['id_penilaian']; ?>" class="btn btn-sm btn-outline-primary">
                    <i class="ti ti-eye"></i> Detail
                  </a>
                </div>
                
                <?php if($penilaian['catatan']): ?>
                <div class="alert alert-light mt-3 mb-0">
                  <small class="text-muted"><strong>Catatan Evaluator:</strong></small><br>
                  <small><?php echo htmlspecialchars($penilaian['catatan']); ?></small>
                </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        
        <?php else: ?>
        <div class="text-center py-5">
          <i class="ti ti-clipboard-off text-muted" style="font-size: 64px;"></i>
          <h5 class="mt-3 text-muted">Belum Ada Penilaian</h5>
          <p class="text-muted">
            <?php if($tahun_filter): ?>
              Tidak ada penilaian untuk tahun <?php echo $tahun_filter; ?>
            <?php else: ?>
              Penilaian kinerja Anda akan muncul di sini setelah dilakukan evaluasi
            <?php endif; ?>
          </p>
        </div>
        <?php endif; ?>
      </div>
    </card>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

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

<?php if(count($data_penilaian) > 0): ?>
// Data untuk chart
const chartData = <?php echo json_encode(array_reverse($data_penilaian)); ?>;

const labels = chartData.map(item => {
    const date = new Date(item.periode + '-01');
    return date.toLocaleDateString('id-ID', { month: 'short', year: 'numeric' });
});

const dataKedisiplinan = chartData.map(item => item.kedisiplinan);
const dataKinerja = chartData.map(item => item.kinerja);
const dataPerilaku = chartData.map(item => item.perilaku);
const dataTotal = chartData.map(item => item.total_nilai);

// Create chart
const ctx = document.getElementById('chartPenilaian').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [
            {
                label: 'Kedisiplinan',
                data: dataKedisiplinan,
                borderColor: 'rgb(13, 110, 253)',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.4
            },
            {
                label: 'Kinerja',
                data: dataKinerja,
                borderColor: 'rgb(13, 202, 240)',
                backgroundColor: 'rgba(13, 202, 240, 0.1)',
                tension: 0.4
            },
            {
                label: 'Perilaku',
                data: dataPerilaku,
                borderColor: 'rgb(25, 135, 84)',
                backgroundColor: 'rgba(25, 135, 84, 0.1)',
                tension: 0.4
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'top',
            },
            title: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    stepSize: 20
                }
            }
        }
    }
});
<?php endif; ?>
</script>
