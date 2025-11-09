<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Hello_model extends CI_Controller
{
    public function hello_npm()
    {
        return "Hallo, Perkenalkan Saya Ronaa Syarwah dengan NPM Saya 2310010159";
    }

    public function hello_mvc()
    {
        return "Hallo, ini menggunakan MVC 2310010159 ";
    }
}