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
$tahun_filter = $_GET['tahun'] ?? '';
$periode_filter = $_GET['periode'] ?? '';
$kategori_filter = $_GET['kategori'] ?? '';

// Get list tahun dari data penilaian (gunakan tahun sekarang jika tidak ada data)
$query_tahun = "SELECT DISTINCT YEAR(CURDATE()) as tahun";
$stmt_tahun = $conn->query($query_tahun);
$list_tahun = $stmt_tahun->fetchAll();

// Build query
$query = "SELECT pn.*, p.nama, p.nip, p.jabatan
          FROM tb_penilaian_pegawai pn
          INNER JOIN tb_pegawai p ON pn.id_pegawai = p.id_pegawai
          WHERE 1=1";

if($tahun_filter) {
    $query .= " AND YEAR(pn.tanggal_penilaian) = :tahun";
}
if($periode_filter) {
    $query .= " AND pn.periode = :periode";
}
if($kategori_filter) {
    $query .= " AND pn.kategori = :kategori";
}

$query .= " ORDER BY pn.id_penilaian DESC, p.nama ASC";

$stmt = $conn->prepare($query);

if($tahun_filter) {
    $stmt->bindParam(':tahun', $tahun_filter);
}
if($periode_filter) {
    $stmt->bindParam(':periode', $periode_filter);
}
if($kategori_filter) {
    $stmt->bindParam(':kategori', $kategori_filter);
}

$stmt->execute();
$data_penilaian = $stmt->fetchAll();

// Hitung statistik
$total_nilai = 0;
$count_kategori = [
    'Sangat Baik' => 0,
    'Baik' => 0,
    'Cukup' => 0,
    'Kurang' => 0
];

foreach($data_penilaian as $penilaian) {
    $total_nilai += $penilaian['total_nilai'];
    if(isset($count_kategori[$penilaian['kategori']])) {
        $count_kategori[$penilaian['kategori']]++;
    }
}

$avg_nilai = count($data_penilaian) > 0 ? $total_nilai / count($data_penilaian) : 0;

