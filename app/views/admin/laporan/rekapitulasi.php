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
$tahun_filter = $_GET['tahun'] ?? date('Y');

// === REKAPITULASI PEGAWAI ===
$query_pegawai = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status_kepegawaian = 'PNS' THEN 1 ELSE 0 END) as total_pns,
    SUM(CASE WHEN status_kepegawaian = 'PPPK' THEN 1 ELSE 0 END) as total_pppk,
    SUM(CASE WHEN status_kepegawaian = 'Honorer' THEN 1 ELSE 0 END) as total_honorer,
    SUM(CASE WHEN status_aktif = 'Aktif' THEN 1 ELSE 0 END) as total_aktif,
    SUM(CASE WHEN status_aktif = 'Nonaktif' THEN 1 ELSE 0 END) as total_nonaktif,
    SUM(CASE WHEN jenis_kelamin = 'L' THEN 1 ELSE 0 END) as total_laki,
    SUM(CASE WHEN jenis_kelamin = 'P' THEN 1 ELSE 0 END) as total_perempuan
    FROM tb_pegawai";
$stmt_pegawai = $conn->query($query_pegawai);
$data_pegawai = $stmt_pegawai->fetch();

// Pegawai by Bidang
$query_bidang = "SELECT b.nama_bidang, COUNT(p.id_pegawai) as total
                 FROM tb_bidang b
                 LEFT JOIN tb_pegawai p ON b.id_bidang = p.id_bidang
                 GROUP BY b.id_bidang, b.nama_bidang
                 ORDER BY b.nama_bidang";
$stmt_bidang = $conn->query($query_bidang);
$data_bidang = $stmt_bidang->fetchAll();

// === REKAPITULASI GAJI ===
$query_gaji = "SELECT 
    COUNT(*) as total_slip,
    SUM(gaji_pokok) as total_gaji_pokok,
    SUM(tunjangan) as total_tunjangan,
    SUM(potongan) as total_potongan,
    SUM(total_gaji) as total_gaji_bersih,
    SUM(CASE WHEN status_pembayaran = 'Dibayar' THEN 1 ELSE 0 END) as total_dibayar,
    SUM(CASE WHEN status_pembayaran = 'Belum Dibayar' THEN 1 ELSE 0 END) as total_belum_dibayar
    FROM tb_gaji
    WHERE tahun = :tahun";
$stmt_gaji = $conn->prepare($query_gaji);
$stmt_gaji->bindParam(':tahun', $tahun_filter);
$stmt_gaji->execute();
$data_gaji = $stmt_gaji->fetch();

// Average gaji
$avg_gaji = $data_gaji['total_slip'] > 0 ? $data_gaji['total_gaji_bersih'] / $data_gaji['total_slip'] : 0;

// === REKAPITULASI PENILAIAN ===
$query_penilaian = "SELECT 
    COUNT(*) as total_penilaian,
    SUM(CASE WHEN kategori = 'Sangat Baik' THEN 1 ELSE 0 END) as total_sangat_baik,
    SUM(CASE WHEN kategori = 'Baik' THEN 1 ELSE 0 END) as total_baik,
    SUM(CASE WHEN kategori = 'Cukup' THEN 1 ELSE 0 END) as total_cukup,
    SUM(CASE WHEN kategori = 'Kurang' THEN 1 ELSE 0 END) as total_kurang,
    AVG(total_nilai) as rata_nilai,
    SUM(CASE WHEN periode = 'Semester 1' THEN 1 ELSE 0 END) as total_sem1,
    SUM(CASE WHEN periode = 'Semester 2' THEN 1 ELSE 0 END) as total_sem2,
    SUM(CASE WHEN periode = 'Tahunan' THEN 1 ELSE 0 END) as total_tahunan
    FROM tb_penilaian_pegawai";
$stmt_penilaian = $conn->query($query_penilaian);
$data_penilaian = $stmt_penilaian->fetch();

// === REKAPITULASI SURAT ===
$query_surat = "SELECT 
    COUNT(*) as total_surat,
    SUM(CASE WHEN jenis_surat = 'Masuk' THEN 1 ELSE 0 END) as total_masuk,
    SUM(CASE WHEN jenis_surat = 'Keluar' THEN 1 ELSE 0 END) as total_keluar,
    SUM(CASE WHEN status_disposisi = 'Sudah' THEN 1 ELSE 0 END) as total_sudah_disposisi,
    SUM(CASE WHEN status_disposisi = 'Belum' THEN 1 ELSE 0 END) as total_belum_disposisi
    FROM tb_surat
    WHERE YEAR(tanggal_surat) = :tahun";
