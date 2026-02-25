<?php
session_start();
require_once __DIR__ . '/../../models/Pangkat.php';

if(!isset($_SESSION['id_pengguna']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../../login");
    exit();
}

$pangkatModel = new Pangkat();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if($action == 'create') {
        $data = [
            'nama_pangkat' => $_POST['nama_pangkat'],
            'golongan' => $_POST['golongan'],
            'status_berlaku' => $_POST['status_berlaku'],
            'keterangan' => $_POST['keterangan'] ?? ''
        ];
        
        if($pangkatModel->create($data)) {
            $_SESSION['success'] = "Data pangkat berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan data pangkat!";
        }
        
        header("Location: /simpeg_seruyan/app/views/admin/pangkat/index");
        exit();
    }
    
    if($action == 'update') {
        $id = $_POST['id_pangkat'];
        
        $data = [
            'nama_pangkat' => $_POST['nama_pangkat'],
            'golongan' => $_POST['golongan'],
            'status_berlaku' => $_POST['status_berlaku'],
            'keterangan' => $_POST['keterangan'] ?? ''
        ];
        
        if($pangkatModel->update($id, $data)) {
            $_SESSION['success'] = "Data pangkat berhasil diupdate!";
        } else {
            $_SESSION['error'] = "Gagal mengupdate data pangkat!";
        }
        
        header("Location: /simpeg_seruyan/app/views/admin/pangkat/index");
        exit();
    }
}

if($_SERVER['REQUEST_METHOD'] == 'GET') {
    $action = $_GET['action'] ?? '';
    
    if($action == 'delete') {
        $id = $_GET['id'] ?? 0;
        
        $count = $pangkatModel->countPegawai($id);
        if($count > 0) {
            $_SESSION['error'] = "Tidak dapat menghapus pangkat! Masih ada {$count} pegawai dengan pangkat ini.";
        } else {
            if($pangkatModel->delete($id)) {
                $_SESSION['success'] = "Data pangkat berhasil dihapus!";
            } else {
                $_SESSION['error'] = "Gagal menghapus data pangkat!";
            }
        }
        
        header("Location: /simpeg_seruyan/app/views/admin/pangkat/index");
        exit();
    }
}
