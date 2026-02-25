<?php
require_once __DIR__ . '/../../../models/Pegawai.php';

$pegawaiModel = new Pegawai();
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
          <h5 class="card-title mb-0">Tambah Data Pengguna</h5>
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
        
        <?php if(empty($data_pegawai)): ?>
        <div class="alert alert-warning" role="alert">
          <h5 class="alert-heading"><i class="ti ti-alert-triangle"></i> Tidak Ada Pegawai Tersedia</h5>
          <p class="mb-2">Semua pegawai aktif sudah memiliki akun pengguna.</p>
          <hr>
          <p class="mb-0">
            Silakan <a href="<?php echo $base_url; ?>/app/views/admin/pegawai/create" class="alert-link">tambah pegawai baru</a> 
            terlebih dahulu atau cek status akun pegawai yang sudah ada.
          </p>
        </div>
        <?php endif; ?>
        
        <div class="alert alert-info" role="alert">
          <strong><i class="ti ti-info-circle"></i> Informasi:</strong> 
          Pilih pegawai terlebih dahulu, username dan nama lengkap akan terisi otomatis dari data pegawai.
        </div>
        
        <form action="<?php echo $base_url; ?>/app/controllers/admin/PenggunaController" method="POST" id="formPengguna" <?php echo empty($data_pegawai) ? 'style="display:none;"' : ''; ?>>
          <input type="hidden" name="action" value="create">
          
          <div class="row">
            <div class="col-md-12 mb-3">
              <h6 class="text-primary"><i class="ti ti-user"></i> Data Akun</h6>
              <hr>
            </div>
            
            <div class="col-md-12 mb-3">
              <label class="form-label">Pilih Pegawai</label>
              <select name="id_pegawai" class="form-select" id="pegawaiSelect">
                <option value="">- Pilih Pegawai -</option>
                <?php foreach($data_pegawai as $pegawai): ?>
                <option value="<?php echo $pegawai['id_pegawai']; ?>" 
                        data-nip="<?php echo htmlspecialchars($pegawai['nip'] ?? ''); ?>"
                        data-nama="<?php echo htmlspecialchars($pegawai['nama']); ?>">
                  <?php echo htmlspecialchars($pegawai['nama']); ?> 
                  <?php echo $pegawai['nip'] ? '(NIP: ' . $pegawai['nip'] . ')' : ''; ?>
                  <?php echo $pegawai['jabatan'] ? ' - ' . $pegawai['jabatan'] : ''; ?>
                </option>
                <?php endforeach; ?>
              </select>
              <small class="text-muted">Opsional - Kosongkan jika ingin membuat akun tanpa pegawai</small>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Username <span class="text-danger">*</span></label>
              <input type="text" name="username" id="username" class="form-control" 
                     placeholder="Username untuk login" required>
              <small class="text-muted">Username otomatis terisi dari NIP/Nama pegawai (bisa diedit)</small>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Password <span class="text-danger">*</span></label>
              <input type="password" name="password" id="password" class="form-control" 
                     placeholder="Minimal 6 karakter" required minlength="6" value="pegawai123">
              <small class="text-muted">Default: pegawai123 (dapat diubah saat login)</small>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" 
                     placeholder="Nama lengkap pengguna">
              <small class="text-muted">Otomatis terisi dari data pegawai</small>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Role <span class="text-danger">*</span></label>
              <select name="role" id="roleSelect" class="form-select" required>
                <option value="">- Pilih Role -</option>
                <option value="Admin">Admin</option>
                <option value="Pegawai" selected>Pegawai</option>
              </select>
              <small class="text-muted">Admin: Akses penuh, Pegawai: Akses terbatas</small>
              <small id="pegawaiRequired" class="text-danger d-block mt-1">
                <i class="ti ti-alert-circle"></i> Role Pegawai wajib terhubung dengan data pegawai
              </small>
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
        placeholder: '- Pilih Pegawai (Opsional) -',
        allowClear: true
    });
    
    // Auto-fill form saat pegawai dipilih
    $('#pegawaiSelect').on('change', function() {
        const selected = $(this).find(':selected');
        const nip = selected.data('nip');
        const nama = selected.data('nama');
        
        if(nip || nama) {
            // Generate username dari NIP atau nama
            let username = '';
            if(nip) {
                username = nip.replace(/\s+/g, '').toLowerCase();
            } else {
                username = nama.replace(/\s+/g, '').toLowerCase();
            }
            
            $('#username').val(username);
            $('#nama_lengkap').val(nama);
            
            // Set password default
            if(nip) {
                $('#password').val(nip.replace(/\s+/g, ''));
            }
        } else {
            // Reset jika tidak ada pegawai dipilih
            $('#username').val('');
            $('#nama_lengkap').val('');
            $('#password').val('pegawai123');
        }
    });
    
    // Toggle validasi pegawai berdasarkan role
    $('#roleSelect').on('change', function() {
        const role = $(this).val();
        if(role === 'Pegawai') {
            $('#pegawaiRequired').show();
            $('#pegawaiSelect').parent().find('label').html('Pilih Pegawai <span class="text-danger">*</span>');
        } else {
            $('#pegawaiRequired').hide();
            $('#pegawaiSelect').parent().find('label').html('Pilih Pegawai');
        }
    });
    
    // Validation
    $('#formPengguna').on('submit', function(e) {
        const username = $('#username').val();
        const password = $('#password').val();
        const role = $('#roleSelect').val();
        const id_pegawai = $('#pegawaiSelect').val();
        
        if(!username || username.trim() === '') {
            e.preventDefault();
            alert('Username harus diisi!');
            $('#username').focus();
            return false;
        }
        
        if(password.length < 6) {
            e.preventDefault();
            alert('Password minimal 6 karakter!');
            $('#password').focus();
            return false;
        }
        
        // Validasi pegawai wajib untuk role Pegawai
        if(role === 'Pegawai' && !id_pegawai) {
            e.preventDefault();
            alert('Role Pegawai wajib terhubung dengan data pegawai!\nSilakan pilih pegawai terlebih dahulu.');
            $('#pegawaiSelect').focus();
            return false;
        }
        
        return true;
    });
});
</script>
