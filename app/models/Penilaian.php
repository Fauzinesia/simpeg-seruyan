<?php
require_once __DIR__ . '/../config/koneksi.php';

class Penilaian {
    private $conn;
    private $table = 'tb_penilaian_pegawai';
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAll($id_pegawai = null) {
        $query = "SELECT p.*, 
                         pg.nama as nama_pegawai,
                         pg.nip,
                         pg.jabatan,
                         b.nama_bidang
                  FROM " . $this->table . " p
                  INNER JOIN tb_pegawai pg ON p.id_pegawai = pg.id_pegawai
                  LEFT JOIN tb_bidang b ON pg.id_bidang = b.id_bidang
                  WHERE 1=1";
        
        if($id_pegawai) {
            $query .= " AND p.id_pegawai = :id_pegawai";
        }
        
        $query .= " ORDER BY p.periode DESC, pg.nama ASC";
        
        $stmt = $this->conn->prepare($query);
        
        if($id_pegawai) {
            $stmt->bindParam(':id_pegawai', $id_pegawai, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $query = "SELECT p.*, 
                         pg.nama as nama_pegawai,
                         pg.nip,
                         pg.jabatan,
                         b.nama_bidang
                  FROM " . $this->table . " p
                  INNER JOIN tb_pegawai pg ON p.id_pegawai = pg.id_pegawai
                  LEFT JOIN tb_bidang b ON pg.id_bidang = b.id_bidang
                  WHERE p.id_penilaian = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    public function create($data) {
        try {
            error_log("=== Penilaian Model CREATE ===");
            error_log("Data: " . print_r($data, true));
            
            $query = "INSERT INTO " . $this->table . " 
                     (id_pegawai, periode, kedisiplinan, kinerja, perilaku, 
                      kategori, evaluator, catatan) 
                     VALUES 
                     (:id_pegawai, :periode, :kedisiplinan, :kinerja, :perilaku, 
                      :kategori, :evaluator, :catatan)";
            
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindValue(':id_pegawai', $data['id_pegawai'], PDO::PARAM_INT);
            $stmt->bindValue(':periode', $data['periode'], PDO::PARAM_STR);
            $stmt->bindValue(':kedisiplinan', $data['kedisiplinan'], PDO::PARAM_INT);
            $stmt->bindValue(':kinerja', $data['kinerja'], PDO::PARAM_INT);
            $stmt->bindValue(':perilaku', $data['perilaku'], PDO::PARAM_INT);
            $stmt->bindValue(':kategori', $data['kategori'], PDO::PARAM_STR);
            $stmt->bindValue(':evaluator', $data['evaluator'], PDO::PARAM_STR);
            $stmt->bindValue(':catatan', $data['catatan'], PDO::PARAM_STR);
            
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
                  id_pegawai = :id_pegawai,
                  periode = :periode,
                  kedisiplinan = :kedisiplinan,
                  kinerja = :kinerja,
                  perilaku = :perilaku,
                  kategori = :kategori,
                  evaluator = :evaluator,
                  catatan = :catatan
                  WHERE id_penilaian = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':id_pegawai', $data['id_pegawai'], PDO::PARAM_INT);
        $stmt->bindValue(':periode', $data['periode'], PDO::PARAM_STR);
        $stmt->bindValue(':kedisiplinan', $data['kedisiplinan'], PDO::PARAM_INT);
        $stmt->bindValue(':kinerja', $data['kinerja'], PDO::PARAM_INT);
        $stmt->bindValue(':perilaku', $data['perilaku'], PDO::PARAM_INT);
        $stmt->bindValue(':kategori', $data['kategori'], PDO::PARAM_STR);
        $stmt->bindValue(':evaluator', $data['evaluator'], PDO::PARAM_STR);
        $stmt->bindValue(':catatan', $data['catatan'], PDO::PARAM_STR);
        
        return $stmt->execute();
    }
    
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id_penilaian = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    
    public function getByPegawai($id_pegawai) {
        return $this->getAll($id_pegawai);
    }
    
    public function getStatistik() {
        $query = "SELECT 
                  COUNT(*) as total,
                  AVG(kedisiplinan + kinerja + perilaku) as rata_rata,
                  SUM(CASE WHEN kategori = 'Sangat Baik' THEN 1 ELSE 0 END) as sangat_baik,
                  SUM(CASE WHEN kategori = 'Baik' THEN 1 ELSE 0 END) as baik,
                  SUM(CASE WHEN kategori = 'Cukup' THEN 1 ELSE 0 END) as cukup,
                  SUM(CASE WHEN kategori = 'Kurang' THEN 1 ELSE 0 END) as kurang
                  FROM " . $this->table;
        
        $stmt = $this->conn->query($query);
        return $stmt->fetch();
    }
    
    public function checkDuplicate($id_pegawai, $periode, $exclude_id = 0) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " 
                  WHERE id_pegawai = :id_pegawai AND periode = :periode";
        
        if($exclude_id > 0) {
            $query .= " AND id_penilaian != :exclude_id";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_pegawai', $id_pegawai, PDO::PARAM_INT);
        $stmt->bindParam(':periode', $periode);
        
        if($exclude_id > 0) {
            $stmt->bindParam(':exclude_id', $exclude_id, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] > 0;
    }
}
