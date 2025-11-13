<?php
class Daftar extends Controller {
    public function index() {
        $data['title'] = 'Form Pendaftaran Beasiswa';
        $this->view('layouts/header', $data);
        $this->view('daftar');
        $this->view('layouts/footer');
    } 
    
    

    public function tambah() {
        
        if (isset($_FILES['berkas']) && $_FILES['berkas']['error'] === 0) {
            
            $uploadDir = __DIR__ . '/../../public/uploads/';
            
            $fileName = time() . '-' . basename($_FILES['berkas']['name']);
            
            $filePath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['berkas']['tmp_name'], $filePath)) {
                $_POST['berkas'] = $fileName;
            } else {
                $_POST['berkas'] = null;
            }
        } else {
            $_POST['berkas'] = null;
        }

        if ($this->model('daftar_model')->save($_POST) > 0) {
            header('Location:' . BASE_URL . '/daftar');
            exit;
        }
    }
}