<?php
namespace App\Controllers;

use App\Models\MahasiswaModel;

class Crud extends BaseController
{
    protected $db;
    public function __construct()
    {
        $this->db = new MahasiswaModel();
    }
    public function index()
    {
        $all = $this->db->findAll();
        $data['mahasiswa'] = $all;
        return view('CRUD/view', $data); // <-- $data harus dikirim ke view
    }

    public function tambah()
    {
      
        if (
            isset($_POST['nim'])
            && isset($_POST['nama'])
            && isset($_POST['prodi'])
            && isset($_POST['universitas'])
            && isset($_POST['no_hp'])
        ) {

            $nim = $_POST['nim'];
            $nama = $_POST['nama'];
            $prodi = $_POST['prodi'];
            $universitas = $_POST['universitas'];
            $no_hp = $_POST['no_hp'];

            $upload = [
                'nim' => $nim,
                'nama' => $nama,
                'prodi' => $prodi,
                'universitas' => $universitas,
                'nomor_handphone' => $no_hp,
            ];

            $this->db->insert($upload);

            return redirect()->to(base_url('/crud'));
        } else {
            return view('CRUD/upload');
        }
    }
    public function edit($id)
    {
        $nim = $id;
        $a = $this->db->find($nim);
        $data = [
            'edit' => $a
        ];
        return view('CRUD/edit', $data); // <-- tambahkan $data
    }

public function editan()
{
    $nim = $_POST['nim'];
    $newNim = $_POST['newNim'];
    $nama = $_POST['nama'];
    $newNama = $_POST['newNama'];
    $prodi = $_POST['prodi'];
    $newProdi = $_POST['newProdi'];
    $universitas = $_POST['universitas'];
    $newUniversitas = $_POST['newUniversitas'];
    $no_hp = $_POST['no_hp'];
    $newNo_hp = $_POST['newNo_hp'];

    $this->db->where('nim', $nim)
        ->set('nim', !empty($newNim) ? $newNim : $nim)
        ->set('nama', !empty($newNama) ? $newNama : $nama)
        ->set('prodi', !empty($newProdi) ? $newProdi : $prodi)
        ->set('universitas', !empty($newUniversitas) ? $newUniversitas : $universitas)
        ->set('nomor_handphone', !empty($newNo_hp) ? $newNo_hp : $no_hp) 
        ->update();
    return redirect()->to(base_url('/crud'));
}
    
    public function hapus($id)
    {
        $nim = $id;
        $this->db->delete($nim);
        return redirect()->to(base_url('/crud'));
    }

}
