<?php
require_once __DIR__ . '/../../../models/Bidang.php';

$id = $_GET['id'] ?? 0;

$bidangModel = new Bidang();
$bidang = $bidangModel->getById($id);
$jumlah_pegawai = $bidangModel->countPegawai($id);

if(!$bidang) {
    header("Location: index");
    exit();
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';
?>

<div class="row">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">Edit Data Bidang</h5>
        
        <form action="<?php echo $base_url; ?>/app/controllers/admin/BidangController" method="POST">
          <input type="hidden" name="action" value="update">
          <input type="hidden" name="id_bidang" value="<?php echo $bidang['id_bidang']; ?>">
          
          <div class="mb-3">
            <label class="form-label">Nama Bidang <span class="text-danger">*</span></label>
            <input type="text" name="nama_bidang" class="form-control" value="<?php echo htmlspecialchars($bidang['nama_bidang']); ?>" required autofocus>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="4"><?php echo htmlspecialchars($bidang['keterangan'] ?? ''); ?></textarea>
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
        <h6 class="mb-3"><i class="ti ti-users"></i> Statistik</h6>
        <div class="text-center">
          <h2 class="text-primary"><?php echo $jumlah_pegawai; ?></h2>
          <p class="mb-0">Pegawai di bidang ini</p>
        </div>
      </div>
    </div>
    
    <div class="card bg-light-warning">
      <div class="card-body">
        <h6 class="mb-3"><i class="ti ti-alert-triangle"></i> Perhatian</h6>
        <p class="mb-0 small">
          <?php if($jumlah_pegawai > 0): ?>
            Bidang ini tidak dapat dihapus karena masih terdapat <strong><?php echo $jumlah_pegawai; ?> pegawai</strong> yang terdaftar.
          <?php else: ?>
            Bidang ini dapat dihapus karena tidak ada pegawai yang terdaftar.
          <?php endif; ?>
        </p>
      </div>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>
