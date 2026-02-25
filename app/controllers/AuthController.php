<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

class AuthController {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function login($username, $password) {
        try {
            $query = "SELECT p.*, pg.nama as nama_pegawai 
                     FROM tb_pengguna p
                     LEFT JOIN tb_pegawai pg ON p.id_pegawai = pg.id_pegawai
                     WHERE p.username = :username 
                     LIMIT 1";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            if($stmt->rowCount() > 0) {
                $user = $stmt->fetch();
                
                if(password_verify($password, $user['password'])) {
                    $_SESSION['id_pengguna'] = $user['id_pengguna'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['nama_lengkap'] = $user['nama_lengkap'] ?? $user['nama_pegawai'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['id_pegawai'] = $user['id_pegawai'];
                    
                    if($user['role'] == 'Admin') {
                        header("Location: /simpeg_seruyan/app/views/admin/dashboard/index");
                    } else {
                        header("Location: /simpeg_seruyan/app/views/pegawai/dashboard/index");
                    }
                    exit();
                } else {
                    $_SESSION['error'] = "Password salah!";
                    header("Location: /simpeg_seruyan/login");
                    exit();
                }
            } else {
                $_SESSION['error'] = "Username tidak ditemukan!";
                header("Location: /simpeg_seruyan/login");
                exit();
            }
        } catch(PDOException $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
            header("Location: /simpeg_seruyan/login");
            exit();
        }
    }
    
    public function logout() {
        session_destroy();
        header("Location: /simpeg_seruyan/login");
        exit();
    }
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $auth = new AuthController();
    
    if(isset($_POST['action'])) {
        if($_POST['action'] == 'login') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if(!empty($username) && !empty($password)) {
                $auth->login($username, $password);
            } else {
                $_SESSION['error'] = "Username dan Password harus diisi!";
                header("Location: /simpeg_seruyan/login");
                exit();
            }
        }
    }
} elseif($_SERVER['REQUEST_METHOD'] == 'GET') {
    if(isset($_GET['action']) && $_GET['action'] == 'logout') {
        $auth = new AuthController();
        $auth->logout();
    }
}
?>
