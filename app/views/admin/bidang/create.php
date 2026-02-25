<?php
include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';
?>

<div class="row">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">Tambah Data Bidang</h5>
        
        <form action="<?php echo $base_url; ?>/app/controllers/admin/BidangController" method="POST">
          <input type="hidden" name="action" value="create">
          
          <div class="mb-3">
            <label class="form-label">Nama Bidang <span class="text-danger">*</span></label>
            <input type="text" name="nama_bidang" class="form-control" placeholder="Contoh: Umum dan Kepegawaian" required autofocus>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="4" placeholder="Keterangan mengenai bidang ini..."></textarea>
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
        <h6 class="mb-3"><i class="ti ti-info-circle"></i> Informasi</h6>
        <ul class="mb-0">
          <li>Bidang adalah unit kerja atau divisi dalam organisasi</li>
          <li>Setiap pegawai dapat ditempatkan pada satu bidang</li>
          <li>Data ini akan digunakan untuk pengelompokan pegawai</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>
