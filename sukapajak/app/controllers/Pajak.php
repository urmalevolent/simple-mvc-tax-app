<?php

class Pajak extends Controller{
    public function index(){
        $data['judul'] = 'Laporan Pajak Penduduk';
        $data['pjk'] = $this->model('Pajak_model')->getAllPajak();
        $this->view('templates/header', $data);
        $this->view('pajak/index', $data);
        $this->view('templates/footer');
    }
}   