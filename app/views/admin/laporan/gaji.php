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
$bulan_filter = $_GET['bulan'] ?? '';
$tahun_filter = $_GET['tahun'] ?? '';
$status_filter = $_GET['status'] ?? '';

// Get list tahun & bulan
$query_periode = "SELECT DISTINCT tahun, bulan FROM tb_gaji ORDER BY tahun DESC, 
                  CASE 
                      WHEN bulan = 'January' THEN 1 WHEN bulan = 'February' THEN 2
                      WHEN bulan = 'March' THEN 3 WHEN bulan = 'April' THEN 4
                      WHEN bulan = 'May' THEN 5 WHEN bulan = 'June' THEN 6
                      WHEN bulan = 'July' THEN 7 WHEN bulan = 'August' THEN 8
                      WHEN bulan = 'September' THEN 9 WHEN bulan = 'October' THEN 10
                      WHEN bulan = 'November' THEN 11 WHEN bulan = 'December' THEN 12
                  END";
$stmt_periode = $conn->query($query_periode);
$list_periode = $stmt_periode->fetchAll();

// Get unique tahun untuk dropdown
$list_tahun = array_unique(array_column($list_periode, 'tahun'));

// Build query
$query = "SELECT g.*, p.nama, p.nip, p.jabatan
          FROM tb_gaji g
          INNER JOIN tb_pegawai p ON g.id_pegawai = p.id_pegawai
          WHERE 1=1";

if($bulan_filter) {
    $query .= " AND g.bulan = :bulan";
}
if($tahun_filter) {
    $query .= " AND g.tahun = :tahun";
}
if($status_filter) {
    $query .= " AND g.status_pembayaran = :status";
}

$query .= " ORDER BY g.tahun DESC, 
            CASE 
                WHEN g.bulan = 'January' THEN 1 WHEN g.bulan = 'February' THEN 2
                WHEN g.bulan = 'March' THEN 3 WHEN g.bulan = 'April' THEN 4
                WHEN g.bulan = 'May' THEN 5 WHEN g.bulan = 'June' THEN 6
                WHEN g.bulan = 'July' THEN 7 WHEN g.bulan = 'August' THEN 8
                WHEN g.bulan = 'September' THEN 9 WHEN g.bulan = 'October' THEN 10
                WHEN g.bulan = 'November' THEN 11 WHEN g.bulan = 'December' THEN 12
            END DESC, p.nama ASC";

$stmt = $conn->prepare($query);

if($bulan_filter) {
    $stmt->bindParam(':bulan', $bulan_filter);
}
if($tahun_filter) {
    $stmt->bindParam(':tahun', $tahun_filter);
}
if($status_filter) {
    $stmt->bindParam(':status', $status_filter);
}

$stmt->execute();
$data_gaji = $stmt->fetchAll();

// Hitung total
$total_gaji_pokok = 0;
$total_tunjangan = 0;
$total_potongan = 0;
$total_gaji_bersih = 0;

foreach($data_gaji as $gaji) {
    $total_gaji_pokok += $gaji['gaji_pokok'];
    $total_tunjangan += $gaji['tunjangan'];
    $total_potongan += $gaji['potongan'];
    $total_gaji_bersih += $gaji['total_gaji'];
}

