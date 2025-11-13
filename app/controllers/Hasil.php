<?php
class Hasil extends Controller {
    public function index() {
        $data['title'] = 'Hasil Pendaftaran Beasiswa';
        $data['pendaftaran'] = $this->model("daftar_model")->getAll();
        $this->view('layouts/header', $data);
        $this->view('hasil', $data);
        $this->view('layouts/footer');
    }
    
}