<?php
require_once __DIR__ . '/../../../models/Pengguna.php';
require_once __DIR__ . '/../../../models/Pegawai.php';

$id = (int)($_GET['id'] ?? 0);

$penggunaModel = new Pengguna();
$pegawaiModel = new Pegawai();

$pengguna = $penggunaModel->getById($id);

if(!$pengguna) {
    header("Location: index");
    exit();
}

// Get pegawai yang belum punya akun + pegawai current user
$data_pegawai = $pegawaiModel->getWithoutAccount();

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
          <h5 class="card-title mb-0">Edit Data Pengguna</h5>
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
        
        <form action="<?php echo $base_url; ?>/app/controllers/admin/PenggunaController" method="POST" id="formPengguna">
          <input type="hidden" name="action" value="update">
          <input type="hidden" name="id_pengguna" value="<?php echo $pengguna['id_pengguna']; ?>">
          
          <div class="row">
            <div class="col-md-12 mb-3">
              <h6 class="text-primary"><i class="ti ti-user"></i> Data Akun</h6>
              <hr>
            </div>
            
            <div class="col-md-12 mb-3">
              <label class="form-label">Pilih Pegawai</label>
              <select name="id_pegawai" class="form-select" id="pegawaiSelect">
                <option value="">- Tidak Terkait Pegawai -</option>
                
                <!-- Current pegawai if exists -->
                <?php if($pengguna['id_pegawai']): ?>
                <option value="<?php echo $pengguna['id_pegawai']; ?>" selected>
                  <?php echo htmlspecialchars($pengguna['nama_pegawai']); ?>
                  <?php echo $pengguna['nip'] ? '(NIP: ' . $pengguna['nip'] . ')' : ''; ?>
                </option>
                <?php endif; ?>
                
                <!-- Other available pegawai -->
                <?php foreach($data_pegawai as $pegawai): ?>
                <option value="<?php echo $pegawai['id_pegawai']; ?>" 
                        data-nip="<?php echo htmlspecialchars($pegawai['nip'] ?? ''); ?>"
                        data-nama="<?php echo htmlspecialchars($pegawai['nama']); ?>">
                  <?php echo htmlspecialchars($pegawai['nama']); ?> 
                  <?php echo $pegawai['nip'] ? '(NIP: ' . $pegawai['nip'] . ')' : ''; ?>
                </option>
                <?php endforeach; ?>
              </select>
              <small class="text-muted">Pegawai yang terhubung dengan akun ini</small>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Username <span class="text-danger">*</span></label>
              <input type="text" name="username" id="username" class="form-control" 
                     value="<?php echo htmlspecialchars($pengguna['username']); ?>" required>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" id="password" class="form-control" 
                     placeholder="Kosongkan jika tidak ingin mengubah password" minlength="6">
              <small class="text-muted">Isi hanya jika ingin mengubah password</small>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" 
                     value="<?php echo htmlspecialchars($pengguna['nama_lengkap'] ?: ''); ?>">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Role <span class="text-danger">*</span></label>
              <select name="role" class="form-select" required>
                <option value="">- Pilih Role -</option>
                <option value="Admin" <?php echo $pengguna['role'] == 'Admin' ? 'selected' : ''; ?>>Admin</option>
                <option value="Pegawai" <?php echo $pengguna['role'] == 'Pegawai' ? 'selected' : ''; ?>>Pegawai</option>
              </select>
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

<!-- Select2 CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('#pegawaiSelect').select2({
        theme: 'bootstrap-5',
        placeholder: '- Tidak Terkait Pegawai -',
        allowClear: true
    });
    
    // Validation
    $('#formPengguna').on('submit', function(e) {
        const username = $('#username').val();
        const password = $('#password').val();
        
        if(!username || username.trim() === '') {
            e.preventDefault();
            alert('Username harus diisi!');
            $('#username').focus();
            return false;
        }
        
        if(password && password.length < 6) {
            e.preventDefault();
            alert('Password minimal 6 karakter!');
            $('#password').focus();
            return false;
        }
        
        return true;
    });
});
</script>
