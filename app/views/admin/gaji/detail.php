<?php
session_start();
require_once __DIR__ . '/../../../models/Gaji.php';

$id = $_GET['id'] ?? 0;

$gajiModel = new Gaji();
$gaji = $gajiModel->getById($id);

if(!$gaji) {
    echo "Data tidak ditemukan!";
    exit();
}

$base_url = '/simpeg_seruyan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - <?php echo $gaji['nama']; ?></title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/styles.min.css" />
    <style>
        @media print {
            .no-print { display: none; }
            body { margin: 0; padding: 20px; }
        }
        .slip-gaji {
            max-width: 800px;
            margin: 30px auto;
            border: 2px solid #000;
            padding: 30px;
        }
        .header-slip {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 8px;
        }
        .gaji-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .gaji-table th, .gaji-table td {
            border: 1px solid #000;
            padding: 10px;
        }
        .gaji-table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .total-row {
            background-color: #e8f4f8;
            font-weight: bold;
        }
        .ttd-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .ttd-box {
            text-align: center;
            width: 45%;
        }
    </style>
</head>
<body>
    <div class="slip-gaji">
        <!-- Header -->
        <div class="header-slip">
            <h2 style="margin: 0;">SLIP GAJI PEGAWAI</h2>
            <h3 style="margin: 5px 0;">KANTOR CAMAT SERUYAN TENGAH</h3>
            <p style="margin: 5px 0;">Jl. Contoh No. 123, Kecamatan Seruyan Tengah</p>
        </div>
        
        <!-- Info Pegawai -->
        <table class="info-table">
            <tr>
                <td width="25%"><strong>Nama</strong></td>
                <td width="2%">:</td>
                <td><?php echo htmlspecialchars($gaji['nama']); ?></td>
            </tr>
            <tr>
                <td><strong>NIP</strong></td>
                <td>:</td>
                <td><?php echo htmlspecialchars($gaji['nip'] ?? '-'); ?></td>
            </tr>
            <tr>
                <td><strong>Jabatan</strong></td>
                <td>:</td>
                <td><?php echo htmlspecialchars($gaji['jabatan'] ?? '-'); ?></td>
            </tr>
            <tr>
                <td><strong>Bidang</strong></td>
                <td>:</td>
                <td><?php echo htmlspecialchars($gaji['nama_bidang'] ?? '-'); ?></td>
            </tr>
            <tr>
                <td><strong>Pangkat/Golongan</strong></td>
                <td>:</td>
                <td><?php echo htmlspecialchars($gaji['nama_pangkat'] ?? '-'); ?> / <?php echo htmlspecialchars($gaji['golongan'] ?? '-'); ?></td>
            </tr>
            <tr>
                <td><strong>Periode</strong></td>
                <td>:</td>
                <td><strong><?php echo $gaji['bulan']; ?> <?php echo $gaji['tahun']; ?></strong></td>
            </tr>
        </table>
        
        <!-- Rincian Gaji -->
        <table class="gaji-table">
            <thead>
                <tr>
                    <th width="50%">Keterangan</th>
                    <th width="50%" style="text-align: right;">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Gaji Pokok</td>
                    <td style="text-align: right;"><?php echo number_format($gaji['gaji_pokok'], 0, ',', '.'); ?></td>
                </tr>
                <tr>
                    <td>Tunjangan</td>
                    <td style="text-align: right; color: green;"><?php echo number_format($gaji['tunjangan'], 0, ',', '.'); ?></td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: right; background-color: #f9f9f9;">
                        <strong>Subtotal: Rp <?php echo number_format($gaji['gaji_pokok'] + $gaji['tunjangan'], 0, ',', '.'); ?></strong>
                    </td>
                </tr>
                <tr>
                    <td>Potongan</td>
                    <td style="text-align: right; color: red;"><?php echo number_format($gaji['potongan'], 0, ',', '.'); ?></td>
                </tr>
                <tr class="total-row">
                    <td><strong>TOTAL GAJI BERSIH</strong></td>
                    <td style="text-align: right;"><strong>Rp <?php echo number_format($gaji['total_gaji'], 0, ',', '.'); ?></strong></td>
                </tr>
            </tbody>
        </table>
        
        <!-- Info Pembayaran -->
        <?php if($gaji['status_pembayaran'] == 'Dibayar'): ?>
        <div style="background-color: #e8f5e9; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <p style="margin: 0;"><strong>Status Pembayaran:</strong> <span style="color: green;">✓ DIBAYAR</span></p>
            <p style="margin: 5px 0 0 0;"><strong>Tanggal Pembayaran:</strong> <?php echo date('d F Y', strtotime($gaji['tanggal_pembayaran'])); ?></p>
            <p style="margin: 5px 0 0 0;"><strong>Metode Pembayaran:</strong> <?php echo htmlspecialchars($gaji['metode_pembayaran'] ?? '-'); ?></p>
        </div>
        <?php endif; ?>
        
        <?php if($gaji['keterangan']): ?>
        <div style="margin: 20px 0;">
            <p style="margin: 0;"><strong>Keterangan:</strong></p>
            <p style="margin: 5px 0; font-style: italic;"><?php echo nl2br(htmlspecialchars($gaji['keterangan'])); ?></p>
        </div>
        <?php endif; ?>
        
        <!-- TTD -->
        <div class="ttd-section">
            <div class="ttd-box">
                <p>Mengetahui,</p>
                <p><strong>Camat Seruyan Tengah</strong></p>
                <br><br><br>
                <p style="border-top: 1px solid #000; display: inline-block; padding-top: 5px; min-width: 200px;">
                    (..............................)
                </p>
                <p>NIP. ................................</p>
            </div>
            <div class="ttd-box">
                <p>Penerima,</p>
                <p>&nbsp;</p>
                <br><br><br>
                <p style="border-top: 1px solid #000; display: inline-block; padding-top: 5px; min-width: 200px;">
                    <?php echo htmlspecialchars($gaji['nama']); ?>
                </p>
                <p>NIP. <?php echo htmlspecialchars($gaji['nip'] ?? '-'); ?></p>
            </div>
        </div>
        
        <!-- Button Print -->
        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="ti ti-printer"></i> Cetak Slip Gaji
            </button>
            <a href="index" class="btn btn-secondary">
                <i class="ti ti-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    
    <script src="<?php echo $base_url; ?>/assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="<?php echo $base_url; ?>/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
