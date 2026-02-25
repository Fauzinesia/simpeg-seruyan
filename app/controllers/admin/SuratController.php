<?php
// Debug mode - show errors
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

// Start output buffering to prevent header issues
ob_start();

session_start();
require_once __DIR__ . '/../../models/Surat.php';

if(!isset($_SESSION['id_pengguna']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../../login");
    exit();
}

$suratModel = new Surat();

// Debug - tampilkan POST data
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    error_log("=== SuratController DEBUG ===");
    error_log("POST Data: " . print_r($_POST, true));
    error_log("FILES: " . print_r($_FILES, true));
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if($action == 'create') {
        echo "<!-- DEBUG: Controller CREATE action reached -->\n";
        error_log("=== CREATE ACTION START ===");
        
        try {
            // Handle file upload
            $file_surat = '';
            if(isset($_FILES['file_surat']) && $_FILES['file_surat']['error'] == 0) {
                $allowed = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
                $filename = $_FILES['file_surat']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                
                if(in_array($ext, $allowed)) {
                    $file_surat = time() . '_' . $filename;
                    $uploadPath = __DIR__ . '/../../../uploads/surat/' . $file_surat;
                    
                    if(!move_uploaded_file($_FILES['file_surat']['tmp_name'], $uploadPath)) {
                        $_SESSION['error'] = "Gagal mengupload file!";
                        ob_end_clean();
                        header("Location: /simpeg_seruyan/app/views/admin/surat/create");
                        exit();
                    }
                } else {
                    $_SESSION['error'] = "Format file tidak didukung! Gunakan: PDF, DOC, DOCX, JPG, PNG";
                    ob_end_clean();
                    header("Location: /simpeg_seruyan/app/views/admin/surat/create");
                    exit();
                }
            }
            
            $data = [
                'jenis_surat' => $_POST['jenis_surat'],
                'nomor_surat' => $_POST['nomor_surat'] ?? '',
                'tanggal_surat' => $_POST['tanggal_surat'] ?? '',
                'tanggal_terima' => $_POST['tanggal_terima'] ?? '',
                'asal_surat' => $_POST['asal_surat'] ?? '',
                'tujuan_surat' => $_POST['tujuan_surat'] ?? '',
                'perihal' => $_POST['perihal'] ?? '',
                'isi_surat' => $_POST['isi_surat'] ?? '',
                'file_surat' => $file_surat,
                'penandatangan' => $_POST['penandatangan'] ?? '',
                'status_disposisi' => $_POST['status_disposisi'] ?? 'Belum',
                'keterangan' => $_POST['keterangan'] ?? ''
            ];
            
            $result = $suratModel->create($data);
            
            error_log("Create result: " . ($result ? 'TRUE' : 'FALSE'));
            
            if($result) {
                $_SESSION['success'] = "Data surat berhasil ditambahkan!";
            } else {
                $_SESSION['error'] = "Gagal menambahkan data surat!";
            }
            
            ob_end_clean();
            header("Location: /simpeg_seruyan/app/views/admin/surat/index");
            exit();
            
        } catch(Exception $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
            error_log("SuratController CREATE Error: " . $e->getMessage());
            ob_end_clean();
            header("Location: /simpeg_seruyan/app/views/admin/surat/create");
            exit();
        }
    }
    
    if($action == 'update') {
        try {
            $id = $_POST['id_surat'];
            
            // Get old data for file handling
            $oldData = $suratModel->getById($id);
            $file_surat = $oldData['file_surat'];
            
            // Handle file upload
            if(isset($_FILES['file_surat']) && $_FILES['file_surat']['error'] == 0) {
                $allowed = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
                $filename = $_FILES['file_surat']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                
                if(in_array($ext, $allowed)) {
                    // Delete old file if exists
                    if($file_surat && file_exists(__DIR__ . '/../../../uploads/surat/' . $file_surat)) {
                        unlink(__DIR__ . '/../../../uploads/surat/' . $file_surat);
                    }
                    
                    $file_surat = time() . '_' . $filename;
                    $uploadPath = __DIR__ . '/../../../uploads/surat/' . $file_surat;
                    move_uploaded_file($_FILES['file_surat']['tmp_name'], $uploadPath);
                }
            }
            
            $data = [
                'jenis_surat' => $_POST['jenis_surat'],
                'nomor_surat' => $_POST['nomor_surat'] ?? '',
                'tanggal_surat' => $_POST['tanggal_surat'] ?? '',
                'tanggal_terima' => $_POST['tanggal_terima'] ?? '',
                'asal_surat' => $_POST['asal_surat'] ?? '',
                'tujuan_surat' => $_POST['tujuan_surat'] ?? '',
                'perihal' => $_POST['perihal'] ?? '',
                'isi_surat' => $_POST['isi_surat'] ?? '',
                'file_surat' => $file_surat,
                'penandatangan' => $_POST['penandatangan'] ?? '',
                'status_disposisi' => $_POST['status_disposisi'] ?? 'Belum',
                'keterangan' => $_POST['keterangan'] ?? ''
            ];
            
            if($suratModel->update($id, $data)) {
                $_SESSION['success'] = "Data surat berhasil diupdate!";
            } else {
                $_SESSION['error'] = "Gagal mengupdate data surat!";
            }
            
            ob_end_clean();
            header("Location: /simpeg_seruyan/app/views/admin/surat/index");
            exit();
            
        } catch(Exception $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
            error_log("SuratController UPDATE Error: " . $e->getMessage());
            ob_end_clean();
            header("Location: /simpeg_seruyan/app/views/admin/surat/edit?id=" . $id);
            exit();
        }
    }
}

if($_SERVER['REQUEST_METHOD'] == 'GET') {
    $action = $_GET['action'] ?? '';
    
    if($action == 'delete') {
        $id = $_GET['id'] ?? 0;
        
        // Get surat data to delete file
        $surat = $suratModel->getById($id);
        if($surat && $surat['file_surat']) {
            $filePath = __DIR__ . '/../../../uploads/surat/' . $surat['file_surat'];
            if(file_exists($filePath)) {
                unlink($filePath);
            }
        }
        
        if($suratModel->delete($id)) {
            $_SESSION['success'] = "Data surat berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus data surat!";
        }
        
        ob_end_clean();
        header("Location: /simpeg_seruyan/app/views/admin/surat/index");
        exit();
    }
}

// Fallback jika controller diakses langsung tanpa action
if($_SERVER['REQUEST_METHOD'] == 'GET' && empty($_GET['action'])) {
    error_log("Controller accessed without action - redirecting to index");
    ob_end_clean();
    header("Location: /simpeg_seruyan/app/views/admin/surat/index");
    exit();
}

// Jika POST tapi tidak ada action yang cocok
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    error_log("POST request but no matching action: " . ($_POST['action'] ?? 'none'));
    $_SESSION['error'] = "Invalid action!";
    ob_end_clean();
    header("Location: /simpeg_seruyan/app/views/admin/surat/index");
    exit();
}
