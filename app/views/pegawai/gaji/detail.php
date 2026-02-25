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
$id_gaji = (int)($_GET['id'] ?? 0);

if(!$id_pegawai || !$id_gaji) {
    header("Location: /simpeg_seruyan/app/views/pegawai/gaji/index");
    exit();
}

// Get data gaji dengan join pegawai
$query = "SELECT g.*, p.nama, p.nip, p.jabatan, 
          b.nama_bidang, pk.nama_pangkat, pk.golongan
          FROM tb_gaji g
          INNER JOIN tb_pegawai p ON g.id_pegawai = p.id_pegawai
          LEFT JOIN tb_bidang b ON p.id_bidang = b.id_bidang
          LEFT JOIN tb_pangkat pk ON p.id_pangkat = pk.id_pangkat
          WHERE g.id_gaji = :id_gaji AND g.id_pegawai = :id_pegawai";

$stmt = $conn->prepare($query);
$stmt->bindParam(':id_gaji', $id_gaji);
$stmt->bindParam(':id_pegawai', $id_pegawai);
$stmt->execute();
$gaji = $stmt->fetch();

if(!$gaji) {
    $_SESSION['error'] = "Data gaji tidak ditemukan!";
    header("Location: /simpeg_seruyan/app/views/pegawai/gaji/index");
    exit();
}

$base_url = '/simpeg_seruyan';
$is_print = isset($_GET['print']);

if(!$is_print) {
    include '../../layouts/header.php';
    include '../../layouts/sidebar.php';
    include '../../layouts/navbar.php';
}
?>

<?php if(!$is_print): ?>
<style>
@media print {
    .no-print {
        display: none !important;
    }
}
</style>

