<?php
session_start();
require_once __DIR__ . '/../../models/Pegawai.php';

if(!isset($_SESSION['id_pengguna']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../../login");
    exit();
}

$pegawaiModel = new Pegawai();

// Handle POST requests
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if($action == 'create') {
        // Handle foto upload
        $foto = '';
        if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['foto']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if(in_array($ext, $allowed)) {
                $foto = time() . '_' . $filename;
                $uploadPath = __DIR__ . '/../../../uploads/foto_pegawai/' . $foto;
                move_uploaded_file($_FILES['foto']['tmp_name'], $uploadPath);
            }
        }
        
        // Convert empty strings to NULL for foreign keys
        $id_bidang = !empty($_POST['id_bidang']) ? (int)$_POST['id_bidang'] : null;
        $id_pangkat = !empty($_POST['id_pangkat']) ? (int)$_POST['id_pangkat'] : null;
        
        // Convert empty dates to NULL
        $tanggal_lahir = !empty($_POST['tanggal_lahir']) ? $_POST['tanggal_lahir'] : null;
        $tmt = !empty($_POST['tmt']) ? $_POST['tmt'] : null;
        
        $data = [
            'nip' => $_POST['nip'] ?? '',
            'nama' => $_POST['nama'],
            'tempat_lahir' => $_POST['tempat_lahir'] ?? '',
            'tanggal_lahir' => $tanggal_lahir,
            'jenis_kelamin' => $_POST['jenis_kelamin'] ?? '',
            'status_kepegawaian' => $_POST['status_kepegawaian'],
            'jabatan' => $_POST['jabatan'] ?? '',
            'id_bidang' => $id_bidang,
            'id_pangkat' => $id_pangkat,
            'tmt' => $tmt,
            'masa_kerja' => $_POST['masa_kerja'] ?? '',
            'pendidikan_terakhir' => $_POST['pendidikan_terakhir'] ?? '',
            'alamat' => $_POST['alamat'] ?? '',
            'no_hp' => $_POST['no_hp'] ?? '',
            'email' => $_POST['email'] ?? '',
            'foto' => $foto,
            'status_aktif' => $_POST['status_aktif'] ?? 'Aktif'
        ];
        
        if($pegawaiModel->create($data)) {
            $_SESSION['success'] = "Data pegawai berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan data pegawai!";
        }
        
        header("Location: /simpeg_seruyan/app/views/admin/pegawai/index");
        exit();
    }
    
    if($action == 'update') {
        $id = $_POST['id_pegawai'];
        
        // Handle foto upload
        $oldData = $pegawaiModel->getById($id);
        $foto = $oldData['foto'];
        
        if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['foto']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if(in_array($ext, $allowed)) {
                // Delete old foto if exists
                if($foto && file_exists(__DIR__ . '/../../../uploads/foto_pegawai/' . $foto)) {
                    unlink(__DIR__ . '/../../../uploads/foto_pegawai/' . $foto);
                }
                
                $foto = time() . '_' . $filename;
                $uploadPath = __DIR__ . '/../../../uploads/foto_pegawai/' . $foto;
                move_uploaded_file($_FILES['foto']['tmp_name'], $uploadPath);
            }
        }
        
        // Convert empty strings to NULL for foreign keys
        $id_bidang = !empty($_POST['id_bidang']) ? (int)$_POST['id_bidang'] : null;
        $id_pangkat = !empty($_POST['id_pangkat']) ? (int)$_POST['id_pangkat'] : null;
        
        // Convert empty dates to NULL
        $tanggal_lahir = !empty($_POST['tanggal_lahir']) ? $_POST['tanggal_lahir'] : null;
        $tmt = !empty($_POST['tmt']) ? $_POST['tmt'] : null;
        
        $data = [
            'nip' => $_POST['nip'] ?? '',
            'nama' => $_POST['nama'],
            'tempat_lahir' => $_POST['tempat_lahir'] ?? '',
            'tanggal_lahir' => $tanggal_lahir,
            'jenis_kelamin' => $_POST['jenis_kelamin'] ?? '',
            'status_kepegawaian' => $_POST['status_kepegawaian'],
            'jabatan' => $_POST['jabatan'] ?? '',
            'id_bidang' => $id_bidang,
            'id_pangkat' => $id_pangkat,
            'tmt' => $tmt,
            'masa_kerja' => $_POST['masa_kerja'] ?? '',
            'pendidikan_terakhir' => $_POST['pendidikan_terakhir'] ?? '',
            'alamat' => $_POST['alamat'] ?? '',
            'no_hp' => $_POST['no_hp'] ?? '',
            'email' => $_POST['email'] ?? '',
            'foto' => $foto,
            'status_aktif' => $_POST['status_aktif'] ?? 'Aktif'
        ];
        
        if($pegawaiModel->update($id, $data)) {
            $_SESSION['success'] = "Data pegawai berhasil diupdate!";
        } else {
            $_SESSION['error'] = "Gagal mengupdate data pegawai!";
        }
        
        header("Location: /simpeg_seruyan/app/views/admin/pegawai/index");
        exit();
    }
}

// Handle GET requests
if($_SERVER['REQUEST_METHOD'] == 'GET') {
    $action = $_GET['action'] ?? '';
    
    if($action == 'delete') {
        $id = $_GET['id'] ?? 0;
        
        // Get pegawai data to delete foto
        $pegawai = $pegawaiModel->getById($id);
        if($pegawai && $pegawai['foto']) {
            $fotoPath = __DIR__ . '/../../../uploads/foto_pegawai/' . $pegawai['foto'];
            if(file_exists($fotoPath)) {
                unlink($fotoPath);
            }
        }
        
        if($pegawaiModel->delete($id)) {
            $_SESSION['success'] = "Data pegawai berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus data pegawai!";
        }
        
        header("Location: /simpeg_seruyan/app/views/admin/pegawai/index");
        exit();
    }
}
