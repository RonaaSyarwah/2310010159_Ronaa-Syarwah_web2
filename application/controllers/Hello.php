<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Hello extends CI_Controller
{
    public function index()
    {
        echo "Hallo, Nama Saya Ronaa Syarwah";
    }

    public function hello_2310010159()
    {
        $this->load->model('hello_model');
        $data = $this->hello_model->hello_npm();
        echo $data;
    }

    public function hello_view()
    {
        $this->load->view('hello_view');
    }

    public function hello_mvc() {
        $this->load->model('hello_model');
        $data['mvc'] = $this->hello_model->hello_mvc();
        $this->load->view('hello_view', $data);
    }
    
}