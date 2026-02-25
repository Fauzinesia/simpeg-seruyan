<?php
require_once __DIR__ . '/../config/koneksi.php';

class Surat {
    private $conn;
    private $table = 'tb_surat';
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAll($jenis = '') {
        $query = "SELECT * FROM " . $this->table . " WHERE 1=1";
        
        if($jenis) {
            $query .= " AND jenis_surat = :jenis";
        }
        
        $query .= " ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        
        if($jenis) {
            $stmt->bindParam(':jenis', $jenis);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_surat = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    public function create($data) {
        try {
            error_log("=== Surat Model CREATE ===");
            error_log("Data: " . print_r($data, true));
            
            $query = "INSERT INTO " . $this->table . " 
                     (jenis_surat, nomor_surat, tanggal_surat, tanggal_terima, 
                      asal_surat, tujuan_surat, perihal, isi_surat, file_surat, 
                      penandatangan, status_disposisi, keterangan) 
                     VALUES 
                     (:jenis_surat, :nomor_surat, :tanggal_surat, :tanggal_terima, 
                      :asal_surat, :tujuan_surat, :perihal, :isi_surat, :file_surat, 
                      :penandatangan, :status_disposisi, :keterangan)";
            
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindValue(':jenis_surat', $data['jenis_surat'], PDO::PARAM_STR);
            $stmt->bindValue(':nomor_surat', $data['nomor_surat'], PDO::PARAM_STR);
            $stmt->bindValue(':tanggal_surat', $data['tanggal_surat'], PDO::PARAM_STR);
            $stmt->bindValue(':tanggal_terima', $data['tanggal_terima'], PDO::PARAM_STR);
            $stmt->bindValue(':asal_surat', $data['asal_surat'], PDO::PARAM_STR);
            $stmt->bindValue(':tujuan_surat', $data['tujuan_surat'], PDO::PARAM_STR);
            $stmt->bindValue(':perihal', $data['perihal'], PDO::PARAM_STR);
            $stmt->bindValue(':isi_surat', $data['isi_surat'], PDO::PARAM_STR);
            $stmt->bindValue(':file_surat', $data['file_surat'], PDO::PARAM_STR);
            $stmt->bindValue(':penandatangan', $data['penandatangan'], PDO::PARAM_STR);
            $stmt->bindValue(':status_disposisi', $data['status_disposisi'], PDO::PARAM_STR);
            $stmt->bindValue(':keterangan', $data['keterangan'], PDO::PARAM_STR);
            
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
                 jenis_surat = :jenis_surat,
                 nomor_surat = :nomor_surat,
                 tanggal_surat = :tanggal_surat,
                 tanggal_terima = :tanggal_terima,
                 asal_surat = :asal_surat,
                 tujuan_surat = :tujuan_surat,
                 perihal = :perihal,
                 isi_surat = :isi_surat,
                 file_surat = :file_surat,
                 penandatangan = :penandatangan,
                 status_disposisi = :status_disposisi,
                 keterangan = :keterangan
                 WHERE id_surat = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':jenis_surat', $data['jenis_surat'], PDO::PARAM_STR);
        $stmt->bindValue(':nomor_surat', $data['nomor_surat'], PDO::PARAM_STR);
        $stmt->bindValue(':tanggal_surat', $data['tanggal_surat'], PDO::PARAM_STR);
        $stmt->bindValue(':tanggal_terima', $data['tanggal_terima'], PDO::PARAM_STR);
        $stmt->bindValue(':asal_surat', $data['asal_surat'], PDO::PARAM_STR);
        $stmt->bindValue(':tujuan_surat', $data['tujuan_surat'], PDO::PARAM_STR);
        $stmt->bindValue(':perihal', $data['perihal'], PDO::PARAM_STR);
        $stmt->bindValue(':isi_surat', $data['isi_surat'], PDO::PARAM_STR);
        $stmt->bindValue(':file_surat', $data['file_surat'], PDO::PARAM_STR);
        $stmt->bindValue(':penandatangan', $data['penandatangan'], PDO::PARAM_STR);
        $stmt->bindValue(':status_disposisi', $data['status_disposisi'], PDO::PARAM_STR);
        $stmt->bindValue(':keterangan', $data['keterangan'], PDO::PARAM_STR);
        
        return $stmt->execute();
    }
    
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id_surat = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    
    public function countByJenis() {
        $query = "SELECT 
                 COUNT(*) as total,
                 SUM(CASE WHEN jenis_surat = 'Masuk' THEN 1 ELSE 0 END) as masuk,
                 SUM(CASE WHEN jenis_surat = 'Keluar' THEN 1 ELSE 0 END) as keluar
                 FROM " . $this->table;
        
        $stmt = $this->conn->query($query);
        return $stmt->fetch();
    }
    
    public function countByDisposisi() {
        $query = "SELECT 
                 SUM(CASE WHEN status_disposisi = 'Belum' THEN 1 ELSE 0 END) as belum,
                 SUM(CASE WHEN status_disposisi = 'Sudah' THEN 1 ELSE 0 END) as sudah
                 FROM " . $this->table . "
                 WHERE jenis_surat = 'Masuk'";
        
        $stmt = $this->conn->query($query);
        return $stmt->fetch();
    }
}
