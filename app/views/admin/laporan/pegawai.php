<?php
session_start();
require_once __DIR__ . '/../../../config/koneksi.php';
require_once __DIR__ . '/../../../models/Pegawai.php';

if(!isset($_SESSION['id_pengguna']) || $_SESSION['role'] != 'Admin') {
    header("Location: /simpeg_seruyan/login");
    exit();
}

$database = new Database();
$conn = $database->getConnection();

$pegawaiModel = new Pegawai();

// Get filters
$status_filter = $_GET['status'] ?? '';
$bidang_filter = $_GET['bidang'] ?? '';
$kepegawaian_filter = $_GET['kepegawaian'] ?? '';

// Build query
$query = "SELECT p.*, b.nama_bidang, pk.nama_pangkat, pk.golongan
          FROM tb_pegawai p
          LEFT JOIN tb_bidang b ON p.id_bidang = b.id_bidang
          LEFT JOIN tb_pangkat pk ON p.id_pangkat = pk.id_pangkat
          WHERE 1=1";

if($status_filter) {
    $query .= " AND p.status_aktif = :status";
}
if($bidang_filter) {
    $query .= " AND p.id_bidang = :bidang";
}
if($kepegawaian_filter) {
    $query .= " AND p.status_kepegawaian = :kepegawaian";
}

$query .= " ORDER BY p.nama ASC";

$stmt = $conn->prepare($query);

if($status_filter) {
    $stmt->bindParam(':status', $status_filter);
}
if($bidang_filter) {
    $stmt->bindParam(':bidang', $bidang_filter);
}
if($kepegawaian_filter) {
    $stmt->bindParam(':kepegawaian', $kepegawaian_filter);
}

$stmt->execute();
$data_pegawai = $stmt->fetchAll();

// Get list bidang untuk filter
$query_bidang = "SELECT * FROM tb_bidang ORDER BY nama_bidang";
$stmt_bidang = $conn->query($query_bidang);
$list_bidang = $stmt_bidang->fetchAll();

$base_url = '/simpeg_seruyan';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Laporan Data Pegawai - SIMPEG Kecamatan Seruyan Tengah</title>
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
    <h4 class="mb-0"><i class="ti ti-file-text"></i> Laporan Data Pegawai</h4>
    <p class="text-muted">Laporan daftar pegawai Kecamatan Seruyan Tengah</p>
  </div>
  
  <!-- Filter Card -->
  <div class="col-lg-12 mb-3">
    <div class="card">
      <div class="card-body">
        <h6 class="card-title mb-3"><i class="ti ti-filter"></i> Filter Laporan</h6>
        <form method="GET" action="" class="row">
          <div class="col-md-3 mb-3">
            <label class="form-label">Status Kepegawaian</label>
            <select name="kepegawaian" class="form-select">
              <option value="">Semua</option>
              <option value="PNS" <?php echo $kepegawaian_filter == 'PNS' ? 'selected' : ''; ?>>PNS</option>
              <option value="PPPK" <?php echo $kepegawaian_filter == 'PPPK' ? 'selected' : ''; ?>>PPPK</option>
              <option value="Honorer" <?php echo $kepegawaian_filter == 'Honorer' ? 'selected' : ''; ?>>Honorer</option>
            </select>
          </div>
          
          <div class="col-md-3 mb-3">
            <label class="form-label">Bidang</label>
            <select name="bidang" class="form-select">
              <option value="">Semua Bidang</option>
              <?php foreach($list_bidang as $bidang): ?>
              <option value="<?php echo $bidang['id_bidang']; ?>" <?php echo $bidang_filter == $bidang['id_bidang'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($bidang['nama_bidang']); ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="col-md-3 mb-3">
            <label class="form-label">Status Aktif</label>
            <select name="status" class="form-select">
              <option value="">Semua Status</option>
              <option value="Aktif" <?php echo $status_filter == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
              <option value="Tidak Aktif" <?php echo $status_filter == 'Tidak Aktif' ? 'selected' : ''; ?>>Tidak Aktif</option>
            </select>
          </div>
          
          <div class="col-md-3 mb-3">
            <label class="form-label">&nbsp;</label>
            <div>
              <button type="submit" class="btn btn-primary me-2">
                <i class="ti ti-filter"></i> Terapkan Filter
              </button>
              <a href="pegawai" class="btn btn-light">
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
            <h5 class="mb-1">Total: <strong class="text-primary"><?php echo count($data_pegawai); ?></strong> Pegawai</h5>
            <small class="text-muted">
              <?php if($kepegawaian_filter || $bidang_filter || $status_filter): ?>
                <span class="badge bg-info">Filter Aktif</span>
              <?php else: ?>
                Menampilkan semua data pegawai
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
          <h4 style="margin: 0; font-weight: bold; text-decoration: underline;">LAPORAN DATA PEGAWAI</h4>
          <p style="margin: 5px 0;">KECAMATAN SERUYAN TENGAH</p>
          <?php if($kepegawaian_filter || $bidang_filter || $status_filter): ?>
          <p style="margin: 0; font-size: 13px;">
            <?php 
            $filter_text = [];
            if($kepegawaian_filter) $filter_text[] = "Status: $kepegawaian_filter";
            if($bidang_filter) {
                $bidang_name = '';
                foreach($list_bidang as $b) {
                    if($b['id_bidang'] == $bidang_filter) {
                        $bidang_name = $b['nama_bidang'];
                        break;
                    }
                }
                $filter_text[] = "Bidang: $bidang_name";
            }
            if($status_filter) $filter_text[] = "Status: $status_filter";
            echo "(" . implode(", ", $filter_text) . ")";
            ?>
          </p>
          <?php endif; ?>
        </div>
        
        <!-- TABEL DATA PEGAWAI -->
        <div class="table-responsive mb-4">
          <table class="table table-bordered" style="font-size: 12px;">
            <thead style="background-color: #f0f0f0;">
              <tr>
                <th width="3%" class="text-center">No</th>
                <th width="10%">NIP</th>
                <th width="17%">Nama</th>
                <th width="10%">Jabatan</th>
                <th width="12%">Bidang</th>
                <th width="10%">Pangkat/Gol</th>
                <th width="8%">Status Kep.</th>
                <th width="8%">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              if(count($data_pegawai) > 0):
                $no = 1;
                foreach($data_pegawai as $pegawai): 
              ?>
              <tr>
                <td class="text-center"><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($pegawai['nip'] ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($pegawai['nama']); ?></td>
                <td><?php echo htmlspecialchars($pegawai['jabatan'] ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($pegawai['nama_bidang'] ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($pegawai['nama_pangkat'] ?: '-'); ?> / <?php echo htmlspecialchars($pegawai['golongan'] ?: '-'); ?></td>
                <td><?php echo $pegawai['status_kepegawaian']; ?></td>
                <td class="text-center">
                  <span style="<?php echo $pegawai['status_aktif'] == 'Aktif' ? 'color: green;' : 'color: red;'; ?>">
                    <?php echo $pegawai['status_aktif']; ?>
                  </span>
                </td>
              </tr>
              <?php 
                endforeach;
              else:
              ?>
              <tr>
                <td colspan="8" class="text-center">Tidak ada data pegawai</td>
              </tr>
              <?php endif; ?>
            </tbody>
            <tfoot style="background-color: #f0f0f0;">
              <tr>
                <th colspan="7" class="text-end">TOTAL PEGAWAI:</th>
                <th class="text-center"><?php echo count($data_pegawai); ?></th>
              </tr>
            </tfoot>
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
