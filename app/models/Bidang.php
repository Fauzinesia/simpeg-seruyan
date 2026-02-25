<?php
require_once __DIR__ . '/../config/koneksi.php';

class Bidang {
    private $conn;
    private $table = 'tb_bidang';
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY nama_bidang ASC";
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_bidang = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (nama_bidang, keterangan) 
                 VALUES (:nama_bidang, :keterangan)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama_bidang', $data['nama_bidang']);
        $stmt->bindParam(':keterangan', $data['keterangan']);
        
        return $stmt->execute();
    }
    
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " SET 
                 nama_bidang = :nama_bidang,
                 keterangan = :keterangan
                 WHERE id_bidang = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nama_bidang', $data['nama_bidang']);
        $stmt->bindParam(':keterangan', $data['keterangan']);
        
        return $stmt->execute();
    }
    
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id_bidang = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function countPegawai($id) {
        $query = "SELECT COUNT(*) as total FROM tb_pegawai WHERE id_bidang = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    }
}
