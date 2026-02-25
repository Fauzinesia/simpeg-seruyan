<?php
require_once __DIR__ . '/../../../models/Pegawai.php';

$pegawaiModel = new Pegawai();
$data_pegawai = $pegawaiModel->getAll();

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';

$bulan_list = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
?>

<div class="row">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">Tambah Data Gaji</h5>
        
        <form action="<?php echo $base_url; ?>/app/controllers/admin/GajiController" method="POST" id="formGaji">
          <input type="hidden" name="action" value="create">
          
          <div class="row">
            <div class="col-md-12 mb-3">
              <label class="form-label">Pegawai <span class="text-danger">*</span></label>
              <select name="id_pegawai" class="form-select" required>
                <option value="">- Pilih Pegawai -</option>
                <?php foreach($data_pegawai as $pegawai): ?>
                <option value="<?php echo $pegawai['id_pegawai']; ?>">
                  <?php echo htmlspecialchars($pegawai['nip'] ?? '-'); ?> - <?php echo htmlspecialchars($pegawai['nama']); ?> (<?php echo $pegawai['status_kepegawaian']; ?>)
                </option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Bulan <span class="text-danger">*</span></label>
              <select name="bulan" class="form-select" required>
                <option value="">- Pilih Bulan -</option>
                <?php foreach($bulan_list as $bulan): ?>
                <option value="<?php echo $bulan; ?>"><?php echo $bulan; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Tahun <span class="text-danger">*</span></label>
              <select name="tahun" class="form-select" required>
                <option value="">- Pilih Tahun -</option>
                <?php for($y = date('Y'); $y >= 2020; $y--): ?>
                <option value="<?php echo $y; ?>" <?php echo $y == date('Y') ? 'selected' : ''; ?>><?php echo $y; ?></option>
                <?php endfor; ?>
              </select>
            </div>
            
            <div class="col-md-12 mb-3">
              <label class="form-label">Gaji Pokok <span class="text-danger">*</span></label>
              <input type="number" name="gaji_pokok" id="gaji_pokok" class="form-control" step="0.01" required>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Tunjangan</label>
              <input type="number" name="tunjangan" id="tunjangan" class="form-control" value="0" step="0.01">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Potongan</label>
              <input type="number" name="potongan" id="potongan" class="form-control" value="0" step="0.01">
            </div>
            
            <div class="col-md-12 mb-3">
              <div class="alert alert-info">
                <strong>Total Gaji:</strong> <span id="total_gaji" class="fs-5">Rp 0</span>
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Status Pembayaran <span class="text-danger">*</span></label>
              <select name="status_pembayaran" id="status_pembayaran" class="form-select" required>
                <option value="Belum Dibayar">Belum Dibayar</option>
                <option value="Dibayar">Dibayar</option>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Pembayaran</label>
              <input type="date" name="tanggal_pembayaran" id="tanggal_pembayaran" class="form-control">
            </div>
            
            <div class="col-md-12 mb-3">
              <label class="form-label">Metode Pembayaran</label>
              <select name="metode_pembayaran" class="form-select">
                <option value="">- Pilih Metode -</option>
                <option value="Transfer Bank">Transfer Bank</option>
                <option value="Tunai">Tunai</option>
                <option value="Cek">Cek</option>
              </select>
            </div>
            
            <div class="col-md-12 mb-3">
              <label class="form-label">Keterangan</label>
              <textarea name="keterangan" class="form-control" rows="3"></textarea>
            </div>
          </div>
          
          <div class="mt-4">
            <button type="submit" class="btn btn-primary">
              <i class="ti ti-device-floppy"></i> Simpan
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
    <div class="card bg-light-info">
      <div class="card-body">
        <h6 class="mb-3"><i class="ti ti-info-circle"></i> Informasi</h6>
        <ul class="mb-0 small">
          <li>Total Gaji akan dihitung otomatis: (Gaji Pokok + Tunjangan) - Potongan</li>
          <li>Pastikan tidak ada duplikat data gaji untuk pegawai yang sama pada bulan/tahun yang sama</li>
          <li>Tanggal pembayaran wajib diisi jika status "Dibayar"</li>
        </ul>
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
