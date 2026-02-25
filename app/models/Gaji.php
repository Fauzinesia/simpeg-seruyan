<?php
require_once __DIR__ . '/../config/koneksi.php';

class Gaji {
    private $conn;
    private $table = 'tb_gaji';
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAll($bulan = '', $tahun = '', $status = '') {
        $query = "SELECT g.*, p.nip, p.nama, p.jabatan, p.status_kepegawaian 
                 FROM " . $this->table . " g
                 INNER JOIN tb_pegawai p ON g.id_pegawai = p.id_pegawai
                 WHERE 1=1";
        
        if($bulan) {
            $query .= " AND g.bulan = :bulan";
        }
        
        if($tahun) {
            $query .= " AND g.tahun = :tahun";
        }
        
        if($status) {
            $query .= " AND g.status_pembayaran = :status";
        }
        
        $query .= " ORDER BY g.tahun DESC, g.bulan DESC, p.nama ASC";
        
        $stmt = $this->conn->prepare($query);
        
        if($bulan) {
            $stmt->bindParam(':bulan', $bulan);
        }
        
        if($tahun) {
            $stmt->bindParam(':tahun', $tahun);
        }
        
        if($status) {
            $stmt->bindParam(':status', $status);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $query = "SELECT g.*, p.nip, p.nama, p.tempat_lahir, p.tanggal_lahir, 
                 p.jabatan, p.status_kepegawaian, b.nama_bidang, pk.nama_pangkat, pk.golongan
                 FROM " . $this->table . " g
                 INNER JOIN tb_pegawai p ON g.id_pegawai = p.id_pegawai
                 LEFT JOIN tb_bidang b ON p.id_bidang = b.id_bidang
                 LEFT JOIN tb_pangkat pk ON p.id_pangkat = pk.id_pangkat
                 WHERE g.id_gaji = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    public function getByPegawai($id_pegawai, $bulan = '', $tahun = '') {
        $query = "SELECT * FROM " . $this->table . " 
                 WHERE id_pegawai = :id_pegawai";
        
        if($bulan) {
            $query .= " AND bulan = :bulan";
        }
        
        if($tahun) {
            $query .= " AND tahun = :tahun";
        }
        
        $query .= " ORDER BY tahun DESC, bulan DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_pegawai', $id_pegawai);
        
        if($bulan) {
            $stmt->bindParam(':bulan', $bulan);
        }
        
        if($tahun) {
            $stmt->bindParam(':tahun', $tahun);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                 (id_pegawai, bulan, tahun, gaji_pokok, tunjangan, potongan, 
                  status_pembayaran, tanggal_pembayaran, metode_pembayaran, keterangan) 
                 VALUES 
                 (:id_pegawai, :bulan, :tahun, :gaji_pokok, :tunjangan, :potongan, 
                  :status_pembayaran, :tanggal_pembayaran, :metode_pembayaran, :keterangan)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_pegawai', $data['id_pegawai']);
        $stmt->bindParam(':bulan', $data['bulan']);
        $stmt->bindParam(':tahun', $data['tahun']);
        $stmt->bindParam(':gaji_pokok', $data['gaji_pokok']);
        $stmt->bindParam(':tunjangan', $data['tunjangan']);
        $stmt->bindParam(':potongan', $data['potongan']);
        $stmt->bindParam(':status_pembayaran', $data['status_pembayaran']);
        $stmt->bindParam(':tanggal_pembayaran', $data['tanggal_pembayaran']);
        $stmt->bindParam(':metode_pembayaran', $data['metode_pembayaran']);
        $stmt->bindParam(':keterangan', $data['keterangan']);
        
        return $stmt->execute();
    }
    
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " SET 
                 id_pegawai = :id_pegawai,
                 bulan = :bulan,
                 tahun = :tahun,
                 gaji_pokok = :gaji_pokok,
                 tunjangan = :tunjangan,
                 potongan = :potongan,
                 status_pembayaran = :status_pembayaran,
                 tanggal_pembayaran = :tanggal_pembayaran,
                 metode_pembayaran = :metode_pembayaran,
                 keterangan = :keterangan
                 WHERE id_gaji = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':id_pegawai', $data['id_pegawai']);
        $stmt->bindParam(':bulan', $data['bulan']);
        $stmt->bindParam(':tahun', $data['tahun']);
        $stmt->bindParam(':gaji_pokok', $data['gaji_pokok']);
        $stmt->bindParam(':tunjangan', $data['tunjangan']);
        $stmt->bindParam(':potongan', $data['potongan']);
        $stmt->bindParam(':status_pembayaran', $data['status_pembayaran']);
        $stmt->bindParam(':tanggal_pembayaran', $data['tanggal_pembayaran']);
        $stmt->bindParam(':metode_pembayaran', $data['metode_pembayaran']);
        $stmt->bindParam(':keterangan', $data['keterangan']);
        
        return $stmt->execute();
    }
    
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id_gaji = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function checkExists($id_pegawai, $bulan, $tahun) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " 
                 WHERE id_pegawai = :id_pegawai AND bulan = :bulan AND tahun = :tahun";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_pegawai', $id_pegawai);
        $stmt->bindParam(':bulan', $bulan);
        $stmt->bindParam(':tahun', $tahun);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result['total'] > 0;
    }
    
    public function getTotalByStatus($status = '') {
        $query = "SELECT COUNT(*) as total, SUM(total_gaji) as total_nominal 
                 FROM " . $this->table;
        
        if($status) {
            $query .= " WHERE status_pembayaran = :status";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if($status) {
            $stmt->bindParam(':status', $status);
        }
        
        $stmt->execute();
        return $stmt->fetch();
    }
}
