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
$id_pengguna = $_SESSION['id_pengguna'];

if(!$id_pegawai) {
    header("Location: /simpeg_seruyan/app/views/pegawai/dashboard/index");
    exit();
}

// Get data pegawai
$query = "SELECT p.*, b.nama_bidang, pk.nama_pangkat, pk.golongan,
          u.username, u.nama_lengkap as nama_user
          FROM tb_pegawai p
          LEFT JOIN tb_bidang b ON p.id_bidang = b.id_bidang
          LEFT JOIN tb_pangkat pk ON p.id_pangkat = pk.id_pangkat
          LEFT JOIN tb_pengguna u ON p.id_pegawai = u.id_pegawai
          WHERE p.id_pegawai = :id_pegawai";
$stmt = $conn->prepare($query);
$stmt->bindParam(':id_pegawai', $id_pegawai);
$stmt->execute();
$pegawai = $stmt->fetch();

if(!$pegawai) {
    $_SESSION['error'] = "Data pegawai tidak ditemukan!";
    header("Location: /simpeg_seruyan/app/views/pegawai/dashboard/index");
    exit();
}

$success = '';
$error = '';
if(isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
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
  <div class="col-lg-12 mb-3">
    <h4 class="mb-0"><i class="ti ti-user-circle"></i> Profil Saya</h4>
    <p class="text-muted">Kelola informasi profil dan akun Anda</p>
  </div>
  
  <?php if($success): ?>
  <div class="col-lg-12">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="ti ti-check"></i> <?php echo $success; ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  </div>
  <?php endif; ?>
  
  <?php if($error): ?>
  <div class="col-lg-12">
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="ti ti-alert-circle"></i> <?php echo $error; ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  </div>
  <?php endif; ?>
  
  <!-- Card Foto Profil -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-body text-center">
        <h5 class="card-title mb-4">Foto Profil</h5>
        
        <div class="mb-4">
          <?php if($pegawai['foto']): ?>
            <img src="<?php echo $base_url; ?>/uploads/foto_pegawai/<?php echo $pegawai['foto']; ?>" 
                 class="rounded-circle" width="200" height="200" alt="Foto Profil"
                 style="object-fit: cover; border: 5px solid #f5f5f5;">
          <?php else: ?>
            <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
                 style="width: 200px; height: 200px; font-size: 80px; border: 5px solid #f5f5f5;">
              <?php echo strtoupper(substr($pegawai['nama'], 0, 1)); ?>
            </div>
          <?php endif; ?>
        </div>
        
        <h5 class="mb-1"><?php echo htmlspecialchars($pegawai['nama']); ?></h5>
        <p class="text-muted mb-3"><?php echo htmlspecialchars($pegawai['jabatan'] ?: '-'); ?></p>
        
        <span class="badge bg-<?php 
          echo $pegawai['status_kepegawaian'] == 'PNS' ? 'success' : 
              ($pegawai['status_kepegawaian'] == 'PPPK' ? 'warning' : 'info'); 
        ?> mb-3 px-3 py-2">
          <?php echo $pegawai['status_kepegawaian']; ?>
        </span>
        
        <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#modalFoto">
          <i class="ti ti-camera"></i> Ubah Foto
        </button>
      </div>
    </div>
    
    <!-- Card Akun -->
    <div class="card mt-3">
      <div class="card-body">
        <h5 class="card-title mb-3"><i class="ti ti-key"></i> Keamanan Akun</h5>
        
        <div class="mb-3">
          <small class="text-muted">Username</small>
          <p class="mb-0"><strong><?php echo htmlspecialchars($pegawai['username']); ?></strong></p>
        </div>
        
        <button type="button" class="btn btn-warning w-100" data-bs-toggle="modal" data-bs-target="#modalPassword">
          <i class="ti ti-lock"></i> Ganti Password
        </button>
      </div>
    </div>
  </div>
  
  <!-- Data Lengkap -->
  <div class="col-lg-8">
    <!-- Data Kepegawaian -->
    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title mb-0"><i class="ti ti-id"></i> Data Kepegawaian</h5>
          <span class="badge bg-light text-dark">Read Only</span>
        </div>
        
        <div class="row">
          <div class="col-md-6 mb-3">
            <small class="text-muted">NIP</small>
            <p class="mb-0"><strong><?php echo htmlspecialchars($pegawai['nip'] ?: '-'); ?></strong></p>
          </div>
          
          <div class="col-md-6 mb-3">
            <small class="text-muted">Status Kepegawaian</small>
            <p class="mb-0">
              <span class="badge bg-<?php 
                echo $pegawai['status_kepegawaian'] == 'PNS' ? 'success' : 
                    ($pegawai['status_kepegawaian'] == 'PPPK' ? 'warning' : 'info'); 
              ?>">
                <?php echo $pegawai['status_kepegawaian']; ?>
              </span>
            </p>
          </div>
          
          <div class="col-md-6 mb-3">
            <small class="text-muted">Jabatan</small>
            <p class="mb-0"><strong><?php echo htmlspecialchars($pegawai['jabatan'] ?: '-'); ?></strong></p>
          </div>
          
          <div class="col-md-6 mb-3">
            <small class="text-muted">Bidang</small>
            <p class="mb-0"><strong><?php echo htmlspecialchars($pegawai['nama_bidang'] ?: '-'); ?></strong></p>
          </div>
          
          <div class="col-md-6 mb-3">
            <small class="text-muted">Pangkat / Golongan</small>
            <p class="mb-0"><strong>
              <?php echo htmlspecialchars($pegawai['nama_pangkat'] ?: '-'); ?> / 
              <?php echo htmlspecialchars($pegawai['golongan'] ?: '-'); ?>
            </strong></p>
          </div>
          
          <div class="col-md-6 mb-3">
            <small class="text-muted">TMT</small>
            <p class="mb-0"><strong>
              <?php echo $pegawai['tmt'] ? date('d F Y', strtotime($pegawai['tmt'])) : '-'; ?>
            </strong></p>
          </div>
          
          <div class="col-md-6 mb-3">
            <small class="text-muted">Masa Kerja</small>
            <p class="mb-0"><strong><?php echo htmlspecialchars($pegawai['masa_kerja'] ?: '-'); ?></strong></p>
          </div>
          
          <div class="col-md-6 mb-3">
            <small class="text-muted">Status</small>
            <p class="mb-0">
              <span class="badge bg-<?php echo $pegawai['status_aktif'] == 'Aktif' ? 'success' : 'danger'; ?>">
                <?php echo $pegawai['status_aktif']; ?>
              </span>
            </p>
          </div>
        </div>
        
        <div class="alert alert-info mb-0 mt-3">
          <small>
            <i class="ti ti-info-circle"></i> 
            <strong>Catatan:</strong> Data kepegawaian hanya dapat diubah oleh Administrator.
          </small>
        </div>
      </div>
    </div>
    
    <!-- Data Pribadi -->
    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title mb-0"><i class="ti ti-user"></i> Data Pribadi</h5>
          <span class="badge bg-light text-dark">Read Only</span>
        </div>
        
        <div class="row">
          <div class="col-md-6 mb-3">
            <small class="text-muted">Tempat Lahir</small>
            <p class="mb-0"><strong><?php echo htmlspecialchars($pegawai['tempat_lahir'] ?: '-'); ?></strong></p>
          </div>
          
          <div class="col-md-6 mb-3">
            <small class="text-muted">Tanggal Lahir</small>
            <p class="mb-0"><strong>
              <?php echo $pegawai['tanggal_lahir'] ? date('d F Y', strtotime($pegawai['tanggal_lahir'])) : '-'; ?>
            </strong></p>
          </div>
          
          <div class="col-md-6 mb-3">
            <small class="text-muted">Jenis Kelamin</small>
            <p class="mb-0"><strong><?php echo htmlspecialchars($pegawai['jenis_kelamin'] ?: '-'); ?></strong></p>
          </div>
          
          <div class="col-md-6 mb-3">
            <small class="text-muted">Pendidikan Terakhir</small>
            <p class="mb-0"><strong><?php echo htmlspecialchars($pegawai['pendidikan_terakhir'] ?: '-'); ?></strong></p>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Data Kontak (Bisa Edit) -->
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title mb-0"><i class="ti ti-phone"></i> Data Kontak</h5>
          <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalKontak">
            <i class="ti ti-edit"></i> Edit
          </button>
        </div>
        
        <div class="row">
          <div class="col-md-12 mb-3">
            <small class="text-muted">Alamat</small>
            <p class="mb-0"><strong><?php echo htmlspecialchars($pegawai['alamat'] ?: '-'); ?></strong></p>
          </div>
          
          <div class="col-md-6 mb-3">
            <small class="text-muted">No. HP</small>
            <p class="mb-0"><strong><?php echo htmlspecialchars($pegawai['no_hp'] ?: '-'); ?></strong></p>
          </div>
          
          <div class="col-md-6 mb-3">
            <small class="text-muted">Email</small>
            <p class="mb-0"><strong><?php echo htmlspecialchars($pegawai['email'] ?: '-'); ?></strong></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Ubah Foto -->
<div class="modal fade" id="modalFoto" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="ti ti-camera"></i> Ubah Foto Profil</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?php echo $base_url; ?>/app/controllers/pegawai/ProfilController" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="update_foto">
        <div class="modal-body">
          <div class="mb-3 text-center">
            <img id="previewFoto" src="<?php echo $pegawai['foto'] ? $base_url . '/uploads/foto_pegawai/' . $pegawai['foto'] : $base_url . '/assets/images/profile/user-1.jpg'; ?>" 
                 class="rounded-circle mb-3" width="150" height="150" style="object-fit: cover;">
          </div>
          
          <div class="mb-3">
            <label class="form-label">Pilih Foto Baru</label>
            <input type="file" name="foto" class="form-control" accept="image/*" required id="inputFoto">
            <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">
            <i class="ti ti-check"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Ganti Password -->
<div class="modal fade" id="modalPassword" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="ti ti-lock"></i> Ganti Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?php echo $base_url; ?>/app/controllers/pegawai/ProfilController" method="POST" id="formPassword">
        <input type="hidden" name="action" value="change_password">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Password Lama <span class="text-danger">*</span></label>
            <input type="password" name="password_lama" class="form-control" required>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Password Baru <span class="text-danger">*</span></label>
            <input type="password" name="password_baru" id="password_baru" class="form-control" required minlength="6">
            <small class="text-muted">Minimal 6 karakter</small>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
            <input type="password" name="password_konfirmasi" id="password_konfirmasi" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-warning">
            <i class="ti ti-check"></i> Ganti Password
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Kontak -->
<div class="modal fade" id="modalKontak" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="ti ti-phone"></i> Edit Data Kontak</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?php echo $base_url; ?>/app/controllers/pegawai/ProfilController" method="POST">
        <input type="hidden" name="action" value="update_kontak">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3"><?php echo htmlspecialchars($pegawai['alamat'] ?: ''); ?></textarea>
          </div>
          
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">No. HP</label>
              <input type="text" name="no_hp" class="form-control" 
                     value="<?php echo htmlspecialchars($pegawai['no_hp'] ?: ''); ?>">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" 
                     value="<?php echo htmlspecialchars($pegawai['email'] ?: ''); ?>">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">
            <i class="ti ti-check"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>

<script>
// Preview foto before upload
document.getElementById('inputFoto').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewFoto').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
});

// Validasi password
document.getElementById('formPassword').addEventListener('submit', function(e) {
    const passwordBaru = document.getElementById('password_baru').value;
    const passwordKonfirmasi = document.getElementById('password_konfirmasi').value;
    
    if(passwordBaru !== passwordKonfirmasi) {
        e.preventDefault();
        alert('Password baru dan konfirmasi password tidak cocok!');
        return false;
    }
    
    if(passwordBaru.length < 6) {
        e.preventDefault();
        alert('Password baru minimal 6 karakter!');
        return false;
    }
});
</script>
