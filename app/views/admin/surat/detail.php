<?php
require_once __DIR__ . '/../../../models/Surat.php';

$id = $_GET['id'] ?? 0;

$suratModel = new Surat();
$surat = $suratModel->getById($id);

if(!$surat) {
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
          <?php if($surat['jenis_surat'] == 'Masuk'): ?>
            <div class="bg-success-subtle text-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
              <i class="ti ti-inbox" style="font-size: 40px;"></i>
            </div>
          <?php else: ?>
            <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
              <i class="ti ti-send" style="font-size: 40px;"></i>
            </div>
          <?php endif; ?>
        </div>
        
        <h5 class="mb-2">Surat <?php echo $surat['jenis_surat']; ?></h5>
        <p class="text-muted mb-3"><?php echo htmlspecialchars($surat['nomor_surat'] ?: 'Tanpa Nomor'); ?></p>
        
        <div class="d-flex justify-content-center gap-2 mb-3">
          <span class="badge bg-<?php echo $surat['jenis_surat'] == 'Masuk' ? 'success' : 'primary'; ?> fs-3">
            <?php echo $surat['jenis_surat']; ?>
          </span>
          
          <?php if($surat['jenis_surat'] == 'Masuk'): ?>
          <span class="badge bg-<?php echo $surat['status_disposisi'] == 'Sudah' ? 'success' : 'warning'; ?> fs-3">
            <?php echo $surat['status_disposisi']; ?> Disposisi
          </span>
          <?php endif; ?>
        </div>
        
        <?php if($surat['file_surat']): ?>
        <a href="<?php echo $base_url; ?>/uploads/surat/<?php echo $surat['file_surat']; ?>" 
           target="_blank" class="btn btn-outline-primary btn-sm mb-2 w-100">
          <i class="ti ti-file-download"></i> Download File
        </a>
        <?php endif; ?>
        
        <div class="d-flex justify-content-center gap-2">
          <a href="edit?id=<?php echo $surat['id_surat']; ?>" class="btn btn-warning btn-sm">
            <i class="ti ti-edit"></i> Edit
          </a>
          <a href="index" class="btn btn-secondary btn-sm">
            <i class="ti ti-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
    </div>
    
    <!-- Timeline/Tanggal -->
    <div class="card">
      <div class="card-body">
        <h6 class="card-title mb-3"><i class="ti ti-calendar"></i> Waktu</h6>
        <div class="timeline-widget mb-0 position-relative">
          <?php if($surat['tanggal_surat']): ?>
          <div class="timeline-item d-flex position-relative overflow-hidden mb-3">
            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
              <span class="timeline-badge bg-primary flex-shrink-0"></span>
            </div>
            <div class="timeline-desc fs-3 ms-3">
              <p class="fw-semibold mb-0">Tanggal Surat</p>
              <small class="text-muted"><?php echo date('d F Y', strtotime($surat['tanggal_surat'])); ?></small>
            </div>
          </div>
          <?php endif; ?>
          
          <?php if($surat['tanggal_terima']): ?>
          <div class="timeline-item d-flex position-relative overflow-hidden mb-3">
            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
              <span class="timeline-badge bg-success flex-shrink-0"></span>
            </div>
            <div class="timeline-desc fs-3 ms-3">
              <p class="fw-semibold mb-0">Tanggal Terima</p>
              <small class="text-muted"><?php echo date('d F Y', strtotime($surat['tanggal_terima'])); ?></small>
            </div>
          </div>
          <?php endif; ?>
          
          <div class="timeline-item d-flex position-relative overflow-hidden">
            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
              <span class="timeline-badge bg-info flex-shrink-0"></span>
            </div>
            <div class="timeline-desc fs-3 ms-3">
              <p class="fw-semibold mb-0">Dibuat</p>
              <small class="text-muted"><?php echo date('d F Y H:i', strtotime($surat['created_at'])); ?></small>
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
        <h5 class="card-title mb-4">Detail Surat</h5>
        
        <!-- Informasi Surat -->
        <h6 class="text-primary mb-3"><i class="ti ti-file-text"></i> Informasi Surat</h6>
        <div class="table-responsive mb-4">
          <table class="table table-borderless">
            <tr>
              <td width="30%" class="fw-semibold">Jenis Surat</td>
              <td width="5%">:</td>
              <td>
                <span class="badge bg-<?php echo $surat['jenis_surat'] == 'Masuk' ? 'success' : 'primary'; ?>">
                  <?php echo $surat['jenis_surat']; ?>
                </span>
              </td>
            </tr>
            <tr>
              <td class="fw-semibold">Nomor Surat</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($surat['nomor_surat'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Tanggal Surat</td>
              <td>:</td>
              <td><?php echo $surat['tanggal_surat'] ? date('d F Y', strtotime($surat['tanggal_surat'])) : '-'; ?></td>
            </tr>
            <?php if($surat['jenis_surat'] == 'Masuk'): ?>
            <tr>
              <td class="fw-semibold">Tanggal Terima</td>
              <td>:</td>
              <td><?php echo $surat['tanggal_terima'] ? date('d F Y', strtotime($surat['tanggal_terima'])) : '-'; ?></td>
            </tr>
            <?php endif; ?>
          </table>
        </div>
        
        <!-- Pengirim & Penerima -->
        <h6 class="text-primary mb-3"><i class="ti ti-users"></i> Pengirim & Penerima</h6>
        <div class="table-responsive mb-4">
          <table class="table table-borderless">
            <?php if($surat['jenis_surat'] == 'Masuk'): ?>
            <tr>
              <td width="30%" class="fw-semibold">Asal Surat</td>
              <td width="5%">:</td>
              <td><?php echo htmlspecialchars($surat['asal_surat'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Status Disposisi</td>
              <td>:</td>
              <td>
                <span class="badge bg-<?php echo $surat['status_disposisi'] == 'Sudah' ? 'success' : 'warning'; ?>">
                  <?php echo $surat['status_disposisi']; ?>
                </span>
              </td>
            </tr>
            <?php else: ?>
            <tr>
              <td width="30%" class="fw-semibold">Tujuan Surat</td>
              <td width="5%">:</td>
              <td><?php echo htmlspecialchars($surat['tujuan_surat'] ?: '-'); ?></td>
            </tr>
            <tr>
              <td class="fw-semibold">Penandatangan</td>
              <td>:</td>
              <td><?php echo htmlspecialchars($surat['penandatangan'] ?: '-'); ?></td>
            </tr>
            <?php endif; ?>
          </table>
        </div>
        
        <!-- Konten Surat -->
        <h6 class="text-primary mb-3"><i class="ti ti-text"></i> Konten Surat</h6>
        <div class="mb-4">
          <div class="bg-light p-3 rounded mb-3">
            <label class="fw-semibold d-block mb-2">Perihal:</label>
            <p class="mb-0"><?php echo htmlspecialchars($surat['perihal'] ?: '-'); ?></p>
          </div>
          
          <div class="bg-light p-3 rounded mb-3">
            <label class="fw-semibold d-block mb-2">Isi Surat:</label>
            <p class="mb-0" style="white-space: pre-line;"><?php echo htmlspecialchars($surat['isi_surat'] ?: '-'); ?></p>
          </div>
          
          <?php if($surat['keterangan']): ?>
          <div class="bg-light p-3 rounded">
            <label class="fw-semibold d-block mb-2">Keterangan:</label>
            <p class="mb-0" style="white-space: pre-line;"><?php echo htmlspecialchars($surat['keterangan']); ?></p>
          </div>
          <?php endif; ?>
        </div>
        
        <!-- File Attachment -->
        <?php if($surat['file_surat']): ?>
        <h6 class="text-primary mb-3"><i class="ti ti-paperclip"></i> File Lampiran</h6>
        <div class="alert alert-info d-flex align-items-center" role="alert">
          <i class="ti ti-file-text fs-5 me-2"></i>
          <div class="flex-grow-1">
            <strong>File:</strong> <?php echo $surat['file_surat']; ?>
          </div>
          <a href="<?php echo $base_url; ?>/uploads/surat/<?php echo $surat['file_surat']; ?>" 
             target="_blank" class="btn btn-sm btn-primary">
            <i class="ti ti-download"></i> Download
          </a>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include '../../layouts/footer.php'; ?>
