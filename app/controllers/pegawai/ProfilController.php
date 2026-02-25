<?php
session_start();
require_once __DIR__ . '/../../models/Pegawai.php';

if(!isset($_SESSION['id_pengguna']) || $_SESSION['role'] != 'Pegawai') {
    header("Location: /simpeg_seruyan/login");
    exit();
}

$pegawaiModel = new Pegawai();
$id_pegawai = $_SESSION['id_pegawai'] ?? null;

if(!$id_pegawai) {
    $_SESSION['error'] = "Data pegawai tidak ditemukan!";
    header("Location: /simpeg_seruyan/app/views/pegawai/dashboard/index");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    // Update Foto
    if($action == 'update_foto') {
        try {
            $pegawai = $pegawaiModel->getById($id_pegawai);
            $old_foto = $pegawai['foto'];
            
            if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $filename = $_FILES['foto']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                $filesize = $_FILES['foto']['size'];
                
                // Validasi
                if(!in_array($ext, $allowed)) {
                    $_SESSION['error'] = "Format file tidak diizinkan! Gunakan JPG, PNG, atau GIF.";
                    header("Location: /simpeg_seruyan/app/views/pegawai/profil/index");
                    exit();
                }
                
                if($filesize > 2 * 1024 * 1024) { // 2MB
                    $_SESSION['error'] = "Ukuran file terlalu besar! Maksimal 2MB.";
                    header("Location: /simpeg_seruyan/app/views/pegawai/profil/index");
                    exit();
                }
                
                // Delete old foto
                if($old_foto && file_exists(__DIR__ . '/../../../uploads/foto_pegawai/' . $old_foto)) {
                    unlink(__DIR__ . '/../../../uploads/foto_pegawai/' . $old_foto);
                }
                
                // Upload new foto
                $new_foto = time() . '_' . $filename;
                $uploadPath = __DIR__ . '/../../../uploads/foto_pegawai/' . $new_foto;
                
                if(move_uploaded_file($_FILES['foto']['tmp_name'], $uploadPath)) {
                    // Update database
                    $query = "UPDATE tb_pegawai SET foto = :foto WHERE id_pegawai = :id_pegawai";
                    $conn = $pegawaiModel->getConnection();
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':foto', $new_foto);
                    $stmt->bindParam(':id_pegawai', $id_pegawai);
                    
                    if($stmt->execute()) {
                        $_SESSION['success'] = "Foto profil berhasil diupdate!";
                    } else {
                        $_SESSION['error'] = "Gagal update foto di database!";
                    }
                } else {
                    $_SESSION['error'] = "Gagal upload foto!";
                }
            } else {
                $_SESSION['error'] = "Tidak ada file yang diupload!";
            }
            
        } catch(Exception $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
        }
        
        header("Location: /simpeg_seruyan/app/views/pegawai/profil/index");
        exit();
    }
    
    // Change Password
    if($action == 'change_password') {
        try {
            require_once __DIR__ . '/../../config/koneksi.php';
            $database = new Database();
            $conn = $database->getConnection();
            
            $password_lama = $_POST['password_lama'] ?? '';
            $password_baru = $_POST['password_baru'] ?? '';
            $password_konfirmasi = $_POST['password_konfirmasi'] ?? '';
            
            // Validasi
            if($password_baru !== $password_konfirmasi) {
                $_SESSION['error'] = "Password baru dan konfirmasi password tidak cocok!";
                header("Location: /simpeg_seruyan/app/views/pegawai/profil/index");
                exit();
            }
            
            if(strlen($password_baru) < 6) {
                $_SESSION['error'] = "Password baru minimal 6 karakter!";
                header("Location: /simpeg_seruyan/app/views/pegawai/profil/index");
                exit();
            }
            
            // Get current password
            $query = "SELECT password FROM tb_pengguna WHERE id_pengguna = :id_pengguna";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':id_pengguna', $_SESSION['id_pengguna']);
            $stmt->execute();
            $user = $stmt->fetch();
            
            // Verify old password
            if(!password_verify($password_lama, $user['password'])) {
                $_SESSION['error'] = "Password lama tidak sesuai!";
                header("Location: /simpeg_seruyan/app/views/pegawai/profil/index");
                exit();
            }
            
            // Update password
            $new_password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
            $query = "UPDATE tb_pengguna SET password = :password WHERE id_pengguna = :id_pengguna";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':password', $new_password_hash);
            $stmt->bindParam(':id_pengguna', $_SESSION['id_pengguna']);
            
            if($stmt->execute()) {
                $_SESSION['success'] = "Password berhasil diubah!";
            } else {
                $_SESSION['error'] = "Gagal mengubah password!";
            }
            
        } catch(Exception $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
        }
        
        header("Location: /simpeg_seruyan/app/views/pegawai/profil/index");
        exit();
    }
    
    // Update Kontak
    if($action == 'update_kontak') {
        try {
            $alamat = $_POST['alamat'] ?? '';
            $no_hp = $_POST['no_hp'] ?? '';
            $email = $_POST['email'] ?? '';
            
            $query = "UPDATE tb_pegawai SET 
                      alamat = :alamat,
                      no_hp = :no_hp,
                      email = :email
                      WHERE id_pegawai = :id_pegawai";
            
            require_once __DIR__ . '/../../config/koneksi.php';
            $database = new Database();
            $conn = $database->getConnection();
            
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':alamat', $alamat);
            $stmt->bindParam(':no_hp', $no_hp);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id_pegawai', $id_pegawai);
            
            if($stmt->execute()) {
                $_SESSION['success'] = "Data kontak berhasil diupdate!";
            } else {
                $_SESSION['error'] = "Gagal update data kontak!";
            }
            
        } catch(Exception $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
        }
        
        header("Location: /simpeg_seruyan/app/views/pegawai/profil/index");
        exit();
    }
}

// Redirect jika tidak ada action
header("Location: /simpeg_seruyan/app/views/pegawai/profil/index");
exit();
