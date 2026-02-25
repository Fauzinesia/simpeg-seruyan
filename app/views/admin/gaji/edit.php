<?php
require_once __DIR__ . '/../../../models/Gaji.php';
require_once __DIR__ . '/../../../models/Pegawai.php';

$id = $_GET['id'] ?? 0;

$gajiModel = new Gaji();
$pegawaiModel = new Pegawai();

$gaji = $gajiModel->getById($id);
$data_pegawai = $pegawaiModel->getAll();

if(!$gaji) {
    header("Location: index");
    exit();
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';

$bulan_list = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
?>

<div class="row">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">Edit Data Gaji</h5>
        
        <form action="<?php echo $base_url; ?>/app/controllers/admin/GajiController" method="POST">
          <input type="hidden" name="action" value="update">
          <input type="hidden" name="id_gaji" value="<?php echo $gaji['id_gaji']; ?>">
          
          <div class="row">
            <div class="col-md-12 mb-3">
              <label class="form-label">Pegawai <span class="text-danger">*</span></label>
              <select name="id_pegawai" class="form-select" required>
                <?php foreach($data_pegawai as $pegawai): ?>
                <option value="<?php echo $pegawai['id_pegawai']; ?>" <?php echo $gaji['id_pegawai'] == $pegawai['id_pegawai'] ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($pegawai['nip'] ?? '-'); ?> - <?php echo htmlspecialchars($pegawai['nama']); ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Bulan <span class="text-danger">*</span></label>
              <select name="bulan" class="form-select" required>
                <?php foreach($bulan_list as $bulan): ?>
                <option value="<?php echo $bulan; ?>" <?php echo $gaji['bulan'] == $bulan ? 'selected' : ''; ?>><?php echo $bulan; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Tahun <span class="text-danger">*</span></label>
              <select name="tahun" class="form-select" required>
                <?php for($y = date('Y'); $y >= 2020; $y--): ?>
                <option value="<?php echo $y; ?>" <?php echo $gaji['tahun'] == $y ? 'selected' : ''; ?>><?php echo $y; ?></option>
                <?php endfor; ?>
              </select>
            </div>
            
            <div class="col-md-12 mb-3">
              <label class="form-label">Gaji Pokok <span class="text-danger">*</span></label>
              <input type="number" name="gaji_pokok" id="gaji_pokok" class="form-control" value="<?php echo $gaji['gaji_pokok']; ?>" step="0.01" required>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Tunjangan</label>
              <input type="number" name="tunjangan" id="tunjangan" class="form-control" value="<?php echo $gaji['tunjangan']; ?>" step="0.01">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Potongan</label>
              <input type="number" name="potongan" id="potongan" class="form-control" value="<?php echo $gaji['potongan']; ?>" step="0.01">
            </div>
            
            <div class="col-md-12 mb-3">
              <div class="alert alert-info">
                <strong>Total Gaji:</strong> <span id="total_gaji" class="fs-5">Rp <?php echo number_format($gaji['total_gaji'], 0, ',', '.'); ?></span>
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Status Pembayaran <span class="text-danger">*</span></label>
              <select name="status_pembayaran" id="status_pembayaran" class="form-select" required>
                <option value="Belum Dibayar" <?php echo $gaji['status_pembayaran'] == 'Belum Dibayar' ? 'selected' : ''; ?>>Belum Dibayar</option>
                <option value="Dibayar" <?php echo $gaji['status_pembayaran'] == 'Dibayar' ? 'selected' : ''; ?>>Dibayar</option>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Pembayaran</label>
              <input type="date" name="tanggal_pembayaran" id="tanggal_pembayaran" class="form-control" value="<?php echo $gaji['tanggal_pembayaran']; ?>">
            </div>
            
            <div class="col-md-12 mb-3">
              <label class="form-label">Metode Pembayaran</label>
              <select name="metode_pembayaran" class="form-select">
                <option value="">- Pilih Metode -</option>
                <option value="Transfer Bank" <?php echo $gaji['metode_pembayaran'] == 'Transfer Bank' ? 'selected' : ''; ?>>Transfer Bank</option>
                <option value="Tunai" <?php echo $gaji['metode_pembayaran'] == 'Tunai' ? 'selected' : ''; ?>>Tunai</option>
                <option value="Cek" <?php echo $gaji['metode_pembayaran'] == 'Cek' ? 'selected' : ''; ?>>Cek</option>
              </select>
            </div>
            
            <div class="col-md-12 mb-3">
              <label class="form-label">Keterangan</label>
              <textarea name="keterangan" class="form-control" rows="3"><?php echo htmlspecialchars($gaji['keterangan'] ?? ''); ?></textarea>
            </div>
          </div>
          
          <div class="mt-4">
            <button type="submit" class="btn btn-primary">
              <i class="ti ti-device-floppy"></i> Update
            </button>
            <a href="index" class="btn btn-secondary">
              <i class="ti ti-arrow-left"></i> Kembali
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
  
  <div class="col-lg-4">
    <div class="card bg-light-primary">
      <div class="card-body">
        <h6 class="mb-3"><i class="ti ti-info-circle"></i> Info Pegawai</h6>
        <p class="mb-1"><strong>Nama:</strong> <?php echo htmlspecialchars($gaji['nama']); ?></p>
        <p class="mb-1"><strong>NIP:</strong> <?php echo htmlspecialchars($gaji['nip'] ?? '-'); ?></p>
        <p class="mb-1"><strong>Jabatan:</strong> <?php echo htmlspecialchars($gaji['jabatan'] ?? '-'); ?></p>
        <p class="mb-0"><strong>Status:</strong> <?php echo $gaji['status_kepegawaian']; ?></p>
      </div>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>

<script>
$(document).ready(function() {
    function hitungTotal() {
        let gajiPokok = parseFloat($('#gaji_pokok').val()) || 0;
        let tunjangan = parseFloat($('#tunjangan').val()) || 0;
        let potongan = parseFloat($('#potongan').val()) || 0;
        
        let total = (gajiPokok + tunjangan) - potongan;
        $('#total_gaji').text('Rp ' + total.toLocaleString('id-ID'));
    }
    
    $('#gaji_pokok, #tunjangan, #potongan').on('input', hitungTotal);
    
    $('#status_pembayaran').change(function() {
        if($(this).val() == 'Dibayar') {
            $('#tanggal_pembayaran').prop('required', true);
        } else {
            $('#tanggal_pembayaran').prop('required', false);
        }
    });
});
</script>
