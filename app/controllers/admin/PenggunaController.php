<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

ob_start();

session_start();
require_once __DIR__ . '/../../models/Pengguna.php';
require_once __DIR__ . '/../../models/Pegawai.php';

if(!isset($_SESSION['id_pengguna']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../../login");
    exit();
}

$penggunaModel = new Pengguna();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if($action == 'create') {
        error_log("=== CREATE ACTION START ===");
        
        try {
            $username = $_POST['username'] ?? '';
            $role = $_POST['role'] ?? '';
            $id_pegawai = !empty($_POST['id_pegawai']) ? (int)$_POST['id_pegawai'] : null;
            
            // Validasi: Role Pegawai wajib terhubung dengan data pegawai
            if($role === 'Pegawai' && !$id_pegawai) {
                $_SESSION['error'] = "Role Pegawai wajib terhubung dengan data pegawai! Silakan pilih pegawai.";
                ob_end_clean();
                header("Location: /simpeg_seruyan/app/views/admin/pengguna/create");
                exit();
            }
            
            // Validasi username
            if($penggunaModel->checkUsername($username)) {
                $_SESSION['error'] = "Username sudah digunakan!";
                ob_end_clean();
                header("Location: /simpeg_seruyan/app/views/admin/pengguna/create");
                exit();
            }
            
            // Validasi pegawai sudah punya akun
            if($id_pegawai && $penggunaModel->checkPegawaiAccount($id_pegawai)) {
                $_SESSION['error'] = "Pegawai ini sudah memiliki akun pengguna!";
                ob_end_clean();
                header("Location: /simpeg_seruyan/app/views/admin/pengguna/create");
                exit();
            }
            
            $data = [
                'username' => $username,
                'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
                'nama_lengkap' => $_POST['nama_lengkap'] ?? '',
                'role' => $_POST['role'],
                'id_pegawai' => $id_pegawai
            ];
            
            $result = $penggunaModel->create($data);
            
            error_log("Create result: " . ($result ? 'TRUE' : 'FALSE'));
            
            if($result) {
                $_SESSION['success'] = "Data pengguna berhasil ditambahkan!";
            } else {
                $_SESSION['error'] = "Gagal menambahkan data pengguna!";
            }
            
            ob_end_clean();
            header("Location: /simpeg_seruyan/app/views/admin/pengguna/index");
            exit();
            
        } catch(Exception $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
            error_log("PenggunaController CREATE Error: " . $e->getMessage());
            ob_end_clean();
            header("Location: /simpeg_seruyan/app/views/admin/pengguna/create");
            exit();
        }
    }
    
    if($action == 'update') {
        try {
            $id = (int)$_POST['id_pengguna'];
            $username = $_POST['username'] ?? '';
            $id_pegawai = !empty($_POST['id_pegawai']) ? (int)$_POST['id_pegawai'] : null;
            
            // Validasi username (exclude current user)
            if($penggunaModel->checkUsername($username, $id)) {
                $_SESSION['error'] = "Username sudah digunakan!";
                ob_end_clean();
                header("Location: /simpeg_seruyan/app/views/admin/pengguna/edit?id=" . $id);
                exit();
            }
            
            // Validasi pegawai sudah terhubung dengan akun lain
            if($id_pegawai && $penggunaModel->checkPegawaiAccount($id_pegawai, $id)) {
                $_SESSION['error'] = "Pegawai ini sudah terhubung dengan akun pengguna lain!";
                ob_end_clean();
                header("Location: /simpeg_seruyan/app/views/admin/pengguna/edit?id=" . $id);
                exit();
            }
            
            $data = [
                'username' => $username,
                'nama_lengkap' => $_POST['nama_lengkap'] ?? '',
                'role' => $_POST['role'],
                'id_pegawai' => $id_pegawai
            ];
            
            // Update password jika diisi
            if(!empty($_POST['password'])) {
                $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }
            
            if($penggunaModel->update($id, $data)) {
                $_SESSION['success'] = "Data pengguna berhasil diupdate!";
            } else {
                $_SESSION['error'] = "Gagal mengupdate data pengguna!";
            }
            
            ob_end_clean();
            header("Location: /simpeg_seruyan/app/views/admin/pengguna/index");
            exit();
            
        } catch(Exception $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
            error_log("PenggunaController UPDATE Error: " . $e->getMessage());
            ob_end_clean();
            header("Location: /simpeg_seruyan/app/views/admin/pengguna/edit?id=" . $id);
            exit();
        }
    }
}

if($_SERVER['REQUEST_METHOD'] == 'GET') {
    $action = $_GET['action'] ?? '';
    
    if($action == 'delete') {
        $id = (int)($_GET['id'] ?? 0);
        
        // Tidak bisa menghapus akun sendiri
        if($id == $_SESSION['id_pengguna']) {
            $_SESSION['error'] = "Tidak dapat menghapus akun Anda sendiri!";
            ob_end_clean();
            header("Location: /simpeg_seruyan/app/views/admin/pengguna/index");
            exit();
        }
        
        if($penggunaModel->delete($id)) {
            $_SESSION['success'] = "Data pengguna berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus data pengguna!";
        }
        
        ob_end_clean();
        header("Location: /simpeg_seruyan/app/views/admin/pengguna/index");
        exit();
    }
}

// Fallback redirect
if($_SERVER['REQUEST_METHOD'] == 'GET' && empty($_GET['action'])) {
    ob_end_clean();
    header("Location: /simpeg_seruyan/app/views/admin/pengguna/index");
    exit();
}
