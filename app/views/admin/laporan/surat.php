<?php
session_start();
require_once __DIR__ . '/../../../config/koneksi.php';

if(!isset($_SESSION['id_pengguna']) || $_SESSION['role'] != 'Admin') {
    header("Location: /simpeg_seruyan/login");
    exit();
}

$database = new Database();
$conn = $database->getConnection();

// Get filters
$jenis_filter = $_GET['jenis'] ?? '';
$status_filter = $_GET['status'] ?? '';
$tahun_filter = $_GET['tahun'] ?? '';

// Get list tahun dari data surat
$query_tahun = "SELECT DISTINCT YEAR(tanggal_surat) as tahun 
                FROM tb_surat 
                WHERE tanggal_surat IS NOT NULL
                ORDER BY tahun DESC";
$stmt_tahun = $conn->query($query_tahun);
$list_tahun = $stmt_tahun->fetchAll();

// Build query
$query = "SELECT * FROM tb_surat WHERE 1=1";

if($jenis_filter) {
    $query .= " AND jenis_surat = :jenis";
}
if($status_filter) {
    $query .= " AND status_disposisi = :status";
}
if($tahun_filter) {
    $query .= " AND YEAR(tanggal_surat) = :tahun";
}

$query .= " ORDER BY tanggal_surat DESC, id_surat DESC";

$stmt = $conn->prepare($query);

if($jenis_filter) {
    $stmt->bindParam(':jenis', $jenis_filter);
}
if($status_filter) {
    $stmt->bindParam(':status', $status_filter);
}
if($tahun_filter) {
    $stmt->bindParam(':tahun', $tahun_filter);
}

$stmt->execute();
$data_surat = $stmt->fetchAll();

// Hitung statistik
$count_jenis = [
    'Masuk' => 0,
    'Keluar' => 0
];
$count_disposisi = [
    'Sudah' => 0,
    'Belum' => 0
];

foreach($data_surat as $surat) {
    if(isset($count_jenis[$surat['jenis_surat']])) {
        $count_jenis[$surat['jenis_surat']]++;
    }
    if(isset($count_disposisi[$surat['status_disposisi']])) {
        $count_disposisi[$surat['status_disposisi']]++;
    }
}

$base_url = '/simpeg_seruyan';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Laporan Data Surat - SIMPEG Kecamatan Seruyan Tengah</title>
  <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/styles.min.css" />
  <style>
    body {
        font-family: Arial, sans-serif;
        font-size: 12px;
    }
    .no-print {
        margin: 20px;
    }
    @media print {
        .no-print {
            display: none !important;
        }
        body {
            margin: 0;
            padding: 0;
        }
        .card {
            box-shadow: none !important;
            border: none !important;
        }
        .card-body {
            padding: 20px !important;
        }
        table {
            page-break-inside: auto;
        }
        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        thead {
            display: table-header-group;
        }
        tfoot {
            display: table-footer-group;
        }
        @page {
            size: A4 landscape;
            margin: 1.5cm;
        }
    }
  </style>
</head>
<body>

