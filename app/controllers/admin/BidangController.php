<?php
session_start();
require_once __DIR__ . '/../../models/Bidang.php';

if(!isset($_SESSION['id_pengguna']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../../login");
    exit();
}

$bidangModel = new Bidang();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if($action == 'create') {
        $data = [
            'nama_bidang' => $_POST['nama_bidang'],
            'keterangan' => $_POST['keterangan'] ?? ''
        ];
        
        if($bidangModel->create($data)) {
            $_SESSION['success'] = "Data bidang berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan data bidang!";
        }
        
        header("Location: /simpeg_seruyan/app/views/admin/bidang/index");
        exit();
    }
    
    if($action == 'update') {
        $id = $_POST['id_bidang'];
        
        $data = [
            'nama_bidang' => $_POST['nama_bidang'],
            'keterangan' => $_POST['keterangan'] ?? ''
        ];
        
        if($bidangModel->update($id, $data)) {
            $_SESSION['success'] = "Data bidang berhasil diupdate!";
        } else {
            $_SESSION['error'] = "Gagal mengupdate data bidang!";
        }
        
        header("Location: /simpeg_seruyan/app/views/admin/bidang/index");
        exit();
    }
}

if($_SERVER['REQUEST_METHOD'] == 'GET') {
    $action = $_GET['action'] ?? '';
    
    if($action == 'delete') {
        $id = $_GET['id'] ?? 0;
        
        $count = $bidangModel->countPegawai($id);
        if($count > 0) {
            $_SESSION['error'] = "Tidak dapat menghapus bidang! Masih ada {$count} pegawai di bidang ini.";
        } else {
            if($bidangModel->delete($id)) {
                $_SESSION['success'] = "Data bidang berhasil dihapus!";
            } else {
                $_SESSION['error'] = "Gagal menghapus data bidang!";
            }
        }
        
        header("Location: /simpeg_seruyan/app/views/admin/bidang/index");
        exit();
    }
}