$base_url = '/simpeg_seruyan';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Laporan Data Penilaian - SIMPEG Kecamatan Seruyan Tengah</title>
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
    <h4 class="mb-0"><i class="ti ti-clipboard-check"></i> Laporan Data Penilaian</h4>
    <p class="text-muted">Laporan hasil penilaian kinerja pegawai Kecamatan Seruyan Tengah</p>
  </div>
  
  <!-- Filter Card -->
  <div class="col-lg-12 mb-3">
    <div class="card">
      <div class="card-body">
        <h6 class="card-title mb-3"><i class="ti ti-filter"></i> Filter Laporan</h6>
        <form method="GET" action="" class="row">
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
            <label class="form-label">Periode</label>
            <select name="periode" class="form-select">
              <option value="">Semua Periode</option>
              <option value="Semester 1" <?php echo $periode_filter == 'Semester 1' ? 'selected' : ''; ?>>Semester 1</option>
              <option value="Semester 2" <?php echo $periode_filter == 'Semester 2' ? 'selected' : ''; ?>>Semester 2</option>
              <option value="Tahunan" <?php echo $periode_filter == 'Tahunan' ? 'selected' : ''; ?>>Tahunan</option>
            </select>
          </div>
          
          <div class="col-md-3 mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select">
              <option value="">Semua Kategori</option>
              <option value="Sangat Baik" <?php echo $kategori_filter == 'Sangat Baik' ? 'selected' : ''; ?>>Sangat Baik</option>
              <option value="Baik" <?php echo $kategori_filter == 'Baik' ? 'selected' : ''; ?>>Baik</option>
              <option value="Cukup" <?php echo $kategori_filter == 'Cukup' ? 'selected' : ''; ?>>Cukup</option>
              <option value="Kurang" <?php echo $kategori_filter == 'Kurang' ? 'selected' : ''; ?>>Kurang</option>
            </select>
          </div>
          
          <div class="col-md-3 mb-3">
            <label class="form-label">&nbsp;</label>
            <div>
              <button type="submit" class="btn btn-primary me-2">
                <i class="ti ti-filter"></i> Terapkan Filter
              </button>
              <a href="penilaian" class="btn btn-light">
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
            <h5 class="mb-1">Total: <strong class="text-primary"><?php echo count($data_penilaian); ?></strong> Penilaian</h5>
            <small class="text-muted">
              <?php if($tahun_filter || $periode_filter || $kategori_filter): ?>
                <span class="badge bg-info">Filter Aktif</span>
              <?php else: ?>
                Menampilkan semua data penilaian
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
          <h4 style="margin: 0; font-weight: bold; text-decoration: underline;">LAPORAN DATA PENILAIAN KINERJA PEGAWAI</h4>
          <p style="margin: 5px 0;">KECAMATAN SERUYAN TENGAH</p>
          <?php if($tahun_filter || $periode_filter || $kategori_filter): ?>
          <p style="margin: 0; font-size: 13px;">
            <?php 
            $filter_text = [];
            if($tahun_filter) $filter_text[] = "Tahun: $tahun_filter";
            if($periode_filter) $filter_text[] = "Periode: $periode_filter";
            if($kategori_filter) $filter_text[] = "Kategori: $kategori_filter";
            echo "(" . implode(", ", $filter_text) . ")";
            ?>
          </p>
          <?php endif; ?>
        </div>
        
        <!-- TABEL DATA PENILAIAN -->
        <div class="table-responsive mb-4">
          <table class="table table-bordered" style="font-size: 11px;">
            <thead style="background-color: #f0f0f0;">
              <tr>
                <th width="3%" class="text-center">No</th>
                <th width="15%">Nama Pegawai</th>
                <th width="10%">NIP</th>
                <th width="10%">Jabatan</th>
                <th width="8%">Periode</th>
                <th width="7%" class="text-center">Kedisiplinan</th>
                <th width="7%" class="text-center">Kinerja</th>
                <th width="7%" class="text-center">Perilaku</th>
                <th width="7%" class="text-center">Total</th>
                <th width="10%">Kategori</th>
                <th width="12%">Evaluator</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              if(count($data_penilaian) > 0):
                $no = 1;
                foreach($data_penilaian as $penilaian): 
                  // Tentukan warna kategori
                  $kategori_color = '';
                  switch($penilaian['kategori']) {
                      case 'Sangat Baik': $kategori_color = 'color: green; font-weight: bold;'; break;
                      case 'Baik': $kategori_color = 'color: blue;'; break;
                      case 'Cukup': $kategori_color = 'color: orange;'; break;
                      case 'Kurang': $kategori_color = 'color: red;'; break;
                  }
              ?>
              <tr>
                <td class="text-center"><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($penilaian['nama']); ?></td>
                <td><?php echo htmlspecialchars($penilaian['nip'] ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($penilaian['jabatan'] ?: '-'); ?></td>
                <td><?php echo $penilaian['periode'] ?: '-'; ?></td>
                <td class="text-center"><?php echo $penilaian['kedisiplinan'] ?? 0; ?></td>
                <td class="text-center"><?php echo $penilaian['kinerja'] ?? 0; ?></td>
                <td class="text-center"><?php echo $penilaian['perilaku'] ?? 0; ?></td>
                <td class="text-center"><strong><?php echo $penilaian['total_nilai'] ?? 0; ?></strong></td>
                <td style="<?php echo $kategori_color; ?>"><?php echo $penilaian['kategori'] ?? '-'; ?></td>
                <td><?php echo htmlspecialchars($penilaian['evaluator'] ?: '-'); ?></td>
              </tr>
              <?php 
                endforeach;
              else:
              ?>
              <tr>
                <td colspan="11" class="text-center">Tidak ada data penilaian</td>
              </tr>
              <?php endif; ?>
            </tbody>
            <tfoot style="background-color: #f0f0f0;">
              <tr>
                <th colspan="7" class="text-end">RATA-RATA NILAI:</th>
                <th class="text-center"><?php echo number_format($avg_nilai, 1); ?></th>
                <th colspan="3" class="text-center"><?php echo count($data_penilaian); ?> Data</th>
              </tr>
            </tfoot>
          </table>
        </div>
        
        <!-- STATISTIK KATEGORI -->
        <div class="mb-4">
          <h6 style="font-weight: bold; margin-bottom: 10px;">Ringkasan Kategori Penilaian:</h6>
          <table style="width: 50%; font-size: 12px;">
            <tr>
              <td width="60%">Sangat Baik (≥ 90)</td>
              <td width="5%">:</td>
              <td><strong style="color: green;"><?php echo $count_kategori['Sangat Baik']; ?> Pegawai</strong></td>
            </tr>
            <tr>
              <td>Baik (80-89)</td>
              <td>:</td>
              <td><strong style="color: blue;"><?php echo $count_kategori['Baik']; ?> Pegawai</strong></td>
            </tr>
            <tr>
              <td>Cukup (70-79)</td>
              <td>:</td>
              <td><strong style="color: orange;"><?php echo $count_kategori['Cukup']; ?> Pegawai</strong></td>
            </tr>
            <tr>
              <td>Kurang (< 70)</td>
              <td>:</td>
              <td><strong style="color: red;"><?php echo $count_kategori['Kurang']; ?> Pegawai</strong></td>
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
