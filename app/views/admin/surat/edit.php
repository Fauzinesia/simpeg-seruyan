<?php
require_once __DIR__ . '/../../../models/Surat.php';

$id = $_GET['id'] ?? 0;

$suratModel = new Surat();
$surat = $suratModel->getById($id);

if(!$surat) {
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
          <h5 class="card-title mb-0">Edit Data Surat</h5>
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
        
        <form action="<?php echo $base_url; ?>/app/controllers/admin/SuratController" method="POST" enctype="multipart/form-data" id="formSurat">
          <input type="hidden" name="action" value="update">
          <input type="hidden" name="id_surat" value="<?php echo $surat['id_surat']; ?>">
          
          <div class="row">
            <!-- Jenis Surat -->
            <div class="col-md-12 mb-3">
              <h6 class="text-primary"><i class="ti ti-file-text"></i> Informasi Surat</h6>
              <hr>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Jenis Surat <span class="text-danger">*</span></label>
              <select name="jenis_surat" id="jenis_surat" class="form-select" required>
                <option value="">- Pilih Jenis -</option>
                <option value="Masuk" <?php echo $surat['jenis_surat'] == 'Masuk' ? 'selected' : ''; ?>>Surat Masuk</option>
                <option value="Keluar" <?php echo $surat['jenis_surat'] == 'Keluar' ? 'selected' : ''; ?>>Surat Keluar</option>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Nomor Surat</label>
              <input type="text" name="nomor_surat" class="form-control" value="<?php echo htmlspecialchars($surat['nomor_surat'] ?: ''); ?>">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Surat</label>
              <input type="date" name="tanggal_surat" class="form-control" value="<?php echo $surat['tanggal_surat'] ?: ''; ?>">
            </div>
            
            <div class="col-md-6 mb-3" id="tanggal_terima_group">
              <label class="form-label">Tanggal Terima</label>
              <input type="date" name="tanggal_terima" class="form-control" value="<?php echo $surat['tanggal_terima'] ?: ''; ?>">
              <small class="text-muted">Khusus untuk Surat Masuk</small>
            </div>
            
            <!-- Asal/Tujuan Surat -->
            <div class="col-md-12 mt-3 mb-3">
              <h6 class="text-primary"><i class="ti ti-users"></i> Pengirim & Penerima</h6>
              <hr>
            </div>
            
            <div class="col-md-6 mb-3" id="asal_surat_group">
              <label class="form-label">Asal Surat</label>
              <input type="text" name="asal_surat" class="form-control" value="<?php echo htmlspecialchars($surat['asal_surat'] ?: ''); ?>">
              <small class="text-muted">Untuk Surat Masuk</small>
            </div>
            
            <div class="col-md-6 mb-3" id="tujuan_surat_group">
              <label class="form-label">Tujuan Surat</label>
              <input type="text" name="tujuan_surat" class="form-control" value="<?php echo htmlspecialchars($surat['tujuan_surat'] ?: ''); ?>">
              <small class="text-muted">Untuk Surat Keluar</small>
            </div>
            
            <div class="col-md-6 mb-3" id="penandatangan_group">
              <label class="form-label">Penandatangan</label>
              <input type="text" name="penandatangan" class="form-control" value="<?php echo htmlspecialchars($surat['penandatangan'] ?: ''); ?>">
              <small class="text-muted">Untuk Surat Keluar</small>
            </div>
            
            <div class="col-md-6 mb-3" id="status_disposisi_group">
              <label class="form-label">Status Disposisi</label>
              <select name="status_disposisi" class="form-select">
                <option value="Belum" <?php echo $surat['status_disposisi'] == 'Belum' ? 'selected' : ''; ?>>Belum</option>
                <option value="Sudah" <?php echo $surat['status_disposisi'] == 'Sudah' ? 'selected' : ''; ?>>Sudah</option>
              </select>
              <small class="text-muted">Untuk Surat Masuk</small>
            </div>
            
            <!-- Konten Surat -->
            <div class="col-md-12 mt-3 mb-3">
              <h6 class="text-primary"><i class="ti ti-text"></i> Konten Surat</h6>
              <hr>
            </div>
            
            <div class="col-md-12 mb-3">
              <label class="form-label">Perihal</label>
              <input type="text" name="perihal" class="form-control" value="<?php echo htmlspecialchars($surat['perihal'] ?: ''); ?>">
            </div>
            
            <div class="col-md-12 mb-3">
              <label class="form-label">Isi Surat</label>
              <textarea name="isi_surat" class="form-control" rows="5"><?php echo htmlspecialchars($surat['isi_surat'] ?: ''); ?></textarea>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Upload File Surat</label>
              <input type="file" name="file_surat" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
              <small class="text-muted">Kosongkan jika tidak ingin mengubah file</small>
              
              <?php if($surat['file_surat']): ?>
              <div class="mt-2">
                <div class="alert alert-info py-2">
                  <i class="ti ti-file"></i> File saat ini: 
                  <a href="<?php echo $base_url; ?>/uploads/surat/<?php echo $surat['file_surat']; ?>" target="_blank" class="alert-link">
                    <?php echo $surat['file_surat']; ?>
                  </a>
                </div>
              </div>
              <?php endif; ?>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Keterangan</label>
              <textarea name="keterangan" class="form-control" rows="3"><?php echo htmlspecialchars($surat['keterangan'] ?: ''); ?></textarea>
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

<script>
$(document).ready(function() {
    // Function to toggle fields
    function toggleFields() {
        const jenis = $('#jenis_surat').val();
        
        // Hide all conditional fields first
        $('#tanggal_terima_group').hide();
        $('#asal_surat_group').hide();
        $('#tujuan_surat_group').hide();
        $('#penandatangan_group').hide();
        $('#status_disposisi_group').hide();
        
        if(jenis === 'Masuk') {
            $('#tanggal_terima_group').show();
            $('#asal_surat_group').show();
            $('#status_disposisi_group').show();
        } else if(jenis === 'Keluar') {
            $('#tujuan_surat_group').show();
            $('#penandatangan_group').show();
        }
    }
    
    // Initial toggle on page load
    toggleFields();
    
    // Toggle on change
    $('#jenis_surat').on('change', toggleFields);
    
    // Validation
    $('#formSurat').on('submit', function(e) {
        const jenis = $('#jenis_surat').val();
        
        if(!jenis) {
            e.preventDefault();
            alert('Silakan pilih jenis surat terlebih dahulu!');
            $('#jenis_surat').focus();
            return false;
        }
        
        return true;
    });
});
</script>
