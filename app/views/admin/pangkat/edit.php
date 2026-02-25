<?php
require_once __DIR__ . '/../../../models/Pangkat.php';

$id = $_GET['id'] ?? 0;

$pangkatModel = new Pangkat();
$pangkat = $pangkatModel->getById($id);
$jumlah_pegawai = $pangkatModel->countPegawai($id);

if(!$pangkat) {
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
        <h5 class="card-title mb-4">Edit Data Pangkat</h5>
        
        <form action="<?php echo $base_url; ?>/app/controllers/admin/PangkatController" method="POST">
          <input type="hidden" name="action" value="update">
          <input type="hidden" name="id_pangkat" value="<?php echo $pangkat['id_pangkat']; ?>">
          
          <div class="mb-3">
            <label class="form-label">Nama Pangkat <span class="text-danger">*</span></label>
            <input type="text" name="nama_pangkat" class="form-control" value="<?php echo htmlspecialchars($pangkat['nama_pangkat']); ?>" required autofocus>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Golongan <span class="text-danger">*</span></label>
            <input type="text" name="golongan" class="form-control" value="<?php echo htmlspecialchars($pangkat['golongan'] ?? ''); ?>" required>
            <small class="text-muted">Format: Angka romawi/huruf (contoh: III/a, IV/b)</small>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Status Berlaku <span class="text-danger">*</span></label>
            <select name="status_berlaku" class="form-select" required>
              <option value="">- Pilih Status -</option>
              <option value="PNS" <?php echo $pangkat['status_berlaku'] == 'PNS' ? 'selected' : ''; ?>>PNS</option>
              <option value="PPPK" <?php echo $pangkat['status_berlaku'] == 'PPPK' ? 'selected' : ''; ?>>PPPK</option>
            </select>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="4"><?php echo htmlspecialchars($pangkat['keterangan'] ?? ''); ?></textarea>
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
          <p class="mb-0">Pegawai dengan pangkat ini</p>
        </div>
        <hr>
        <div class="d-flex justify-content-between">
          <span>Status Berlaku:</span>
          <strong>
            <span class="badge bg-<?php echo $pangkat['status_berlaku'] == 'PNS' ? 'success' : 'warning'; ?>">
              <?php echo $pangkat['status_berlaku']; ?>
            </span>
          </strong>
        </div>
      </div>
    </div>
    
    <div class="card bg-light-warning">
      <div class="card-body">
        <h6 class="mb-3"><i class="ti ti-alert-triangle"></i> Perhatian</h6>
        <p class="mb-0 small">
          <?php if($jumlah_pegawai > 0): ?>
            Pangkat ini tidak dapat dihapus karena masih terdapat <strong><?php echo $jumlah_pegawai; ?> pegawai</strong> dengan pangkat ini.
          <?php else: ?>
            Pangkat ini dapat dihapus karena tidak ada pegawai dengan pangkat ini.
          <?php endif; ?>
        </p>
      </div>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>
