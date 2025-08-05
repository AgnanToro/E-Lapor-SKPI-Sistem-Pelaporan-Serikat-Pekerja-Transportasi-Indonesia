<?php
namespace App\Controllers;

use CodeIgniter\Controller;

class Portofolio extends Controller
{
    public function profil()
    {
        return view('portofolio_profil');
    }

    public function skill()
    {
        return view('portofolio_skill');
    }
}
