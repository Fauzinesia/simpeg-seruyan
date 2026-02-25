<?php
require_once __DIR__ . '/../config/koneksi.php';

class Pegawai {
    private $conn;
    private $table = 'tb_pegawai';
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAll() {
        $query = "SELECT p.*, 
                         b.nama_bidang, 
                         pk.nama_pangkat, 
                         pk.golongan 
                  FROM " . $this->table . " p
                  LEFT JOIN tb_bidang b ON p.id_bidang = b.id_bidang
                  LEFT JOIN tb_pangkat pk ON p.id_pangkat = pk.id_pangkat
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $query = "SELECT p.*, 
                         b.nama_bidang, 
                         pk.nama_pangkat, 
                         pk.golongan 
                  FROM " . $this->table . " p
                  LEFT JOIN tb_bidang b ON p.id_bidang = b.id_bidang
                  LEFT JOIN tb_pangkat pk ON p.id_pangkat = pk.id_pangkat
                  WHERE p.id_pegawai = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (nip, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, status_kepegawaian, 
                   jabatan, id_bidang, id_pangkat, tmt, masa_kerja, pendidikan_terakhir, 
                   alamat, no_hp, email, foto, status_aktif) 
                  VALUES 
                  (:nip, :nama, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :status_kepegawaian, 
                   :jabatan, :id_bidang, :id_pangkat, :tmt, :masa_kerja, :pendidikan_terakhir, 
                   :alamat, :no_hp, :email, :foto, :status_aktif)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindValue(':nip', $data['nip'], PDO::PARAM_STR);
        $stmt->bindValue(':nama', $data['nama'], PDO::PARAM_STR);
        $stmt->bindValue(':tempat_lahir', $data['tempat_lahir'], PDO::PARAM_STR);
        $stmt->bindValue(':tanggal_lahir', $data['tanggal_lahir'], $data['tanggal_lahir'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':jenis_kelamin', $data['jenis_kelamin'], PDO::PARAM_STR);
        $stmt->bindValue(':status_kepegawaian', $data['status_kepegawaian'], PDO::PARAM_STR);
        $stmt->bindValue(':jabatan', $data['jabatan'], PDO::PARAM_STR);
        $stmt->bindValue(':id_bidang', $data['id_bidang'], $data['id_bidang'] ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $stmt->bindValue(':id_pangkat', $data['id_pangkat'], $data['id_pangkat'] ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $stmt->bindValue(':tmt', $data['tmt'], $data['tmt'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':masa_kerja', $data['masa_kerja'], PDO::PARAM_STR);
        $stmt->bindValue(':pendidikan_terakhir', $data['pendidikan_terakhir'], PDO::PARAM_STR);
        $stmt->bindValue(':alamat', $data['alamat'], PDO::PARAM_STR);
        $stmt->bindValue(':no_hp', $data['no_hp'], PDO::PARAM_STR);
        $stmt->bindValue(':email', $data['email'], PDO::PARAM_STR);
        $stmt->bindValue(':foto', $data['foto'], PDO::PARAM_STR);
        $stmt->bindValue(':status_aktif', $data['status_aktif'], PDO::PARAM_STR);
        
        return $stmt->execute();
    }
    
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " SET 
                  nip = :nip,
                  nama = :nama,
                  tempat_lahir = :tempat_lahir,
                  tanggal_lahir = :tanggal_lahir,
                  jenis_kelamin = :jenis_kelamin,
                  status_kepegawaian = :status_kepegawaian,
                  jabatan = :jabatan,
                  id_bidang = :id_bidang,
                  id_pangkat = :id_pangkat,
                  tmt = :tmt,
                  masa_kerja = :masa_kerja,
                  pendidikan_terakhir = :pendidikan_terakhir,
                  alamat = :alamat,
                  no_hp = :no_hp,
                  email = :email,
                  foto = :foto,
                  status_aktif = :status_aktif
                  WHERE id_pegawai = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':nip', $data['nip'], PDO::PARAM_STR);
        $stmt->bindValue(':nama', $data['nama'], PDO::PARAM_STR);
        $stmt->bindValue(':tempat_lahir', $data['tempat_lahir'], PDO::PARAM_STR);
        $stmt->bindValue(':tanggal_lahir', $data['tanggal_lahir'], $data['tanggal_lahir'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':jenis_kelamin', $data['jenis_kelamin'], PDO::PARAM_STR);
        $stmt->bindValue(':status_kepegawaian', $data['status_kepegawaian'], PDO::PARAM_STR);
        $stmt->bindValue(':jabatan', $data['jabatan'], PDO::PARAM_STR);
        $stmt->bindValue(':id_bidang', $data['id_bidang'], $data['id_bidang'] ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $stmt->bindValue(':id_pangkat', $data['id_pangkat'], $data['id_pangkat'] ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $stmt->bindValue(':tmt', $data['tmt'], $data['tmt'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':masa_kerja', $data['masa_kerja'], PDO::PARAM_STR);
        $stmt->bindValue(':pendidikan_terakhir', $data['pendidikan_terakhir'], PDO::PARAM_STR);
        $stmt->bindValue(':alamat', $data['alamat'], PDO::PARAM_STR);
        $stmt->bindValue(':no_hp', $data['no_hp'], PDO::PARAM_STR);
        $stmt->bindValue(':email', $data['email'], PDO::PARAM_STR);
        $stmt->bindValue(':foto', $data['foto'], PDO::PARAM_STR);
        $stmt->bindValue(':status_aktif', $data['status_aktif'], PDO::PARAM_STR);
        
        return $stmt->execute();
    }
    
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id_pegawai = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    
    public function countByStatus() {
        $query = "SELECT 
                  COUNT(*) as total,
                  SUM(CASE WHEN status_kepegawaian = 'PNS' THEN 1 ELSE 0 END) as pns,
                  SUM(CASE WHEN status_kepegawaian = 'PPPK' THEN 1 ELSE 0 END) as pppk,
                  SUM(CASE WHEN status_kepegawaian = 'Honorer' THEN 1 ELSE 0 END) as honorer
                  FROM " . $this->table . " 
                  WHERE status_aktif = 'Aktif'";
        
        $stmt = $this->conn->query($query);
        return $stmt->fetch();
    }
    
    public function getWithoutAccount() {
        $query = "SELECT p.* 
                  FROM " . $this->table . " p
                  LEFT JOIN tb_pengguna u ON p.id_pegawai = u.id_pegawai
                  WHERE u.id_pengguna IS NULL 
                  AND p.status_aktif = 'Aktif'
                  ORDER BY p.nama ASC";
        
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll();
    }
}
