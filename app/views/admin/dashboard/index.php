<?php
require_once __DIR__ . '/../../../config/koneksi.php';

$database = new Database();
$conn = $database->getConnection();

$total_pegawai = $conn->query("SELECT COUNT(*) as total FROM tb_pegawai WHERE status_aktif='Aktif'")->fetch()['total'];
$total_pns = $conn->query("SELECT COUNT(*) as total FROM tb_pegawai WHERE status_kepegawaian='PNS' AND status_aktif='Aktif'")->fetch()['total'];
$total_pppk = $conn->query("SELECT COUNT(*) as total FROM tb_pegawai WHERE status_kepegawaian='PPPK' AND status_aktif='Aktif'")->fetch()['total'];
$total_honorer = $conn->query("SELECT COUNT(*) as total FROM tb_pegawai WHERE status_kepegawaian='Honorer' AND status_aktif='Aktif'")->fetch()['total'];
$total_surat_masuk = $conn->query("SELECT COUNT(*) as total FROM tb_surat WHERE jenis_surat='Masuk'")->fetch()['total'];
$total_surat_keluar = $conn->query("SELECT COUNT(*) as total FROM tb_surat WHERE jenis_surat='Keluar'")->fetch()['total'];

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
include '../../layouts/navbar.php';
?>

<div class="row">
  <div class="col-lg-12">
    <h4 class="mb-4">Dashboard Admin</h4>
  </div>
  
  <!-- Card Statistik Pegawai -->
  <div class="col-lg-3 col-md-6">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="rounded-circle bg-primary-subtle p-3">
            <iconify-icon icon="solar:users-group-rounded-bold-duotone" class="fs-7 text-primary"></iconify-icon>
          </div>
          <div class="ms-3">
            <h3 class="mb-0"><?php echo $total_pegawai; ?></h3>
            <span class="text-muted">Total Pegawai</span>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="rounded-circle bg-success-subtle p-3">
            <iconify-icon icon="solar:shield-check-bold-duotone" class="fs-7 text-success"></iconify-icon>
          </div>
          <div class="ms-3">
            <h3 class="mb-0"><?php echo $total_pns; ?></h3>
            <span class="text-muted">PNS</span>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="rounded-circle bg-warning-subtle p-3">
            <iconify-icon icon="solar:shield-user-bold-duotone" class="fs-7 text-warning"></iconify-icon>
          </div>
          <div class="ms-3">
            <h3 class="mb-0"><?php echo $total_pppk; ?></h3>
            <span class="text-muted">PPPK</span>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="rounded-circle bg-info-subtle p-3">
            <iconify-icon icon="solar:user-bold-duotone" class="fs-7 text-info"></iconify-icon>
          </div>
          <div class="ms-3">
            <h3 class="mb-0"><?php echo $total_honorer; ?></h3>
            <span class="text-muted">Honorer</span>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Card Surat -->
  <div class="col-lg-6 col-md-6">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="rounded-circle bg-danger-subtle p-3">
            <iconify-icon icon="solar:inbox-in-bold-duotone" class="fs-7 text-danger"></iconify-icon>
          </div>
          <div class="ms-3">
            <h3 class="mb-0"><?php echo $total_surat_masuk; ?></h3>
            <span class="text-muted">Surat Masuk</span>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-lg-6 col-md-6">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="rounded-circle bg-secondary-subtle p-3">
            <iconify-icon icon="solar:inbox-out-bold-duotone" class="fs-7 text-secondary"></iconify-icon>
          </div>
          <div class="ms-3">
            <h3 class="mb-0"><?php echo $total_surat_keluar; ?></h3>
            <span class="text-muted">Surat Keluar</span>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Tabel Pegawai Terbaru -->
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">Pegawai Terbaru</h5>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>NIP</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Status Kepegawaian</th>
                <th>TMT</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $query = "SELECT nip, nama, jabatan, status_kepegawaian, tmt 
                       FROM tb_pegawai 
                       WHERE status_aktif='Aktif' 
                       ORDER BY created_at DESC 
                       LIMIT 10";
              $stmt = $conn->query($query);
              while($row = $stmt->fetch()):
              ?>
              <tr>
                <td><?php echo htmlspecialchars($row['nip'] ?? '-'); ?></td>
                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                <td><?php echo htmlspecialchars($row['jabatan'] ?? '-'); ?></td>
                <td>
                  <span class="badge bg-<?php 
                    echo $row['status_kepegawaian'] == 'PNS' ? 'success' : 
                        ($row['status_kepegawaian'] == 'PPPK' ? 'warning' : 'info'); 
                  ?>">
                    <?php echo $row['status_kepegawaian']; ?>
                  </span>
                </td>
                <td><?php echo $row['tmt'] ? date('d/m/Y', strtotime($row['tmt'])) : '-'; ?></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>
