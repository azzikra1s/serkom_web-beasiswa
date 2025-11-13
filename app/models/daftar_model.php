<?php
class daftar_model {
    private $table = 'pendaftaran_beasiswa';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table;
        $this->db->query($query);
        return $this->db->resultAll();
    }

    public function getId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        return $this->db->resultSingle();
    }

    public function save($data) {
        $query = "INSERT INTO pendaftaran_beasiswa (nama, nim, email, no_hp, semester, ipk, beasiswa, berkas) 
                  VALUES (:nama, :nim, :email, :no_hp, :semester, :ipk, :beasiswa, :berkas)";
        $this->db->query($query);
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('nim', $data['nim']);
        $this->db->bind('email', $data['email']);
        $this->db->bind('no_hp', $data['no_hp']);
        $this->db->bind('semester', $data['semester']);
        $this->db->bind('ipk', $data['ipk']);
        $this->db->bind('beasiswa', $data['beasiswa']);
        $this->db->bind('berkas', $data['berkas']);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
