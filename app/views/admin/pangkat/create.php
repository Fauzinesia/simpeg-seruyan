<?php
include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';
?>

<div class="row">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">Tambah Data Pangkat</h5>
        
        <form action="<?php echo $base_url; ?>/app/controllers/admin/PangkatController" method="POST">
          <input type="hidden" name="action" value="create">
          
          <div class="mb-3">
            <label class="form-label">Nama Pangkat <span class="text-danger">*</span></label>
            <input type="text" name="nama_pangkat" class="form-control" placeholder="Contoh: Penata Muda" required autofocus>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Golongan <span class="text-danger">*</span></label>
            <input type="text" name="golongan" class="form-control" placeholder="Contoh: III/a" required>
            <small class="text-muted">Format: Angka romawi/huruf (contoh: III/a, IV/b)</small>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Status Berlaku <span class="text-danger">*</span></label>
            <select name="status_berlaku" class="form-select" required>
              <option value="">- Pilih Status -</option>
              <option value="PNS">PNS</option>
              <option value="PPPK">PPPK</option>
            </select>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="4" placeholder="Keterangan mengenai pangkat ini..."></textarea>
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
        <h6 class="mb-3"><i class="ti ti-info-circle"></i> Informasi Golongan</h6>
        <p class="mb-2 small"><strong>Golongan PNS:</strong></p>
        <ul class="small mb-3">
          <li>I/a - I/d</li>
          <li>II/a - II/d</li>
          <li>III/a - III/d</li>
          <li>IV/a - IV/e</li>
        </ul>
        <p class="mb-0 small text-muted">
          Setiap golongan memiliki jenjang kepangkatan yang berbeda sesuai dengan peraturan kepegawaian.
        </p>
      </div>
    </div>
    
    <div class="card bg-light-success">
      <div class="card-body">
        <h6 class="mb-3"><i class="ti ti-shield-check"></i> Status Berlaku</h6>
        <ul class="small mb-0">
          <li><strong>PNS:</strong> Pegawai Negeri Sipil</li>
          <li><strong>PPPK:</strong> Pegawai Pemerintah dengan Perjanjian Kerja</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>
