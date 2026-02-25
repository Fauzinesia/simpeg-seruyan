<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

ob_start();

session_start();
require_once __DIR__ . '/../../models/Penilaian.php';
require_once __DIR__ . '/../../models/Pegawai.php';

if(!isset($_SESSION['id_pengguna']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../../login");
    exit();
}

$penilaianModel = new Penilaian();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if($action == 'create') {
        error_log("=== CREATE ACTION START ===");
        
        try {
            $id_pegawai = (int)$_POST['id_pegawai'];
            $periode = $_POST['periode'];
            
            // Validasi duplicate
            if($penilaianModel->checkDuplicate($id_pegawai, $periode)) {
                $_SESSION['error'] = "Penilaian untuk pegawai ini pada periode tersebut sudah ada!";
                ob_end_clean();
                header("Location: /simpeg_seruyan/app/views/admin/penilaian/create");
                exit();
            }
            
            // Hitung kategori berdasarkan total nilai
            $kedisiplinan = (int)$_POST['kedisiplinan'];
            $kinerja = (int)$_POST['kinerja'];
            $perilaku = (int)$_POST['perilaku'];
            $total = $kedisiplinan + $kinerja + $perilaku;
            
            // Tentukan kategori
            if($total >= 270) {
                $kategori = 'Sangat Baik';
            } elseif($total >= 210) {
                $kategori = 'Baik';
            } elseif($total >= 150) {
                $kategori = 'Cukup';
            } else {
                $kategori = 'Kurang';
            }
            
            $data = [
                'id_pegawai' => $id_pegawai,
                'periode' => $periode,
                'kedisiplinan' => $kedisiplinan,
                'kinerja' => $kinerja,
                'perilaku' => $perilaku,
                'kategori' => $kategori,
                'evaluator' => $_POST['evaluator'] ?? '',
                'catatan' => $_POST['catatan'] ?? ''
            ];
            
            $result = $penilaianModel->create($data);
            
            if($result) {
                $_SESSION['success'] = "Data penilaian berhasil ditambahkan!";
            } else {
                $_SESSION['error'] = "Gagal menambahkan data penilaian!";
            }
            
            ob_end_clean();
            header("Location: /simpeg_seruyan/app/views/admin/penilaian/index");
            exit();
            
        } catch(Exception $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
            error_log("PenilaianController CREATE Error: " . $e->getMessage());
            ob_end_clean();
            header("Location: /simpeg_seruyan/app/views/admin/penilaian/create");
            exit();
        }
    }
    
    if($action == 'update') {
        try {
            $id = (int)$_POST['id_penilaian'];
            $id_pegawai = (int)$_POST['id_pegawai'];
            $periode = $_POST['periode'];
            
            // Validasi duplicate (exclude current)
            if($penilaianModel->checkDuplicate($id_pegawai, $periode, $id)) {
                $_SESSION['error'] = "Penilaian untuk pegawai ini pada periode tersebut sudah ada!";
                ob_end_clean();
                header("Location: /simpeg_seruyan/app/views/admin/penilaian/edit?id=" . $id);
                exit();
            }
            
            // Hitung kategori
            $kedisiplinan = (int)$_POST['kedisiplinan'];
            $kinerja = (int)$_POST['kinerja'];
            $perilaku = (int)$_POST['perilaku'];
            $total = $kedisiplinan + $kinerja + $perilaku;
            
            if($total >= 270) {
                $kategori = 'Sangat Baik';
            } elseif($total >= 210) {
                $kategori = 'Baik';
            } elseif($total >= 150) {
                $kategori = 'Cukup';
            } else {
                $kategori = 'Kurang';
            }
            
            $data = [
                'id_pegawai' => $id_pegawai,
                'periode' => $periode,
                'kedisiplinan' => $kedisiplinan,
                'kinerja' => $kinerja,
                'perilaku' => $perilaku,
                'kategori' => $kategori,
                'evaluator' => $_POST['evaluator'] ?? '',
                'catatan' => $_POST['catatan'] ?? ''
            ];
            
            if($penilaianModel->update($id, $data)) {
                $_SESSION['success'] = "Data penilaian berhasil diupdate!";
            } else {
                $_SESSION['error'] = "Gagal mengupdate data penilaian!";
            }
            
            ob_end_clean();
            header("Location: /simpeg_seruyan/app/views/admin/penilaian/index");
            exit();
            
        } catch(Exception $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
            error_log("PenilaianController UPDATE Error: " . $e->getMessage());
            ob_end_clean();
            header("Location: /simpeg_seruyan/app/views/admin/penilaian/edit?id=" . $id);
            exit();
        }
    }
}

if($_SERVER['REQUEST_METHOD'] == 'GET') {
    $action = $_GET['action'] ?? '';
    
    if($action == 'delete') {
        $id = (int)($_GET['id'] ?? 0);
        
        if($penilaianModel->delete($id)) {
            $_SESSION['success'] = "Data penilaian berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus data penilaian!";
        }
        
        ob_end_clean();
        header("Location: /simpeg_seruyan/app/views/admin/penilaian/index");
        exit();
    }
}

// Fallback redirect
if($_SERVER['REQUEST_METHOD'] == 'GET' && empty($_GET['action'])) {
    ob_end_clean();
    header("Location: /simpeg_seruyan/app/views/admin/penilaian/index");
    exit();
}
