<?php

class Daftar extends Controller{
    public function index(){
        $data['judul'] = 'Daftar';
        $this->view('templates/header', $data);
        $this->view('daftar/index');
        $this->view('templates/footer');
    }
    public function page (){
        $data['judul'] = 'Pages';
        $this->view('templates/header', $data);
        $this->view('daftar/page'); 
        $this->view('templates/footer');
    }
    
}