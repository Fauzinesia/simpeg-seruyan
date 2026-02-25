<?php
require_once __DIR__ . '/../../../models/Penilaian.php';
require_once __DIR__ . '/../../../models/Pegawai.php';

$id = (int)($_GET['id'] ?? 0);

$penilaianModel = new Penilaian();
$pegawaiModel = new Pegawai();

$penilaian = $penilaianModel->getById($id);
$data_pegawai = $pegawaiModel->getAll();

if(!$penilaian) {
    header("Location: index");
    exit();
}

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
          <h5 class="card-title mb-0">Edit Penilaian Pegawai</h5>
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
        
        <form action="<?php echo $base_url; ?>/app/controllers/admin/PenilaianController" method="POST" id="formPenilaian">
          <input type="hidden" name="action" value="update">
          <input type="hidden" name="id_penilaian" value="<?php echo $penilaian['id_penilaian']; ?>">
          
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Pegawai <span class="text-danger">*</span></label>
              <select name="id_pegawai" class="form-select" id="pegawaiSelect" required>
                <?php foreach($data_pegawai as $pegawai): ?>
                <option value="<?php echo $pegawai['id_pegawai']; ?>" 
                        <?php echo $pegawai['id_pegawai'] == $penilaian['id_pegawai'] ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($pegawai['nama']); ?> 
                  <?php echo $pegawai['nip'] ? '(NIP: ' . $pegawai['nip'] . ')' : ''; ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Periode <span class="text-danger">*</span></label>
              <input type="month" name="periode" class="form-control" 
                     value="<?php echo $penilaian['periode']; ?>" required>
            </div>
            
            <div class="col-md-4 mb-3">
              <label class="form-label">Kedisiplinan <span class="text-danger">*</span></label>
              <input type="number" name="kedisiplinan" id="kedisiplinan" class="form-control" 
                     min="0" max="100" value="<?php echo $penilaian['kedisiplinan']; ?>" required>
            </div>
            
            <div class="col-md-4 mb-3">
              <label class="form-label">Kinerja <span class="text-danger">*</span></label>
              <input type="number" name="kinerja" id="kinerja" class="form-control" 
                     min="0" max="100" value="<?php echo $penilaian['kinerja']; ?>" required>
            </div>
            
            <div class="col-md-4 mb-3">
              <label class="form-label">Perilaku <span class="text-danger">*</span></label>
              <input type="number" name="perilaku" id="perilaku" class="form-control" 
                     min="0" max="100" value="<?php echo $penilaian['perilaku']; ?>" required>
            </div>
            
            <div class="col-md-12 mb-3">
              <div class="alert alert-light border">
                <div class="row">
                  <div class="col-md-6">
                    <h5>Total: <span id="totalNilai" class="text-primary"><?php echo $penilaian['total_nilai']; ?></span> / 300</h5>
                  </div>
                  <div class="col-md-6 text-end">
                    <h5>Kategori: <span id="kategoriText" class="badge bg-secondary"><?php echo $penilaian['kategori']; ?></span></h5>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Evaluator</label>
              <input type="text" name="evaluator" class="form-control" 
                     value="<?php echo htmlspecialchars($penilaian['evaluator'] ?: ''); ?>">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Catatan</label>
              <textarea name="catatan" class="form-control" rows="3"><?php echo htmlspecialchars($penilaian['catatan'] ?: ''); ?></textarea>
            </div>
            
            <div class="col-12">
              <hr class="my-4">
              <div class="d-flex justify-content-end gap-2">
                <a href="index" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-primary">
                  <i class="ti ti-device-floppy"></i> Update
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

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('#pegawaiSelect').select2({theme: 'bootstrap-5'});
    
    function calculateTotal() {
        const total = (parseInt($('#kedisiplinan').val()) || 0) + 
                     (parseInt($('#kinerja').val()) || 0) + 
                     (parseInt($('#perilaku').val()) || 0);
        
        $('#totalNilai').text(total);
        
        let kategori = '', badgeClass = 'secondary';
        if(total >= 270) { kategori = 'Sangat Baik'; badgeClass = 'success'; }
        else if(total >= 210) { kategori = 'Baik'; badgeClass = 'primary'; }
        else if(total >= 150) { kategori = 'Cukup'; badgeClass = 'warning'; }
        else { kategori = 'Kurang'; badgeClass = 'danger'; }
        
        $('#kategoriText').removeClass('bg-secondary bg-success bg-primary bg-warning bg-danger')
                         .addClass('bg-' + badgeClass).text(kategori);
    }
    
    $('#kedisiplinan, #kinerja, #perilaku').on('input', calculateTotal);
    calculateTotal(); // Initial calculate
});
</script>