$stmt_surat = $conn->prepare($query_surat);
$stmt_surat->bindParam(':tahun', $tahun_filter);
$stmt_surat->execute();
$data_surat = $stmt_surat->fetch();

// Get list tahun untuk filter
$query_tahun = "SELECT DISTINCT YEAR(tanggal_surat) as tahun 
                FROM tb_surat 
                WHERE tanggal_surat IS NOT NULL
                UNION
                SELECT DISTINCT tahun FROM tb_gaji
                ORDER BY tahun DESC";
$stmt_tahun = $conn->query($query_tahun);
$list_tahun = $stmt_tahun->fetchAll();

// Jika tidak ada data, tambahkan tahun sekarang
if(empty($list_tahun)) {
    $list_tahun = [['tahun' => date('Y')]];
}

$base_url = '/simpeg_seruyan';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Laporan Rekapitulasi - SIMPEG Kecamatan Seruyan Tengah</title>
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
        @page {
            size: A4 portrait;
            margin: 1.5cm;
        }
    }
    .section-title {
        background-color: #f0f0f0;
        padding: 8px 12px;
        font-weight: bold;
        margin-top: 20px;
        margin-bottom: 10px;
        border-left: 4px solid #007bff;
    }
  </style>
</head>
<body>

<div class="row no-print">
  <div class="col-lg-12 mb-3">
    <h4 class="mb-0"><i class="ti ti-chart-pie"></i> Laporan Rekapitulasi</h4>
    <p class="text-muted">Ringkasan keseluruhan data SIMPEG Kecamatan Seruyan Tengah</p>
  </div>
  
  <!-- Filter Card -->
  <div class="col-lg-12 mb-3">
    <div class="card">
      <div class="card-body">
        <h6 class="card-title mb-3"><i class="ti ti-filter"></i> Filter Laporan</h6>
        <form method="GET" action="" class="row">
          <div class="col-md-3 mb-3">
            <label class="form-label">Tahun Periode</label>
            <select name="tahun" class="form-select">
              <?php foreach($list_tahun as $tahun): ?>
              <option value="<?php echo $tahun['tahun']; ?>" <?php echo $tahun_filter == $tahun['tahun'] ? 'selected' : ''; ?>>
                <?php echo $tahun['tahun']; ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="col-md-3 mb-3">
            <label class="form-label">&nbsp;</label>
            <div>
              <button type="submit" class="btn btn-primary me-2">
                <i class="ti ti-filter"></i> Terapkan Filter
              </button>
              <a href="rekapitulasi" class="btn btn-light">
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
            <h5 class="mb-1">Periode: <strong class="text-primary">Tahun <?php echo $tahun_filter; ?></strong></h5>
            <small class="text-muted">Rekapitulasi data pegawai, gaji, penilaian, dan surat</small>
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
          <h4 style="margin: 0; font-weight: bold; text-decoration: underline;">LAPORAN REKAPITULASI</h4>
          <p style="margin: 5px 0;">SISTEM INFORMASI MANAJEMEN PEGAWAI</p>
          <p style="margin: 0; font-size: 13px;">KECAMATAN SERUYAN TENGAH</p>
          <p style="margin: 5px 0; font-size: 13px;"><strong>Periode: Tahun <?php echo $tahun_filter; ?></strong></p>
        </div>
        
        <!-- 1. REKAPITULASI PEGAWAI -->
        <div class="section-title">
          <i class="ti ti-users"></i> I. REKAPITULASI DATA PEGAWAI
        </div>
        
        <table class="table table-bordered" style="font-size: 12px; margin-bottom: 20px;">
          <tbody>
            <tr>
              <td width="5%" class="text-center"><strong>1</strong></td>
              <td width="50%">Total Pegawai Keseluruhan</td>
              <td width="5%" class="text-center">:</td>
              <td class="text-end"><strong><?php echo $data_pegawai['total']; ?> Orang</strong></td>
            </tr>
            <tr style="background-color: #f9f9f9;">
              <td colspan="4"><strong>Berdasarkan Status Kepegawaian:</strong></td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">PNS (Pegawai Negeri Sipil)</td>
              <td class="text-center">:</td>
              <td class="text-end"><?php echo $data_pegawai['total_pns']; ?> Orang</td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">PPPK (Pegawai Pemerintah dengan Perjanjian Kerja)</td>
              <td class="text-center">:</td>
              <td class="text-end"><?php echo $data_pegawai['total_pppk']; ?> Orang</td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Honorer</td>
              <td class="text-center">:</td>
              <td class="text-end"><?php echo $data_pegawai['total_honorer']; ?> Orang</td>
            </tr>
            <tr style="background-color: #f9f9f9;">
              <td colspan="4"><strong>Berdasarkan Status Aktif:</strong></td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Pegawai Aktif</td>
              <td class="text-center">:</td>
              <td class="text-end"><?php echo $data_pegawai['total_aktif']; ?> Orang</td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Pegawai Nonaktif</td>
              <td class="text-center">:</td>
              <td class="text-end"><?php echo $data_pegawai['total_nonaktif']; ?> Orang</td>
            </tr>
            <tr style="background-color: #f9f9f9;">
              <td colspan="4"><strong>Berdasarkan Jenis Kelamin:</strong></td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Laki-laki</td>
              <td class="text-center">:</td>
              <td class="text-end"><?php echo $data_pegawai['total_laki']; ?> Orang</td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Perempuan</td>
              <td class="text-center">:</td>
              <td class="text-end"><?php echo $data_pegawai['total_perempuan']; ?> Orang</td>
            </tr>
            <tr style="background-color: #f9f9f9;">
              <td colspan="4"><strong>Berdasarkan Bidang:</strong></td>
            </tr>
            <?php foreach($data_bidang as $bidang): ?>
            <tr>
              <td></td>
              <td style="padding-left: 30px;"><?php echo htmlspecialchars($bidang['nama_bidang']); ?></td>
              <td class="text-center">:</td>
              <td class="text-end"><?php echo $bidang['total']; ?> Orang</td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        
        <!-- 2. REKAPITULASI GAJI -->
        <div class="section-title">
          <i class="ti ti-wallet"></i> II. REKAPITULASI PENGGAJIAN (Tahun <?php echo $tahun_filter; ?>)
        </div>
        
        <table class="table table-bordered" style="font-size: 12px; margin-bottom: 20px;">
          <tbody>
            <tr>
              <td width="5%" class="text-center"><strong>1</strong></td>
              <td width="50%">Total Slip Gaji Diterbitkan</td>
              <td width="5%" class="text-center">:</td>
              <td class="text-end"><strong><?php echo $data_gaji['total_slip'] ?? 0; ?> Slip</strong></td>
            </tr>
            <tr>
              <td class="text-center"><strong>2</strong></td>
              <td>Total Gaji Pokok</td>
              <td class="text-center">:</td>
              <td class="text-end">Rp <?php echo number_format($data_gaji['total_gaji_pokok'] ?? 0, 0, ',', '.'); ?></td>
            </tr>
            <tr>
              <td class="text-center"><strong>3</strong></td>
              <td>Total Tunjangan</td>
              <td class="text-center">:</td>
              <td class="text-end">Rp <?php echo number_format($data_gaji['total_tunjangan'] ?? 0, 0, ',', '.'); ?></td>
            </tr>
            <tr>
              <td class="text-center"><strong>4</strong></td>
              <td>Total Potongan</td>
              <td class="text-center">:</td>
              <td class="text-end">Rp <?php echo number_format($data_gaji['total_potongan'] ?? 0, 0, ',', '.'); ?></td>
            </tr>
            <tr style="background-color: #fff9e6;">
              <td class="text-center"><strong>5</strong></td>
              <td><strong>Total Gaji Bersih (Take Home Pay)</strong></td>
              <td class="text-center">:</td>
              <td class="text-end"><strong>Rp <?php echo number_format($data_gaji['total_gaji_bersih'] ?? 0, 0, ',', '.'); ?></strong></td>
            </tr>
            <tr>
              <td class="text-center"><strong>6</strong></td>
              <td>Rata-rata Gaji per Pegawai</td>
              <td class="text-center">:</td>
              <td class="text-end">Rp <?php echo number_format($avg_gaji, 0, ',', '.'); ?></td>
            </tr>
            <tr style="background-color: #f9f9f9;">
              <td colspan="4"><strong>Status Pembayaran:</strong></td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Sudah Dibayar</td>
              <td class="text-center">:</td>
              <td class="text-end" style="color: green;"><strong><?php echo $data_gaji['total_dibayar'] ?? 0; ?> Slip</strong></td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Belum Dibayar</td>
              <td class="text-center">:</td>
              <td class="text-end" style="color: orange;"><strong><?php echo $data_gaji['total_belum_dibayar'] ?? 0; ?> Slip</strong></td>
            </tr>
          </tbody>
        </table>
        
        <!-- 3. REKAPITULASI PENILAIAN -->
        <div class="section-title">
          <i class="ti ti-clipboard-check"></i> III. REKAPITULASI PENILAIAN KINERJA
        </div>
        
        <table class="table table-bordered" style="font-size: 12px; margin-bottom: 20px;">
          <tbody>
            <tr>
              <td width="5%" class="text-center"><strong>1</strong></td>
              <td width="50%">Total Penilaian Dilakukan</td>
              <td width="5%" class="text-center">:</td>
              <td class="text-end"><strong><?php echo $data_penilaian['total_penilaian'] ?? 0; ?> Penilaian</strong></td>
            </tr>
            <tr>
              <td class="text-center"><strong>2</strong></td>
              <td>Rata-rata Nilai Keseluruhan</td>
              <td class="text-center">:</td>
              <td class="text-end"><strong><?php echo number_format($data_penilaian['rata_nilai'] ?? 0, 1); ?></strong></td>
            </tr>
            <tr style="background-color: #f9f9f9;">
              <td colspan="4"><strong>Berdasarkan Kategori:</strong></td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Sangat Baik (≥ 270)</td>
              <td class="text-center">:</td>
              <td class="text-end" style="color: green;"><strong><?php echo $data_penilaian['total_sangat_baik'] ?? 0; ?> Pegawai</strong></td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Baik (240-269)</td>
              <td class="text-center">:</td>
              <td class="text-end" style="color: blue;"><strong><?php echo $data_penilaian['total_baik'] ?? 0; ?> Pegawai</strong></td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Cukup (210-239)</td>
              <td class="text-center">:</td>
              <td class="text-end" style="color: orange;"><strong><?php echo $data_penilaian['total_cukup'] ?? 0; ?> Pegawai</strong></td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Kurang (< 210)</td>
              <td class="text-center">:</td>
              <td class="text-end" style="color: red;"><strong><?php echo $data_penilaian['total_kurang'] ?? 0; ?> Pegawai</strong></td>
            </tr>
            <tr style="background-color: #f9f9f9;">
              <td colspan="4"><strong>Berdasarkan Periode:</strong></td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Semester 1</td>
              <td class="text-center">:</td>
              <td class="text-end"><?php echo $data_penilaian['total_sem1'] ?? 0; ?> Penilaian</td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Semester 2</td>
              <td class="text-center">:</td>
              <td class="text-end"><?php echo $data_penilaian['total_sem2'] ?? 0; ?> Penilaian</td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Tahunan</td>
              <td class="text-center">:</td>
              <td class="text-end"><?php echo $data_penilaian['total_tahunan'] ?? 0; ?> Penilaian</td>
            </tr>
          </tbody>
        </table>
        
        <!-- 4. REKAPITULASI SURAT -->
        <div class="section-title">
          <i class="ti ti-mail"></i> IV. REKAPITULASI PERSURATAN (Tahun <?php echo $tahun_filter; ?>)
        </div>
        
        <table class="table table-bordered" style="font-size: 12px; margin-bottom: 20px;">
          <tbody>
            <tr>
              <td width="5%" class="text-center"><strong>1</strong></td>
              <td width="50%">Total Surat</td>
              <td width="5%" class="text-center">:</td>
              <td class="text-end"><strong><?php echo $data_surat['total_surat'] ?? 0; ?> Surat</strong></td>
            </tr>
            <tr style="background-color: #f9f9f9;">
              <td colspan="4"><strong>Berdasarkan Jenis:</strong></td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Surat Masuk</td>
              <td class="text-center">:</td>
              <td class="text-end" style="color: blue;"><strong><?php echo $data_surat['total_masuk'] ?? 0; ?> Surat</strong></td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Surat Keluar</td>
              <td class="text-center">:</td>
              <td class="text-end" style="color: green;"><strong><?php echo $data_surat['total_keluar'] ?? 0; ?> Surat</strong></td>
            </tr>
            <tr style="background-color: #f9f9f9;">
              <td colspan="4"><strong>Berdasarkan Status Disposisi:</strong></td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Sudah Disposisi</td>
              <td class="text-center">:</td>
              <td class="text-end" style="color: green;"><strong><?php echo $data_surat['total_sudah_disposisi'] ?? 0; ?> Surat</strong></td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-left: 30px;">Belum Disposisi</td>
              <td class="text-center">:</td>
              <td class="text-end" style="color: orange;"><strong><?php echo $data_surat['total_belum_disposisi'] ?? 0; ?> Surat</strong></td>
            </tr>
          </tbody>
        </table>
        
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
