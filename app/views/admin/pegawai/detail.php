<?php
require_once __DIR__ . '/../../../models/Pegawai.php';

$id = $_GET['id'] ?? 0;

$pegawaiModel = new Pegawai();
$pegawai = $pegawaiModel->getById($id);

if(!$pegawai) {
    header("Location: index");
    exit();
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';
?>

<div class="row">
  <div class="col-lg-4">
    <div class="card">
      <div class="card-body text-center">
        <?php if($pegawai['foto']): ?>
          <img src="<?php echo $base_url; ?>/uploads/foto_pegawai/<?php echo $pegawai['foto']; ?>" 
               class="rounded-circle mb-3" width="150" height="150" alt="Foto Pegawai">
        <?php else: ?>
          <img src="<?php echo $base_url; ?>/assets/images/profile/user-1.jpg" 
               class="rounded-circle mb-3" width="150" height="150" alt="Foto Pegawai">
        <?php endif; ?>
        
        <h5 class="mb-1"><?php echo htmlspecialchars($pegawai['nama']); ?></h5>
        <p class="text-muted mb-2"><?php echo htmlspecialchars($pegawai['jabatan'] ?: '-'); ?></p>
        
        <div class="d-flex justify-content-center gap-2 mb-3">
          <span class="badge bg-<?php 
            echo $pegawai['status_kepegawaian'] == 'PNS' ? 'success' : 
                ($pegawai['status_kepegawaian'] == 'PPPK' ? 'warning' : 'info'); 
          ?>">
            <?php echo $pegawai['status_kepegawaian']; ?>
          </span>
          <span class="badge bg-<?php echo $pegawai['status_aktif'] == 'Aktif' ? 'success' : 'secondary'; ?>">
            <?php echo $pegawai['status_aktif']; ?>
          </span>
        </div>
        
        <div class="d-flex justify-content-center gap-2">
          <a href="edit?id=<?php echo $pegawai['id_pegawai']; ?>" class="btn btn-warning btn-sm">
            <i class="ti ti-edit"></i> Edit
          </a>
          <a href="index" class="btn btn-secondary btn-sm">
            <i class="ti ti-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">Detail Pegawai</h5>
        
        <!-- Data Pribadi -->
        <h6 class="text-primary mb-3"><i class="ti ti-user"></i> Data Pribadi</h6>
        <div class="table-responsive mb-4">
          <table class="table table-borderless">
            <tr>
              <td width="30%" class="fw-semibold">NIP</td>
              <td width="5%">:</td>
              <td><?php echo htmlspecialchars($pegawai['nip'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Nama Lengkap</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($pegawai['nama']); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Tempat, Tanggal Lahir</td>
              <td>:</td>
              <td>
                <?php 
                $ttl = $pegawai['tempat_lahir'] ?: '-';
                if($pegawai['tanggal_lahir']) {
                    $ttl .= ', ' . date('d-m-Y', strtotime($pegawai['tanggal_lahir']));
                }
                echo htmlspecialchars($ttl);
                ?>
              </td>
            </tr>
            <tr>
              <td class="fw-semibold">Jenis Kelamin</td>
              <td>:</td>
              <td><?php echo $pegawai['jenis_kelamin'] == 'L' ? 'Laki-laki' : ($pegawai['jenis_kelamin'] == 'P' ? 'Perempuan' : '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Pendidikan Terakhir</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($pegawai['pendidikan_terakhir'] ?: '-'); ?></td>
            </tr>
          </table>
        </div>
        
        <!-- Data Kepegawaian -->
        <h6 class="text-primary mb-3"><i class="ti ti-briefcase"></i> Data Kepegawaian</h6>
        <div class="table-responsive mb-4">
          <table class="table table-borderless">
            <tr>
              <td width="30%" class="fw-semibold">Status Kepegawaian</td>
              <td width="5%">:</td>
              <td>
                <span class="badge bg-<?php 
                  echo $pegawai['status_kepegawaian'] == 'PNS' ? 'success' : 
                      ($pegawai['status_kepegawaian'] == 'PPPK' ? 'warning' : 'info'); 
                ?>">
                  <?php echo $pegawai['status_kepegawaian']; ?>
                </span>
              </td>
            </tr>
            <tr>
              <td class="fw-semibold">Jabatan</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($pegawai['jabatan'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Bidang</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($pegawai['nama_bidang'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Pangkat/Golongan</td>
              <td>:</td>
              <td>
                <?php 
                if($pegawai['nama_pangkat']) {
                    echo htmlspecialchars($pegawai['nama_pangkat']);
                    if($pegawai['golongan']) {
                        echo ' (' . htmlspecialchars($pegawai['golongan']) . ')';
                    }
                } else {
                    echo '-';
                }
                ?>
              </td>
            </tr>
            <tr>
              <td class="fw-semibold">TMT</td>
              <td>:</td>
              <td><?php echo $pegawai['tmt'] ? date('d-m-Y', strtotime($pegawai['tmt'])) : '-'; ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Masa Kerja</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($pegawai['masa_kerja'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Status Aktif</td>
              <td>:</td>
              <td>
                <span class="badge bg-<?php echo $pegawai['status_aktif'] == 'Aktif' ? 'success' : 'secondary'; ?>">
                  <?php echo $pegawai['status_aktif']; ?>
                </span>
              </td>
            </tr>
          </table>
        </div>
        
        <!-- Data Kontak -->
        <h6 class="text-primary mb-3"><i class="ti ti-phone"></i> Data Kontak</h6>
        <div class="table-responsive">
          <table class="table table-borderless">
            <tr>
              <td width="30%" class="fw-semibold">Alamat</td>
              <td width="5%">:</td>
              <td><?php echo htmlspecialchars($pegawai['alamat'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">No. HP</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($pegawai['no_hp'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Email</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($pegawai['email'] ?: '-'); ?></td>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>