$base_url = '/simpeg_seruyan';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Laporan Data Gaji - SIMPEG Kecamatan Seruyan Tengah</title>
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
    <h4 class="mb-0"><i class="ti ti-wallet"></i> Laporan Data Gaji</h4>
    <p class="text-muted">Laporan penggajian pegawai Kecamatan Seruyan Tengah</p>
  </div>
  
  <!-- Filter Card -->
  <div class="col-lg-12 mb-3">
    <div class="card">
      <div class="card-body">
        <h6 class="card-title mb-3"><i class="ti ti-filter"></i> Filter Laporan</h6>
        <form method="GET" action="" class="row">
          <div class="col-md-3 mb-3">
            <label class="form-label">Bulan</label>
            <select name="bulan" class="form-select">
              <option value="">Semua Bulan</option>
              <option value="January" <?php echo $bulan_filter == 'January' ? 'selected' : ''; ?>>Januari</option>
              <option value="February" <?php echo $bulan_filter == 'February' ? 'selected' : ''; ?>>Februari</option>
              <option value="March" <?php echo $bulan_filter == 'March' ? 'selected' : ''; ?>>Maret</option>
              <option value="April" <?php echo $bulan_filter == 'April' ? 'selected' : ''; ?>>April</option>
              <option value="May" <?php echo $bulan_filter == 'May' ? 'selected' : ''; ?>>Mei</option>
              <option value="June" <?php echo $bulan_filter == 'June' ? 'selected' : ''; ?>>Juni</option>
              <option value="July" <?php echo $bulan_filter == 'July' ? 'selected' : ''; ?>>Juli</option>
              <option value="August" <?php echo $bulan_filter == 'August' ? 'selected' : ''; ?>>Agustus</option>
              <option value="September" <?php echo $bulan_filter == 'September' ? 'selected' : ''; ?>>September</option>
              <option value="October" <?php echo $bulan_filter == 'October' ? 'selected' : ''; ?>>Oktober</option>
              <option value="November" <?php echo $bulan_filter == 'November' ? 'selected' : ''; ?>>November</option>
              <option value="December" <?php echo $bulan_filter == 'December' ? 'selected' : ''; ?>>Desember</option>
            </select>
          </div>
          
          <div class="col-md-3 mb-3">
            <label class="form-label">Tahun</label>
            <select name="tahun" class="form-select">
              <option value="">Semua Tahun</option>
              <?php foreach($list_tahun as $tahun): ?>
              <option value="<?php echo $tahun; ?>" <?php echo $tahun_filter == $tahun ? 'selected' : ''; ?>>
                <?php echo $tahun; ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="col-md-3 mb-3">
            <label class="form-label">Status Pembayaran</label>
            <select name="status" class="form-select">
              <option value="">Semua Status</option>
              <option value="Dibayar" <?php echo $status_filter == 'Dibayar' ? 'selected' : ''; ?>>Dibayar</option>
              <option value="Belum Dibayar" <?php echo $status_filter == 'Belum Dibayar' ? 'selected' : ''; ?>>Belum Dibayar</option>
            </select>
          </div>
          
          <div class="col-md-3 mb-3">
            <label class="form-label">&nbsp;</label>
            <div>
              <button type="submit" class="btn btn-primary me-2">
                <i class="ti ti-filter"></i> Terapkan Filter
              </button>
              <a href="gaji" class="btn btn-light">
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
            <h5 class="mb-1">Total: <strong class="text-primary"><?php echo count($data_gaji); ?></strong> Data Gaji</h5>
            <small class="text-muted">
              <?php if($bulan_filter || $tahun_filter || $status_filter): ?>
                <span class="badge bg-info">Filter Aktif</span>
              <?php else: ?>
                Menampilkan semua data gaji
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
          <h4 style="margin: 0; font-weight: bold; text-decoration: underline;">LAPORAN DATA GAJI PEGAWAI</h4>
          <p style="margin: 5px 0;">KECAMATAN SERUYAN TENGAH</p>
          <?php if($bulan_filter || $tahun_filter || $status_filter): ?>
          <p style="margin: 0; font-size: 13px;">
            <?php 
            $filter_text = [];
            if($bulan_filter) $filter_text[] = "Bulan: $bulan_filter";
            if($tahun_filter) $filter_text[] = "Tahun: $tahun_filter";
            if($status_filter) $filter_text[] = "Status: $status_filter";
            echo "(" . implode(", ", $filter_text) . ")";
            ?>
          </p>
          <?php endif; ?>
        </div>
        
        <!-- TABEL DATA GAJI -->
        <div class="table-responsive mb-4">
          <table class="table table-bordered" style="font-size: 11px;">
            <thead style="background-color: #f0f0f0;">
              <tr>
                <th width="3%" class="text-center" rowspan="2">No</th>
                <th width="12%" rowspan="2">Nama Pegawai</th>
                <th width="10%" rowspan="2">NIP</th>
                <th width="8%" rowspan="2">Periode</th>
                <th colspan="3" class="text-center">Rincian Gaji (Rp)</th>
                <th width="12%" rowspan="2" class="text-center">Total Gaji (Rp)</th>
                <th width="8%" rowspan="2" class="text-center">Status</th>
              </tr>
              <tr>
                <th width="10%" class="text-center">Gaji Pokok</th>
                <th width="10%" class="text-center">Tunjangan</th>
                <th width="10%" class="text-center">Potongan</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              if(count($data_gaji) > 0):
                $no = 1;
                foreach($data_gaji as $gaji): 
              ?>
              <tr>
                <td class="text-center"><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($gaji['nama']); ?></td>
                <td><?php echo htmlspecialchars($gaji['nip'] ?: '-'); ?></td>
                <td><?php echo $gaji['bulan'] . ' ' . $gaji['tahun']; ?></td>
                <td class="text-end"><?php echo number_format($gaji['gaji_pokok'], 0, ',', '.'); ?></td>
                <td class="text-end"><?php echo number_format($gaji['tunjangan'], 0, ',', '.'); ?></td>
                <td class="text-end"><?php echo number_format($gaji['potongan'], 0, ',', '.'); ?></td>
                <td class="text-end"><strong><?php echo number_format($gaji['total_gaji'], 0, ',', '.'); ?></strong></td>
                <td class="text-center">
                  <span style="<?php echo $gaji['status_pembayaran'] == 'Dibayar' ? 'color: green;' : 'color: orange;'; ?>">
                    <?php echo $gaji['status_pembayaran']; ?>
                  </span>
                </td>
              </tr>
              <?php 
                endforeach;
              else:
              ?>
              <tr>
                <td colspan="9" class="text-center">Tidak ada data gaji</td>
              </tr>
              <?php endif; ?>
            </tbody>
            <tfoot style="background-color: #f0f0f0;">
              <tr>
                <th colspan="4" class="text-end">TOTAL:</th>
                <th class="text-end"><?php echo number_format($total_gaji_pokok, 0, ',', '.'); ?></th>
                <th class="text-end"><?php echo number_format($total_tunjangan, 0, ',', '.'); ?></th>
                <th class="text-end"><?php echo number_format($total_potongan, 0, ',', '.'); ?></th>
                <th class="text-end"><strong><?php echo number_format($total_gaji_bersih, 0, ',', '.'); ?></strong></th>
                <th class="text-center"><?php echo count($data_gaji); ?> Slip</th>
              </tr>
            </tfoot>
          </table>
        </div>
        
        <!-- TANDA TANGAN -->
        <div class="row mt-5">
          <div class="col-6">
            <p style="margin: 0;"><strong>Mengetahui,</strong></p>
            <p style="margin: 0;"><strong>Camat Seruyan Tengah</strong></p>
            <br><br><br><br>
            <p style="margin: 0; text-decoration: underline;"><strong>[Nama Camat]</strong></p>
            <p style="margin: 0;">NIP. [NIP Camat]</p>
          </div>
          <div class="col-6 text-center">
            <p style="margin: 0;">Seruyan Tengah, <?php echo date('d F Y'); ?></p>
            <p style="margin: 0;"><strong>Bendahara</strong></p>
            <br><br><br><br>
            <p style="margin: 0; text-decoration: underline;"><strong>[Nama Bendahara]</strong></p>
            <p style="margin: 0;">NIP. [NIP Bendahara]</p>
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
