<?php
require_once __DIR__ . '/../config/koneksi.php';

class Pengguna {
    private $conn;
    private $table = 'tb_pengguna';
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAll($role = '') {
        $query = "SELECT p.*, 
                         pg.nama as nama_pegawai, 
                         pg.nip,
                         pg.jabatan
                  FROM " . $this->table . " p
                  LEFT JOIN tb_pegawai pg ON p.id_pegawai = pg.id_pegawai
                  WHERE 1=1";
        
        if($role) {
            $query .= " AND p.role = :role";
        }
        
        $query .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        
        if($role) {
            $stmt->bindParam(':role', $role);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $query = "SELECT p.*, 
                         pg.nama as nama_pegawai, 
                         pg.nip,
                         pg.jabatan,
                         pg.email as email_pegawai
                  FROM " . $this->table . " p
                  LEFT JOIN tb_pegawai pg ON p.id_pegawai = pg.id_pegawai
                  WHERE p.id_pengguna = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    public function checkUsername($username, $exclude_id = 0) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " 
                  WHERE username = :username";
        
        if($exclude_id > 0) {
            $query .= " AND id_pengguna != :exclude_id";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        
        if($exclude_id > 0) {
            $stmt->bindParam(':exclude_id', $exclude_id, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] > 0;
    }
    
    public function checkPegawaiAccount($id_pegawai, $exclude_id = 0) {
        if(empty($id_pegawai)) return false;
        
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " 
                  WHERE id_pegawai = :id_pegawai";
        
        if($exclude_id > 0) {
            $query .= " AND id_pengguna != :exclude_id";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_pegawai', $id_pegawai, PDO::PARAM_INT);
        
        if($exclude_id > 0) {
            $stmt->bindParam(':exclude_id', $exclude_id, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] > 0;
    }
    
    public function create($data) {
        try {
            error_log("=== Pengguna Model CREATE ===");
            error_log("Data: " . print_r($data, true));
            
            $query = "INSERT INTO " . $this->table . " 
                     (username, password, nama_lengkap, role, id_pegawai) 
                     VALUES 
                     (:username, :password, :nama_lengkap, :role, :id_pegawai)";
            
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindValue(':username', $data['username'], PDO::PARAM_STR);
            $stmt->bindValue(':password', $data['password'], PDO::PARAM_STR);
            $stmt->bindValue(':nama_lengkap', $data['nama_lengkap'], PDO::PARAM_STR);
            $stmt->bindValue(':role', $data['role'], PDO::PARAM_STR);
            
            // Handle id_pegawai yang bisa null
            if(empty($data['id_pegawai'])) {
                $stmt->bindValue(':id_pegawai', null, PDO::PARAM_NULL);
            } else {
                $stmt->bindValue(':id_pegawai', $data['id_pegawai'], PDO::PARAM_INT);
            }
            
            $result = $stmt->execute();
            
            if(!$result) {
                error_log("Execute failed! Error: " . print_r($stmt->errorInfo(), true));
            } else {
                error_log("Insert successful! Last ID: " . $this->conn->lastInsertId());
            }
            
            return $result;
            
        } catch(PDOException $e) {
            error_log("PDO Error in create: " . $e->getMessage());
            throw $e;
        }
    }
    
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " SET 
                  username = :username,
                  nama_lengkap = :nama_lengkap,
                  role = :role,
                  id_pegawai = :id_pegawai";
        
        if(isset($data['password']) && !empty($data['password'])) {
            $query .= ", password = :password";
        }
        
        $query .= " WHERE id_pengguna = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':username', $data['username'], PDO::PARAM_STR);
        $stmt->bindValue(':nama_lengkap', $data['nama_lengkap'], PDO::PARAM_STR);
        $stmt->bindValue(':role', $data['role'], PDO::PARAM_STR);
        
        // Handle id_pegawai yang bisa null
        if(empty($data['id_pegawai'])) {
            $stmt->bindValue(':id_pegawai', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':id_pegawai', $data['id_pegawai'], PDO::PARAM_INT);
        }
        
        if(isset($data['password']) && !empty($data['password'])) {
            $stmt->bindValue(':password', $data['password'], PDO::PARAM_STR);
        }
        
        return $stmt->execute();
    }
    
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id_pengguna = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    
    public function countByRole() {
        $query = "SELECT 
                  COUNT(*) as total,
                  SUM(CASE WHEN role = 'Admin' THEN 1 ELSE 0 END) as admin,
                  SUM(CASE WHEN role = 'Pegawai' THEN 1 ELSE 0 END) as pegawai
                  FROM " . $this->table;
        
        $stmt = $this->conn->query($query);
        return $stmt->fetch();
    }
}