<div class="row no-print">
  <div class="col-lg-12 mb-3">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h4 class="mb-0"><i class="ti ti-file-text"></i> Detail Slip Gaji</h4>
        <p class="text-muted mb-0"><?php echo $gaji['bulan'] . ' ' . $gaji['tahun']; ?></p>
      </div>
      <div>
        <a href="index" class="btn btn-secondary me-2">
          <i class="ti ti-arrow-left"></i> Kembali
        </a>
        <button onclick="window.print()" class="btn btn-primary">
          <i class="ti ti-printer"></i> Cetak
        </button>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Slip Gaji -->
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body" style="padding: 40px;">
        <!-- Header Slip -->
        <div class="text-center mb-4 pb-3 border-bottom">
          <img src="<?php echo $base_url; ?>/assets/images/logos/logo-kecamatan.png" 
               alt="Logo" height="80" class="mb-3"
               onerror="this.style.display='none'">
          <h3 class="mb-1"><strong>PEMERINTAH KABUPATEN SERUYAN</strong></h3>
          <h4 class="mb-1"><strong>KECAMATAN SERUYAN TENGAH</strong></h4>
          <p class="mb-0">Jl. [Alamat Kantor Kecamatan]</p>
          <p class="mb-0">Telp: [No Telpon] | Email: [Email]</p>
        </div>
        
        <div class="text-center mb-4">
          <h4 class="mb-1"><strong><u>SLIP GAJI PEGAWAI</u></strong></h4>
          <p class="mb-0">Bulan: <strong><?php echo $gaji['bulan'] . ' ' . $gaji['tahun']; ?></strong></p>
        </div>
        
        <!-- Data Pegawai -->
        <div class="row mb-4">
          <div class="col-md-6">
            <table class="table table-borderless" style="margin-bottom: 0;">
              <tr>
                <td width="40%">Nama</td>
                <td width="5%">:</td>
                <td><strong><?php echo htmlspecialchars($gaji['nama']); ?></strong></td>
              </tr>
              <tr>
                <td>NIP</td>
                <td>:</td>
                <td><strong><?php echo htmlspecialchars($gaji['nip'] ?: '-'); ?></strong></td>
              </tr>
              <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td><strong><?php echo htmlspecialchars($gaji['jabatan'] ?: '-'); ?></strong></td>
              </tr>
            </table>
          </div>
          <div class="col-md-6">
            <table class="table table-borderless" style="margin-bottom: 0;">
              <tr>
                <td width="40%">Bidang</td>
                <td width="5%">:</td>
                <td><strong><?php echo htmlspecialchars($gaji['nama_bidang'] ?: '-'); ?></strong></td>
              </tr>
              <tr>
                <td>Pangkat/Gol</td>
                <td>:</td>
                <td><strong><?php echo htmlspecialchars($gaji['nama_pangkat'] ?: '-'); ?> / <?php echo htmlspecialchars($gaji['golongan'] ?: '-'); ?></strong></td>
              </tr>
              <tr>
                <td>Periode</td>
                <td>:</td>
                <td><strong><?php echo $gaji['bulan'] . ' ' . $gaji['tahun']; ?></strong></td>
              </tr>
            </table>
          </div>
        </div>
        
        <!-- Rincian Gaji -->
        <div class="table-responsive mb-4">
          <table class="table table-bordered">
            <thead class="table-light">
              <tr>
                <th width="10%" class="text-center">No</th>
                <th width="50%">Uraian</th>
                <th width="40%" class="text-end">Jumlah (Rp)</th>
              </tr>
            </thead>
            <tbody>
              <!-- Penghasilan -->
              <tr>
                <td colspan="3" class="table-secondary"><strong>A. PENGHASILAN</strong></td>
              </tr>
              <tr>
                <td class="text-center">1</td>
                <td>Gaji Pokok</td>
                <td class="text-end"><strong>Rp <?php echo number_format($gaji['gaji_pokok'], 0, ',', '.'); ?></strong></td>
              </tr>
              <tr>
                <td class="text-center">2</td>
                <td>Tunjangan</td>
                <td class="text-end text-success"><strong>Rp <?php echo number_format($gaji['tunjangan'], 0, ',', '.'); ?></strong></td>
              </tr>
              <tr>
                <td colspan="2" class="text-end"><strong>Jumlah Penghasilan Bruto</strong></td>
                <td class="text-end table-light"><strong>Rp <?php echo number_format($gaji['gaji_pokok'] + $gaji['tunjangan'], 0, ',', '.'); ?></strong></td>
              </tr>
              
              <!-- Potongan -->
              <tr>
                <td colspan="3" class="table-secondary"><strong>B. POTONGAN</strong></td>
              </tr>
              <tr>
                <td class="text-center">1</td>
                <td>Potongan</td>
                <td class="text-end text-danger"><strong>Rp <?php echo number_format($gaji['potongan'], 0, ',', '.'); ?></strong></td>
              </tr>
              <tr>
                <td colspan="2" class="text-end"><strong>Jumlah Potongan</strong></td>
                <td class="text-end table-light"><strong>Rp <?php echo number_format($gaji['potongan'], 0, ',', '.'); ?></strong></td>
              </tr>
              
              <!-- Total -->
              <tr class="table-primary">
                <td colspan="2" class="text-end"><h5 class="mb-0"><strong>TOTAL GAJI BERSIH</strong></h5></td>
                <td class="text-end"><h5 class="mb-0"><strong>Rp <?php echo number_format($gaji['total_gaji'], 0, ',', '.'); ?></strong></h5></td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <!-- Terbilang -->
        <div class="alert alert-light border mb-4">
          <strong>Terbilang:</strong> 
          <em><?php 
          require_once __DIR__ . '/../../../helpers/Terbilang.php';
          echo terbilang($gaji['total_gaji']) . ' Rupiah';
          ?></em>
        </div>
        
        <!-- Status Pembayaran -->
        <div class="mb-4">
          <strong>Status Pembayaran:</strong>
          <span class="badge bg-<?php echo $gaji['status_pembayaran'] == 'Dibayar' ? 'success' : 'warning'; ?> ms-2 px-3 py-2">
            <?php echo $gaji['status_pembayaran']; ?>
          </span>
        </div>
        
        <!-- TTD -->
        <div class="row mt-5 pt-4">
          <div class="col-6"></div>
          <div class="col-6 text-center">
            <p class="mb-1">Seruyan Tengah, <?php echo date('d F Y'); ?></p>
            <p class="mb-5"><strong>Bendahara</strong></p>
            <br><br>
            <p class="mb-0"><strong><u>[Nama Bendahara]</u></strong></p>
            <p class="mb-0">NIP. [NIP Bendahara]</p>
          </div>
        </div>
        
        <!-- Footer -->
        <div class="mt-5 pt-4 border-top text-center">
          <small class="text-muted">
            Slip gaji ini dicetak dari Sistem Informasi Manajemen Pegawai (SIMPEG) Kecamatan Seruyan Tengah<br>
            Dicetak pada: <?php echo date('d F Y H:i:s'); ?>
          </small>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if(!$is_print): ?>
<?php include '../../layouts/footer.php'; ?>
<?php endif; ?>

<style>
@media print {
    body {
        margin: 0;
        padding: 20px;
    }
    .card {
        box-shadow: none !important;
        border: none !important;
    }
    .card-body {
        padding: 20px !important;
    }
    @page {
        size: A4;
        margin: 1cm;
    }
}
</style>
