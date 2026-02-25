<?php
require_once __DIR__ . '/../../../models/Surat.php';

$suratModel = new Surat();
$data_surat = $suratModel->getAll();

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
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h5 class="card-title mb-0">Data Surat</h5>
          <a href="create" class="btn btn-primary">
            <i class="ti ti-plus"></i> Tambah Surat
          </a>
        </div>
        
        <?php if($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?php echo $success; ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <?php if($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?php echo $error; ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <!-- Tabs for Jenis Surat -->
        <ul class="nav nav-tabs mb-3" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="semua-tab" data-bs-toggle="tab" data-bs-target="#semua" type="button">
              <i class="ti ti-mail"></i> Semua Surat
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="masuk-tab" data-bs-toggle="tab" data-bs-target="#masuk" type="button">
              <i class="ti ti-inbox"></i> Surat Masuk
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="keluar-tab" data-bs-toggle="tab" data-bs-target="#keluar" type="button">
              <i class="ti ti-send"></i> Surat Keluar
            </button>
          </li>
        </ul>
        
        <div class="tab-content">
          <!-- Tab Semua Surat -->
          <div class="tab-pane fade show active" id="semua" role="tabpanel">
            <div class="table-responsive">
              <table id="tableSuratSemua" class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th width="3%">No</th>
                    <th width="8%">Jenis</th>
                    <th width="15%">Nomor Surat</th>
                    <th width="10%">Tanggal</th>
                    <th width="15%">Asal/Tujuan</th>
                    <th width="25%">Perihal</th>
                    <th width="10%">Status</th>
                    <th width="14%">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $no = 1;
                  foreach($data_surat as $row): 
                  ?>
                  <tr>
                    <td><?php echo $no++; ?></td>
                    <td>
                      <span class="badge bg-<?php echo $row['jenis_surat'] == 'Masuk' ? 'success' : 'primary'; ?>">
                        <?php echo $row['jenis_surat']; ?>
                      </span>
                    </td>
                    <td><?php echo htmlspecialchars($row['nomor_surat'] ?: '-'); ?></td>
                    <td><?php echo $row['tanggal_surat'] ? date('d/m/Y', strtotime($row['tanggal_surat'])) : '-'; ?></td>
                    <td>
                      <?php 
                      if($row['jenis_surat'] == 'Masuk') {
                          echo '<small class="text-muted">Dari:</small><br>' . htmlspecialchars($row['asal_surat'] ?: '-');
                      } else {
                          echo '<small class="text-muted">Ke:</small><br>' . htmlspecialchars($row['tujuan_surat'] ?: '-');
                      }
                      ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['perihal'] ?: '-'); ?></td>
                    <td>
                      <?php if($row['jenis_surat'] == 'Masuk'): ?>
                      <span class="badge bg-<?php echo $row['status_disposisi'] == 'Sudah' ? 'success' : 'warning'; ?>">
                        <?php echo $row['status_disposisi']; ?> Disposisi
                      </span>
                      <?php else: ?>
                      <span class="badge bg-secondary">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div class="btn-group" role="group">
                        <a href="detail?id=<?php echo $row['id_surat']; ?>" 
                           class="btn btn-sm btn-info" title="Detail">
                          <i class="ti ti-eye"></i>
                        </a>
                        <a href="edit?id=<?php echo $row['id_surat']; ?>" 
                           class="btn btn-sm btn-warning" title="Edit">
                          <i class="ti ti-edit"></i>
                        </a>
                        <a href="<?php echo $base_url; ?>/app/controllers/admin/SuratController?action=delete&id=<?php echo $row['id_surat']; ?>" 
                           class="btn btn-sm btn-danger" 
                           onclick="return confirm('Yakin ingin menghapus surat ini?')" 
                           title="Hapus">
                          <i class="ti ti-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
          
          <!-- Tab Surat Masuk -->
          <div class="tab-pane fade" id="masuk" role="tabpanel">
            <div class="table-responsive">
              <table id="tableSuratMasuk" class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nomor Surat</th>
                    <th>Tanggal Terima</th>
                    <th>Asal Surat</th>
                    <th>Perihal</th>
                    <th>Status Disposisi</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $no = 1;
                  foreach($data_surat as $row): 
                    if($row['jenis_surat'] != 'Masuk') continue;
                  ?>
                  <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($row['nomor_surat'] ?: '-'); ?></td>
                    <td><?php echo $row['tanggal_terima'] ? date('d/m/Y', strtotime($row['tanggal_terima'])) : '-'; ?></td>
                    <td><?php echo htmlspecialchars($row['asal_surat'] ?: '-'); ?></td>
                    <td><?php echo htmlspecialchars($row['perihal'] ?: '-'); ?></td>
                    <td>
                      <span class="badge bg-<?php echo $row['status_disposisi'] == 'Sudah' ? 'success' : 'warning'; ?>">
                        <?php echo $row['status_disposisi']; ?>
                      </span>
                    </td>
                    <td>
                      <div class="btn-group" role="group">
                        <a href="detail?id=<?php echo $row['id_surat']; ?>" class="btn btn-sm btn-info"><i class="ti ti-eye"></i></a>
                        <a href="edit?id=<?php echo $row['id_surat']; ?>" class="btn btn-sm btn-warning"><i class="ti ti-edit"></i></a>
                        <a href="<?php echo $base_url; ?>/app/controllers/admin/SuratController?action=delete&id=<?php echo $row['id_surat']; ?>" 
                           class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')"><i class="ti ti-trash"></i></a>
                      </div>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
          
          <!-- Tab Surat Keluar -->
          <div class="tab-pane fade" id="keluar" role="tabpanel">
            <div class="table-responsive">
              <table id="tableSuratKeluar" class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nomor Surat</th>
                    <th>Tanggal Surat</th>
                    <th>Tujuan Surat</th>
                    <th>Perihal</th>
                    <th>Penandatangan</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $no = 1;
                  foreach($data_surat as $row): 
                    if($row['jenis_surat'] != 'Keluar') continue;
                  ?>
                  <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($row['nomor_surat'] ?: '-'); ?></td>
                    <td><?php echo $row['tanggal_surat'] ? date('d/m/Y', strtotime($row['tanggal_surat'])) : '-'; ?></td>
                    <td><?php echo htmlspecialchars($row['tujuan_surat'] ?: '-'); ?></td>
                    <td><?php echo htmlspecialchars($row['perihal'] ?: '-'); ?></td>
                    <td><?php echo htmlspecialchars($row['penandatangan'] ?: '-'); ?></td>
                    <td>
                      <div class="btn-group" role="group">
                        <a href="detail?id=<?php echo $row['id_surat']; ?>" class="btn btn-sm btn-info"><i class="ti ti-eye"></i></a>
                        <a href="edit?id=<?php echo $row['id_surat']; ?>" class="btn btn-sm btn-warning"><i class="ti ti-edit"></i></a>
                        <a href="<?php echo $base_url; ?>/app/controllers/admin/SuratController?action=delete&id=<?php echo $row['id_surat']; ?>" 
                           class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')"><i class="ti ti-trash"></i></a>
                      </div>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    const dtOptions = {
        language: {
            "sProcessing": "Sedang memproses...",
            "sLengthMenu": "Tampilkan _MENU_ data",
            "sZeroRecords": "Tidak ditemukan data yang sesuai",
            "sInfo": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "sInfoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
            "sInfoFiltered": "(disaring dari _MAX_ total data)",
            "sSearch": "Cari:",
            "oPaginate": {
                "sFirst": "Pertama",
                "sPrevious": "Sebelumnya",
                "sNext": "Selanjutnya",
                "sLast": "Terakhir"
            }
        },
        pageLength: 10,
        order: [[0, 'asc']]
    };
    
    $('#tableSuratSemua').DataTable(dtOptions);
    $('#tableSuratMasuk').DataTable(dtOptions);
    $('#tableSuratKeluar').DataTable(dtOptions);
});
</script>
