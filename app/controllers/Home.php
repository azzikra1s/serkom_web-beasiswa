<?php
class Home extends Controller {
    public function index() {
        $data['title'] = 'Pendaftaran Beasiswa';
        $this->view('layouts/header', $data);
        $this->view('index');
        $this->view('layouts/footer');
    }
}