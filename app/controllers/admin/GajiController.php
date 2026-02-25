<?php
session_start();
require_once __DIR__ . '/../../models/Gaji.php';

if(!isset($_SESSION['id_pengguna']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../../login");
    exit();
}

$gajiModel = new Gaji();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if($action == 'create') {
        $id_pegawai = $_POST['id_pegawai'];
        $bulan = $_POST['bulan'];
        $tahun = $_POST['tahun'];
        
        if($gajiModel->checkExists($id_pegawai, $bulan, $tahun)) {
            $_SESSION['error'] = "Data gaji untuk pegawai ini pada bulan/tahun tersebut sudah ada!";
        } else {
            $data = [
                'id_pegawai' => $id_pegawai,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'gaji_pokok' => $_POST['gaji_pokok'],
                'tunjangan' => $_POST['tunjangan'] ?? 0,
                'potongan' => $_POST['potongan'] ?? 0,
                'status_pembayaran' => $_POST['status_pembayaran'] ?? 'Belum Dibayar',
                'tanggal_pembayaran' => $_POST['tanggal_pembayaran'] ?? null,
                'metode_pembayaran' => $_POST['metode_pembayaran'] ?? '',
                'keterangan' => $_POST['keterangan'] ?? ''
            ];
            
            if($gajiModel->create($data)) {
                $_SESSION['success'] = "Data gaji berhasil ditambahkan!";
            } else {
                $_SESSION['error'] = "Gagal menambahkan data gaji!";
            }
        }
        
        header("Location: /simpeg_seruyan/app/views/admin/gaji/index");
        exit();
    }
    
    if($action == 'update') {
        $id = $_POST['id_gaji'];
        
        $data = [
            'id_pegawai' => $_POST['id_pegawai'],
            'bulan' => $_POST['bulan'],
            'tahun' => $_POST['tahun'],
            'gaji_pokok' => $_POST['gaji_pokok'],
            'tunjangan' => $_POST['tunjangan'] ?? 0,
            'potongan' => $_POST['potongan'] ?? 0,
            'status_pembayaran' => $_POST['status_pembayaran'],
            'tanggal_pembayaran' => $_POST['tanggal_pembayaran'] ?? null,
            'metode_pembayaran' => $_POST['metode_pembayaran'] ?? '',
            'keterangan' => $_POST['keterangan'] ?? ''
        ];
        
        if($gajiModel->update($id, $data)) {
            $_SESSION['success'] = "Data gaji berhasil diupdate!";
        } else {
            $_SESSION['error'] = "Gagal mengupdate data gaji!";
        }
        
        header("Location: /simpeg_seruyan/app/views/admin/gaji/index");
        exit();
    }
}

if($_SERVER['REQUEST_METHOD'] == 'GET') {
    $action = $_GET['action'] ?? '';
    
    if($action == 'delete') {
        $id = $_GET['id'] ?? 0;
        
        if($gajiModel->delete($id)) {
            $_SESSION['success'] = "Data gaji berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus data gaji!";
        }
        
        header("Location: /simpeg_seruyan/app/views/admin/gaji/index");
        exit();
    }
}
