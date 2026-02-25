<?php
require_once __DIR__ . '/../../../models/Pegawai.php';
require_once __DIR__ . '/../../../models/Bidang.php';
require_once __DIR__ . '/../../../models/Pangkat.php';

$id = $_GET['id'] ?? 0;

$pegawaiModel = new Pegawai();
$bidangModel = new Bidang();
$pangkatModel = new Pangkat();

$pegawai = $pegawaiModel->getById($id);
$data_bidang = $bidangModel->getAll();
$data_pangkat = $pangkatModel->getAll();

if(!$pegawai) {
    header("Location: index");
    exit();
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';
?>

<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">Edit Data Pegawai</h5>
        
        <form action="<?php echo $base_url; ?>/app/controllers/admin/PegawaiController" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="action" value="update">
          <input type="hidden" name="id_pegawai" value="<?php echo $pegawai['id_pegawai']; ?>">
          
          <div class="row">
            <!-- Data Pribadi -->
            <div class="col-md-12 mb-3">
              <h6 class="text-primary"><i class="ti ti-user"></i> Data Pribadi</h6>
              <hr>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($pegawai['nama']); ?>" required autofocus>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">NIP</label>
              <input type="text" name="nip" class="form-control" value="<?php echo htmlspecialchars($pegawai['nip'] ?: ''); ?>">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Tempat Lahir</label>
              <input type="text" name="tempat_lahir" class="form-control" value="<?php echo htmlspecialchars($pegawai['tempat_lahir'] ?: ''); ?>">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Lahir</label>
              <input type="date" name="tanggal_lahir" class="form-control" value="<?php echo $pegawai['tanggal_lahir'] ?: ''; ?>">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Jenis Kelamin</label>
              <select name="jenis_kelamin" class="form-select">
                <option value="">- Pilih -</option>
                <option value="L" <?php echo $pegawai['jenis_kelamin'] == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                <option value="P" <?php echo $pegawai['jenis_kelamin'] == 'P' ? 'selected' : ''; ?>>Perempuan</option>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Pendidikan Terakhir</label>
              <select name="pendidikan_terakhir" class="form-select">
                <option value="">- Pilih -</option>
                <option value="SD" <?php echo $pegawai['pendidikan_terakhir'] == 'SD' ? 'selected' : ''; ?>>SD</option>
                <option value="SMP" <?php echo $pegawai['pendidikan_terakhir'] == 'SMP' ? 'selected' : ''; ?>>SMP</option>
                <option value="SMA/SMK" <?php echo $pegawai['pendidikan_terakhir'] == 'SMA/SMK' ? 'selected' : ''; ?>>SMA/SMK</option>
                <option value="D3" <?php echo $pegawai['pendidikan_terakhir'] == 'D3' ? 'selected' : ''; ?>>D3</option>
                <option value="S1" <?php echo $pegawai['pendidikan_terakhir'] == 'S1' ? 'selected' : ''; ?>>S1</option>
                <option value="S2" <?php echo $pegawai['pendidikan_terakhir'] == 'S2' ? 'selected' : ''; ?>>S2</option>
                <option value="S3" <?php echo $pegawai['pendidikan_terakhir'] == 'S3' ? 'selected' : ''; ?>>S3</option>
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
                <option value="PNS" <?php echo $pegawai['status_kepegawaian'] == 'PNS' ? 'selected' : ''; ?>>PNS</option>
                <option value="PPPK" <?php echo $pegawai['status_kepegawaian'] == 'PPPK' ? 'selected' : ''; ?>>PPPK</option>
                <option value="Honorer" <?php echo $pegawai['status_kepegawaian'] == 'Honorer' ? 'selected' : ''; ?>>Honorer</option>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Status Aktif</label>
              <select name="status_aktif" class="form-select">
                <option value="Aktif" <?php echo $pegawai['status_aktif'] == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                <option value="Nonaktif" <?php echo $pegawai['status_aktif'] == 'Nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
              </select>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Jabatan</label>
              <input type="text" name="jabatan" class="form-control" value="<?php echo htmlspecialchars($pegawai['jabatan'] ?: ''); ?>">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Bidang</label>
              <select name="id_bidang" class="form-select">
                <option value="">- Pilih Bidang -</option>
                <?php foreach($data_bidang as $bidang): ?>
                <option value="<?php echo $bidang['id_bidang']; ?>" <?php echo $pegawai['id_bidang'] == $bidang['id_bidang'] ? 'selected' : ''; ?>>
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
                <option value="<?php echo $pangkat['id_pangkat']; ?>" <?php echo $pegawai['id_pangkat'] == $pangkat['id_pangkat'] ? 'selected' : ''; ?>>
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
              <input type="date" name="tmt" class="form-control" value="<?php echo $pegawai['tmt'] ?: ''; ?>">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Masa Kerja</label>
              <input type="text" name="masa_kerja" class="form-control" value="<?php echo htmlspecialchars($pegawai['masa_kerja'] ?: ''); ?>">
            </div>
            
            <!-- Data Kontak -->
            <div class="col-md-12 mt-3 mb-3">
              <h6 class="text-primary"><i class="ti ti-phone"></i> Data Kontak</h6>
              <hr>
            </div>
            
            <div class="col-md-12 mb-3">
              <label class="form-label">Alamat</label>
              <textarea name="alamat" class="form-control" rows="3"><?php echo htmlspecialchars($pegawai['alamat'] ?: ''); ?></textarea>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">No. HP</label>
              <input type="text" name="no_hp" class="form-control" value="<?php echo htmlspecialchars($pegawai['no_hp'] ?: ''); ?>">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($pegawai['email'] ?: ''); ?>">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Foto</label>
              <input type="file" name="foto" class="form-control" accept="image/*">
              <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
              
              <?php if($pegawai['foto']): ?>
              <div class="mt-2">
                <img src="<?php echo $base_url; ?>/uploads/foto_pegawai/<?php echo $pegawai['foto']; ?>" 
                     class="img-thumbnail" width="100" alt="Foto saat ini">
              </div>
              <?php endif; ?>
            </div>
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
</div>

<?php include '../../layouts/footer.php'; ?>
