<?php
require_once __DIR__ . '/../../../models/Pegawai.php';

$pegawaiModel = new Pegawai();
$data_pegawai = $pegawaiModel->getAll();

$error = '';
if(isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

$base_url = '/simpeg_seruyan';
include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';
?>

<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h5 class="card-title mb-0">Tambah Penilaian Pegawai</h5>
          <a href="index" class="btn btn-secondary">
            <i class="ti ti-arrow-left"></i> Kembali
          </a>
        </div>
        
        <?php if($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?php echo $error; ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <div class="alert alert-info" role="alert">
          <strong><i class="ti ti-info-circle"></i> Informasi Penilaian:</strong><br>
          • Setiap aspek dinilai dengan skala 0-100<br>
          • Total Nilai = Kedisiplinan + Kinerja + Perilaku (Max: 300)<br>
          • Kategori otomatis: Sangat Baik (≥270), Baik (≥210), Cukup (≥150), Kurang (<150)
        </div>
        
        <form action="<?php echo $base_url; ?>/app/controllers/admin/PenilaianController" method="POST" id="formPenilaian">
          <input type="hidden" name="action" value="create">
          
          <div class="row">
            <div class="col-md-12 mb-3">
              <h6 class="text-primary"><i class="ti ti-user"></i> Data Pegawai</h6>
              <hr>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Pegawai <span class="text-danger">*</span></label>
              <select name="id_pegawai" class="form-select" id="pegawaiSelect" required>
                <option value="">- Pilih Pegawai -</option>
                <?php foreach($data_pegawai as $pegawai): ?>
                <option value="<?php echo $pegawai['id_pegawai']; ?>">
                  <?php echo htmlspecialchars($pegawai['nama']); ?> 
                  <?php echo $pegawai['nip'] ? '(NIP: ' . $pegawai['nip'] . ')' : ''; ?>
                  <?php echo $pegawai['jabatan'] ? ' - ' . $pegawai['jabatan'] : ''; ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Periode <span class="text-danger">*</span></label>
              <input type="month" name="periode" class="form-control" 
                     value="<?php echo date('Y-m'); ?>" required>
              <small class="text-muted">Bulan dan tahun penilaian</small>
            </div>
            
            <!-- Aspek Penilaian -->
            <div class="col-md-12 mt-3 mb-3">
              <h6 class="text-primary"><i class="ti ti-star"></i> Aspek Penilaian</h6>
              <hr>
            </div>
            
            <div class="col-md-4 mb-3">
              <label class="form-label">Kedisiplinan <span class="text-danger">*</span></label>
              <input type="number" name="kedisiplinan" id="kedisiplinan" class="form-control" 
                     min="0" max="100" value="0" required>
              <small class="text-muted">Nilai: 0-100</small>
            </div>
            
            <div class="col-md-4 mb-3">
              <label class="form-label">Kinerja <span class="text-danger">*</span></label>
              <input type="number" name="kinerja" id="kinerja" class="form-control" 
                     min="0" max="100" value="0" required>
              <small class="text-muted">Nilai: 0-100</small>
            </div>
            
            <div class="col-md-4 mb-3">
              <label class="form-label">Perilaku <span class="text-danger">*</span></label>
              <input type="number" name="perilaku" id="perilaku" class="form-control" 
                     min="0" max="100" value="0" required>
              <small class="text-muted">Nilai: 0-100</small>
            </div>
            
            <!-- Total & Kategori (Read-only, auto-calculate) -->
            <div class="col-md-12 mb-3">
              <div class="alert alert-light border">
                <div class="row align-items-center">
                  <div class="col-md-6">
                    <h5 class="mb-0">Total Nilai: <span id="totalNilai" class="text-primary">0</span> / 300</h5>
                  </div>
                  <div class="col-md-6 text-end">
                    <h5 class="mb-0">Kategori: <span id="kategoriText" class="badge bg-secondary">-</span></h5>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Evaluator & Catatan -->
            <div class="col-md-12 mt-3 mb-3">
              <h6 class="text-primary"><i class="ti ti-file-text"></i> Informasi Tambahan</h6>
              <hr>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Evaluator</label>
              <input type="text" name="evaluator" class="form-control" 
                     placeholder="Nama penilai">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Catatan</label>
              <textarea name="catatan" class="form-control" rows="3" 
                        placeholder="Catatan penilaian..."></textarea>
            </div>
            
            <div class="col-12">
              <hr class="my-4">
              <div class="d-flex justify-content-end gap-2">
                <a href="index" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-primary">
                  <i class="ti ti-device-floppy"></i> Simpan
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>

<!-- Select2 CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('#pegawaiSelect').select2({
        theme: 'bootstrap-5',
        placeholder: '- Pilih Pegawai -'
    });
    
    // Auto-calculate total dan kategori
    function calculateTotal() {
        const kedisiplinan = parseInt($('#kedisiplinan').val()) || 0;
        const kinerja = parseInt($('#kinerja').val()) || 0;
        const perilaku = parseInt($('#perilaku').val()) || 0;
        const total = kedisiplinan + kinerja + perilaku;
        
        $('#totalNilai').text(total);
        
        // Tentukan kategori
        let kategori = '';
        let badgeClass = 'secondary';
        
        if(total >= 270) {
            kategori = 'Sangat Baik';
            badgeClass = 'success';
        } else if(total >= 210) {
            kategori = 'Baik';
            badgeClass = 'primary';
        } else if(total >= 150) {
            kategori = 'Cukup';
            badgeClass = 'warning';
        } else {
            kategori = 'Kurang';
            badgeClass = 'danger';
        }
        
        $('#kategoriText').removeClass('bg-secondary bg-success bg-primary bg-warning bg-danger');
        $('#kategoriText').addClass('bg-' + badgeClass);
        $('#kategoriText').text(kategori);
    }
    
    // Trigger calculation on input change
    $('#kedisiplinan, #kinerja, #perilaku').on('input', calculateTotal);
    
    // Validasi
    $('#formPenilaian').on('submit', function(e) {
        const kedisiplinan = parseInt($('#kedisiplinan').val());
        const kinerja = parseInt($('#kinerja').val());
        const perilaku = parseInt($('#perilaku').val());
        
        if(kedisiplinan < 0 || kedisiplinan > 100 ||
           kinerja < 0 || kinerja > 100 ||
           perilaku < 0 || perilaku > 100) {
            e.preventDefault();
            alert('Setiap nilai harus antara 0-100!');
            return false;
        }
        
        return true;
    });
});
</script>
