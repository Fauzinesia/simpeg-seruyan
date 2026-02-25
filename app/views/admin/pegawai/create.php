<?php
require_once __DIR__ . '/../../../models/Bidang.php';
require_once __DIR__ . '/../../../models/Pangkat.php';

$bidangModel = new Bidang();
$pangkatModel = new Pangkat();

$data_bidang = $bidangModel->getAll();
$data_pangkat = $pangkatModel->getAll();

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';
?>

<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">Tambah Data Pegawai</h5>
        
        <form action="<?php echo $base_url; ?>/app/controllers/admin/PegawaiController" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="action" value="create">
          
          <div class="row">
            <!-- Data Pribadi -->
            <div class="col-md-12 mb-3">
              <h6 class="text-primary"><i class="ti ti-user"></i> Data Pribadi</h6>
              <hr>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" name="nama" class="form-control" required autofocus>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">NIP</label>
              <input type="text" name="nip" class="form-control" placeholder="Nomor Induk Pegawai">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Tempat Lahir</label>
              <input type="text" name="tempat_lahir" class="form-control">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Lahir</label>
              <input type="date" name="tanggal_lahir" class="form-control">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Jenis Kelamin</label>
              <select name="jenis_kelamin" class="form-select">
                <option value="">- Pilih -</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Pendidikan Terakhir</label>
              <select name="pendidikan_terakhir" class="form-select">
                <option value="">- Pilih -</option>
                <option value="SD">SD</option>
                <option value="SMP">SMP</option>
                <option value="SMA/SMK">SMA/SMK</option>
                <option value="D3">D3</option>
                <option value="S1">S1</option>
                <option value="S2">S2</option>
                <option value="S3">S3</option>
              </select>
            </div>
            
            <!-- Data Kepegawaian -->
            <div class="col-md-12 mt-3 mb-3">
              <h6 class="text-primary"><i class="ti ti-briefcase"></i> Data Kepegawaian</h6>
              <hr>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Status Kepegawaian <span class="text-danger">*</span></label>
              <select name="status_kepegawaian" class="form-select" required>
                <option value="">- Pilih -</option>
                <option value="PNS">PNS</option>
                <option value="PPPK">PPPK</option>
                <option value="Honorer">Honorer</option>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Status Aktif</label>
              <select name="status_aktif" class="form-select">
                <option value="Aktif" selected>Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Jabatan</label>
              <input type="text" name="jabatan" class="form-control" placeholder="Contoh: Staff Administrasi">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Bidang</label>
              <select name="id_bidang" class="form-select">
                <option value="">- Pilih Bidang -</option>
                <?php foreach($data_bidang as $bidang): ?>
                <option value="<?php echo $bidang['id_bidang']; ?>">
                  <?php echo htmlspecialchars($bidang['nama_bidang']); ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Pangkat/Golongan</label>
              <select name="id_pangkat" class="form-select">
                <option value="">- Pilih Pangkat -</option>
                <?php foreach($data_pangkat as $pangkat): ?>
                <option value="<?php echo $pangkat['id_pangkat']; ?>">
                  <?php echo htmlspecialchars($pangkat['nama_pangkat']); ?> 
                  <?php if($pangkat['golongan']): ?>
                  (<?php echo $pangkat['golongan']; ?>)
                  <?php endif; ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">TMT (Terhitung Mulai Tanggal)</label>
              <input type="date" name="tmt" class="form-control">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Masa Kerja</label>
              <input type="text" name="masa_kerja" class="form-control" placeholder="Contoh: 5 Tahun 3 Bulan">
            </div>
            
            <!-- Data Kontak -->
            <div class="col-md-12 mt-3 mb-3">
              <h6 class="text-primary"><i class="ti ti-phone"></i> Data Kontak</h6>
              <hr>
            </div>
            
            <div class="col-md-12 mb-3">
              <label class="form-label">Alamat</label>
              <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap"></textarea>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">No. HP</label>
              <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" placeholder="email@example.com">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Foto</label>
              <input type="file" name="foto" class="form-control" accept="image/*">
              <small class="text-muted">Format: JPG, JPEG, PNG, GIF (Max 2MB)</small>
            </div>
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
</div>

<?php include '../../layouts/footer.php'; ?>