<div class="row no-print">
  <div class="col-lg-12 mb-3">
    <h4 class="mb-0"><i class="ti ti-mail"></i> Laporan Data Surat</h4>
    <p class="text-muted">Laporan surat masuk dan keluar Kecamatan Seruyan Tengah</p>
  </div>
  
  <!-- Filter Card -->
  <div class="col-lg-12 mb-3">
    <div class="card">
      <div class="card-body">
        <h6 class="card-title mb-3"><i class="ti ti-filter"></i> Filter Laporan</h6>
        <form method="GET" action="" class="row">
          <div class="col-md-3 mb-3">
            <label class="form-label">Jenis Surat</label>
            <select name="jenis" class="form-select">
              <option value="">Semua Jenis</option>
              <option value="Masuk" <?php echo $jenis_filter == 'Masuk' ? 'selected' : ''; ?>>Surat Masuk</option>
              <option value="Keluar" <?php echo $jenis_filter == 'Keluar' ? 'selected' : ''; ?>>Surat Keluar</option>
            </select>
          </div>
          
          <div class="col-md-3 mb-3">
            <label class="form-label">Tahun</label>
            <select name="tahun" class="form-select">
              <option value="">Semua Tahun</option>
              <?php foreach($list_tahun as $tahun): ?>
              <option value="<?php echo $tahun['tahun']; ?>" <?php echo $tahun_filter == $tahun['tahun'] ? 'selected' : ''; ?>>
                <?php echo $tahun['tahun']; ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="col-md-3 mb-3">
            <label class="form-label">Status Disposisi</label>
            <select name="status" class="form-select">
              <option value="">Semua Status</option>
              <option value="Sudah" <?php echo $status_filter == 'Sudah' ? 'selected' : ''; ?>>Sudah Disposisi</option>
              <option value="Belum" <?php echo $status_filter == 'Belum' ? 'selected' : ''; ?>>Belum Disposisi</option>
            </select>
          </div>
          
          <div class="col-md-3 mb-3">
            <label class="form-label">&nbsp;</label>
            <div>
              <button type="submit" class="btn btn-primary me-2">
                <i class="ti ti-filter"></i> Terapkan Filter
              </button>
              <a href="surat" class="btn btn-light">
                <i class="ti ti-refresh"></i> Reset
              </a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  
  <!-- Summary & Action -->
  <div class="col-lg-12 mb-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h5 class="mb-1">Total: <strong class="text-primary"><?php echo count($data_surat); ?></strong> Surat</h5>
            <small class="text-muted">
              <?php if($jenis_filter || $tahun_filter || $status_filter): ?>
                <span class="badge bg-info">Filter Aktif</span>
              <?php else: ?>
                Menampilkan semua data surat
              <?php endif; ?>
            </small>
          </div>
          <div>
            <a href="<?php echo $base_url; ?>/app/views/admin/dashboard/index" class="btn btn-secondary me-2">
              <i class="ti ti-arrow-left"></i> Kembali
            </a>
            <button onclick="window.print()" class="btn btn-success">
              <i class="ti ti-printer"></i> Cetak Laporan
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Laporan (Print Area) -->
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body" style="padding: 40px;">
        
        <!-- KOP SURAT -->
        <div class="text-center mb-4 pb-3" style="border-bottom: 3px double #000;">
          <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
              <td width="100" align="center" valign="middle">
                <img src="<?php echo $base_url; ?>/assets/images/logos/logo.png" 
                     alt="Logo Kecamatan" height="80">
              </td>
              <td align="center" valign="middle">
                <h4 style="margin: 0; font-weight: bold;">PEMERINTAH KABUPATEN SERUYAN</h4>
                <h3 style="margin: 5px 0; font-weight: bold;">KECAMATAN SERUYAN TENGAH</h3>
                <p style="margin: 0; font-size: 13px;">
                  Jalan Tadjudin Kusuma No. 01, Kabupaten Seruyan<br>
                  Kalimantan Tengah 74281<br>
                  Email: kecamatanserteng@gmail.com
                </p>
              </td>
              <td width="100"></td>
            </tr>
          </table>
        </div>
        
        <!-- JUDUL LAPORAN -->
        <div class="text-center mb-4">
          <h4 style="margin: 0; font-weight: bold; text-decoration: underline;">LAPORAN DATA SURAT</h4>
          <p style="margin: 5px 0;">KECAMATAN SERUYAN TENGAH</p>
          <?php if($jenis_filter || $tahun_filter || $status_filter): ?>
          <p style="margin: 0; font-size: 13px;">
            <?php 
            $filter_text = [];
            if($jenis_filter) $filter_text[] = "Jenis: Surat $jenis_filter";
            if($tahun_filter) $filter_text[] = "Tahun: $tahun_filter";
            if($status_filter) $filter_text[] = "Status: $status_filter Disposisi";
            echo "(" . implode(", ", $filter_text) . ")";
            ?>
          </p>
          <?php endif; ?>
        </div>
        
        <!-- TABEL DATA SURAT -->
        <div class="table-responsive mb-4">
          <table class="table table-bordered" style="font-size: 11px;">
            <thead style="background-color: #f0f0f0;">
              <tr>
                <th width="3%" class="text-center">No</th>
                <th width="6%">Jenis</th>
                <th width="12%">Nomor Surat</th>
                <th width="8%">Tanggal</th>
                <th width="13%">Asal/Tujuan</th>
                <th width="20%">Perihal</th>
                <th width="12%">Penandatangan</th>
                <th width="8%">Status Disposisi</th>
                <th width="13%">Keterangan</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              if(count($data_surat) > 0):
                $no = 1;
                foreach($data_surat as $surat): 
                  // Tentukan warna jenis
                  $jenis_color = $surat['jenis_surat'] == 'Masuk' ? 'color: blue;' : 'color: green;';
                  // Tentukan warna status
                  $status_color = $surat['status_disposisi'] == 'Sudah' ? 'color: green;' : 'color: orange;';
              ?>
              <tr>
                <td class="text-center"><?php echo $no++; ?></td>
                <td style="<?php echo $jenis_color; ?>"><strong><?php echo $surat['jenis_surat']; ?></strong></td>
                <td><?php echo htmlspecialchars($surat['nomor_surat'] ?: '-'); ?></td>
                <td><?php echo $surat['tanggal_surat'] ? date('d/m/Y', strtotime($surat['tanggal_surat'])) : '-'; ?></td>
                <td><?php 
                  if($surat['jenis_surat'] == 'Masuk') {
                      echo htmlspecialchars($surat['asal_surat'] ?: '-');
                  } else {
                      echo htmlspecialchars($surat['tujuan_surat'] ?: '-');
                  }
                ?></td>
                <td><?php echo htmlspecialchars($surat['perihal'] ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($surat['penandatangan'] ?: '-'); ?></td>
                <td class="text-center" style="<?php echo $status_color; ?>">
                  <strong><?php echo $surat['status_disposisi']; ?></strong>
                </td>
                <td><?php echo htmlspecialchars($surat['keterangan'] ?: '-'); ?></td>
              </tr>
              <?php 
                endforeach;
              else:
              ?>
              <tr>
                <td colspan="9" class="text-center">Tidak ada data surat</td>
              </tr>
              <?php endif; ?>
            </tbody>
            <tfoot style="background-color: #f0f0f0;">
              <tr>
                <th colspan="8" class="text-end">TOTAL SURAT:</th>
                <th class="text-center"><?php echo count($data_surat); ?> Surat</th>
              </tr>
            </tfoot>
          </table>
        </div>
        
        <!-- STATISTIK -->
        <div class="mb-4">
          <h6 style="font-weight: bold; margin-bottom: 10px;">Ringkasan Data Surat:</h6>
          <table style="width: 50%; font-size: 12px;">
            <tr>
              <td width="60%">Surat Masuk</td>
              <td width="5%">:</td>
              <td><strong style="color: blue;"><?php echo $count_jenis['Masuk']; ?> Surat</strong></td>
            </tr>
            <tr>
              <td>Surat Keluar</td>
              <td>:</td>
              <td><strong style="color: green;"><?php echo $count_jenis['Keluar']; ?> Surat</strong></td>
            </tr>
            <tr>
              <td colspan="3" style="padding-top: 10px;"><hr style="border-top: 1px solid #ccc;"></td>
            </tr>
            <tr>
              <td>Sudah Disposisi</td>
              <td>:</td>
              <td><strong style="color: green;"><?php echo $count_disposisi['Sudah']; ?> Surat</strong></td>
            </tr>
            <tr>
              <td>Belum Disposisi</td>
              <td>:</td>
              <td><strong style="color: orange;"><?php echo $count_disposisi['Belum']; ?> Surat</strong></td>
            </tr>
          </table>
        </div>
        
        <!-- TANDA TANGAN -->
        <div class="row mt-5">
          <div class="col-6"></div>
          <div class="col-6 text-center">
            <p style="margin: 0;">Seruyan Tengah, <?php echo date('d F Y'); ?></p>
            <p style="margin: 0;"><strong>Camat Seruyan Tengah</strong></p>
            <br><br><br><br>
            <p style="margin: 0; text-decoration: underline;"><strong>[Nama Camat]</strong></p>
            <p style="margin: 0;">NIP. [NIP Camat]</p>
          </div>
        </div>
        
        <!-- FOOTER -->
        <div class="mt-5 pt-3" style="border-top: 1px solid #ddd;">
          <small class="text-muted">
            Dicetak dari Sistem Informasi Manajemen Pegawai (SIMPEG) Kecamatan Seruyan Tengah<br>
            Tanggal Cetak: <?php echo date('d F Y H:i:s'); ?>
          </small>
        </div>
        
      </div>
    </div>
  </div>
</div>

<script src="<?php echo $base_url; ?>/assets/libs/jquery/dist/jquery.min.js"></script>
<script src="<?php echo $base_url; ?>/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
