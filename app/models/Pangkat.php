<?php
require_once __DIR__ . '/../config/koneksi.php';

class Pangkat {
    private $conn;
    private $table = 'tb_pangkat';
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAll($status_berlaku = '') {
        $query = "SELECT * FROM " . $this->table;
        
        if($status_berlaku) {
            $query .= " WHERE status_berlaku = :status_berlaku";
        }
        
        $query .= " ORDER BY golongan ASC";
        
        $stmt = $this->conn->prepare($query);
        
        if($status_berlaku) {
            $stmt->bindParam(':status_berlaku', $status_berlaku);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_pangkat = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (nama_pangkat, golongan, status_berlaku, keterangan) 
                 VALUES (:nama_pangkat, :golongan, :status_berlaku, :keterangan)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama_pangkat', $data['nama_pangkat']);
        $stmt->bindParam(':golongan', $data['golongan']);
        $stmt->bindParam(':status_berlaku', $data['status_berlaku']);
        $stmt->bindParam(':keterangan', $data['keterangan']);
        
        return $stmt->execute();
    }
    
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " SET 
                 nama_pangkat = :nama_pangkat,
                 golongan = :golongan,
                 status_berlaku = :status_berlaku,
                 keterangan = :keterangan
                 WHERE id_pangkat = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nama_pangkat', $data['nama_pangkat']);
        $stmt->bindParam(':golongan', $data['golongan']);
        $stmt->bindParam(':status_berlaku', $data['status_berlaku']);
        $stmt->bindParam(':keterangan', $data['keterangan']);
        
        return $stmt->execute();
    }
    
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id_pangkat = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function countPegawai($id) {
        $query = "SELECT COUNT(*) as total FROM tb_pegawai WHERE id_pangkat = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    }
}
