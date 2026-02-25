<?php
require_once __DIR__ . '/../../../models/Pengguna.php';

$id = (int)($_GET['id'] ?? 0);

$penggunaModel = new Pengguna();
$pengguna = $penggunaModel->getById($id);

if(!$pengguna) {
    header("Location: index");
    exit();
}

$base_url = '/simpeg_seruyan';
include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';
?>

<div class="row">
  <!-- Info Card -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-body text-center">
        <div class="mb-3">
          <div class="bg-<?php echo $pengguna['role'] == 'Admin' ? 'primary' : 'success'; ?>-subtle text-<?php echo $pengguna['role'] == 'Admin' ? 'primary' : 'success'; ?> rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
            <i class="ti ti-user-circle" style="font-size: 40px;"></i>
          </div>
        </div>
        
        <h5 class="mb-2"><?php echo htmlspecialchars($pengguna['username']); ?></h5>
        <p class="text-muted mb-3"><?php echo htmlspecialchars($pengguna['nama_lengkap'] ?: 'Tidak ada nama'); ?></p>
        
        <div class="d-flex justify-content-center gap-2 mb-3">
          <span class="badge bg-<?php echo $pengguna['role'] == 'Admin' ? 'primary' : 'success'; ?> fs-3">
            <?php echo $pengguna['role']; ?>
          </span>
        </div>
        
        <div class="d-flex justify-content-center gap-2">
          <a href="edit?id=<?php echo $pengguna['id_pengguna']; ?>" class="btn btn-warning btn-sm">
            <i class="ti ti-edit"></i> Edit
          </a>
          <a href="index" class="btn btn-secondary btn-sm">
            <i class="ti ti-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
    </div>
    
    <!-- Timestamps -->
    <div class="card">
      <div class="card-body">
        <h6 class="card-title mb-3"><i class="ti ti-calendar"></i> Waktu</h6>
        <div class="timeline-widget mb-0 position-relative">
          <div class="timeline-item d-flex position-relative overflow-hidden">
            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
              <span class="timeline-badge bg-info flex-shrink-0"></span>
            </div>
            <div class="timeline-desc fs-3 ms-3">
              <p class="fw-semibold mb-0">Dibuat</p>
              <small class="text-muted"><?php echo date('d F Y H:i', strtotime($pengguna['created_at'])); ?></small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Detail Content -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">Detail Pengguna</h5>
        
        <!-- Informasi Akun -->
        <h6 class="text-primary mb-3"><i class="ti ti-user"></i> Informasi Akun</h6>
        <div class="table-responsive mb-4">
          <table class="table table-borderless">
            <tr>
              <td width="30%" class="fw-semibold">Username</td>
              <td width="5%">:</td>
              <td><strong><?php echo htmlspecialchars($pengguna['username']); ?></strong></td>
            </tr>
            <tr>
              <td class="fw-semibold">Nama Lengkap</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($pengguna['nama_lengkap'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Role</td>
              <td>:</td>
              <td>
                <span class="badge bg-<?php echo $pengguna['role'] == 'Admin' ? 'primary' : 'success'; ?>">
                  <?php echo $pengguna['role']; ?>
                </span>
              </td>
            </tr>
            <tr>
              <td class="fw-semibold">Status</td>
              <td>:</td>
              <td>
                <span class="badge bg-success">Aktif</span>
              </td>
            </tr>
          </table>
        </div>
        
        <!-- Data Pegawai Terkait -->
        <?php if($pengguna['id_pegawai']): ?>
        <h6 class="text-primary mb-3"><i class="ti ti-id-badge"></i> Data Pegawai Terkait</h6>
        <div class="table-responsive mb-4">
          <table class="table table-borderless">
            <tr>
              <td width="30%" class="fw-semibold">Nama Pegawai</td>
              <td width="5%">:</td>
              <td><?php echo htmlspecialchars($pengguna['nama_pegawai']); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">NIP</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($pengguna['nip'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Jabatan</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($pengguna['jabatan'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Email</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($pengguna['email_pegawai'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td colspan="3" class="pt-3">
                <a href="<?php echo $base_url; ?>/app/views/admin/pegawai/detail?id=<?php echo $pengguna['id_pegawai']; ?>" 
                   class="btn btn-sm btn-outline-primary">
                  <i class="ti ti-eye"></i> Lihat Detail Pegawai
                </a>
              </td>
            </tr>
          </table>
        </div>
        <?php else: ?>
        <div class="alert alert-info" role="alert">
          <i class="ti ti-info-circle"></i> Akun ini tidak terhubung dengan data pegawai.
        </div>
        <?php endif; ?>
        
        <!-- Informasi Tambahan -->
        <h6 class="text-primary mb-3"><i class="ti ti-info-circle"></i> Hak Akses</h6>
        <div class="bg-light p-3 rounded">
          <?php if($pengguna['role'] == 'Admin'): ?>
          <p class="mb-2"><strong>Hak Akses Admin:</strong></p>
          <ul class="mb-0">
            <li>Akses penuh ke semua menu</li>
            <li>Kelola data pegawai</li>
            <li>Kelola data pengguna</li>
            <li>Kelola data surat</li>
            <li>Kelola data gaji</li>
            <li>Lihat semua laporan</li>
          </ul>
          <?php else: ?>
          <p class="mb-2"><strong>Hak Akses Pegawai:</strong></p>
          <ul class="mb-0">
            <li>Lihat data diri sendiri</li>
            <li>Lihat data gaji sendiri</li>
            <li>Ubah password sendiri</li>
          </ul>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>
