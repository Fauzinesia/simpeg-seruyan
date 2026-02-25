<?php
$base_url = '/simpeg_seruyan';
$role = $_SESSION['role'] ?? 'Pegawai';
$dashboard_url = ($role == 'Admin') ? $base_url.'/app/views/admin/dashboard/index' : $base_url.'/app/views/pegawai/dashboard/index';
?>
    <aside class="left-sidebar">
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="<?php echo $dashboard_url; ?>" class="text-nowrap logo-img">
            <img src="<?php echo $base_url; ?>/assets/images/logos/logo_simpeg.png" alt="Logo SIMPEG" style="max-height: 120px;" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
              <span class="hide-menu">Home</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="<?php echo $dashboard_url; ?>" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:home-smile-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            
            <?php if($role == 'Admin'): ?>
            <!-- Menu Admin -->
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
              <span class="hide-menu">Master Data</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="<?php echo $base_url; ?>/app/views/admin/pegawai/index" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:users-group-two-rounded-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Data Pegawai</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="<?php echo $base_url; ?>/app/views/admin/bidang/index" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:case-round-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Data Bidang</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="<?php echo $base_url; ?>/app/views/admin/pangkat/index" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:medal-ribbons-star-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Data Pangkat</span>
              </a>
            </li>
            
            <li class="nav-small-cap">
              <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-6"></iconify-icon>
              <span class="hide-menu">Kepegawaian</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="<?php echo $base_url; ?>/app/views/admin/gaji/index" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:wallet-money-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Penggajian</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="<?php echo $base_url; ?>/app/views/admin/penilaian/index" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:chart-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Penilaian Pegawai</span>
              </a>
            </li>
            
            <li class="nav-small-cap">
              <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-6"></iconify-icon>
              <span class="hide-menu">Kearsipan</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="<?php echo $base_url; ?>/app/views/admin/surat/index" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:documents-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Surat</span>
              </a>
            </li>
            
            <li class="sidebar-item">
              <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:printer-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Laporan</span>
              </a>
              <ul aria-expanded="false" class="collapse first-level">
                <li class="sidebar-item">
                  <a href="<?php echo $base_url; ?>/app/views/admin/laporan/pegawai" class="sidebar-link">
                    <div class="round-16 d-flex align-items-center justify-content-center">
                      <i class="ti ti-circle"></i>
                    </div>
                    <span class="hide-menu">Laporan Pegawai</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="<?php echo $base_url; ?>/app/views/admin/laporan/gaji" class="sidebar-link">
                    <div class="round-16 d-flex align-items-center justify-content-center">
                      <i class="ti ti-circle"></i>
                    </div>
                    <span class="hide-menu">Laporan Gaji</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="<?php echo $base_url; ?>/app/views/admin/laporan/penilaian" class="sidebar-link">
                    <div class="round-16 d-flex align-items-center justify-content-center">
                      <i class="ti ti-circle"></i>
                    </div>
                    <span class="hide-menu">Laporan Penilaian</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="<?php echo $base_url; ?>/app/views/admin/laporan/surat" class="sidebar-link">
                    <div class="round-16 d-flex align-items-center justify-content-center">
                      <i class="ti ti-circle"></i>
                    </div>
                    <span class="hide-menu">Laporan Surat</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="<?php echo $base_url; ?>/app/views/admin/laporan/rekapitulasi" class="sidebar-link">
                    <div class="round-16 d-flex align-items-center justify-content-center">
                      <i class="ti ti-circle"></i>
                    </div>
                    <span class="hide-menu">Rekapitulasi</span>
                  </a>
                </li>
              </ul>
            </li>
            
            <li class="nav-small-cap">
              <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-6"></iconify-icon>
              <span class="hide-menu">Sistem</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="<?php echo $base_url; ?>/app/views/admin/pengguna/index" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:user-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Pengguna</span>
              </a>
            </li>
            
            <?php else: ?>
            <!-- Menu Pegawai -->
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
              <span class="hide-menu">Menu</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="<?php echo $base_url; ?>/app/views/pegawai/profil/index" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:user-id-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Profil Saya</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="<?php echo $base_url; ?>/app/views/pegawai/gaji/index" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:wallet-money-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Slip Gaji</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="<?php echo $base_url; ?>/app/views/pegawai/penilaian/index" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:chart-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Penilaian Saya</span>
              </a>
            </li>
            <?php endif; ?>
            
          </ul>
        </nav>
      </div>
    </aside>
