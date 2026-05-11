<?php

namespace App\Controllers;


class Home extends BaseController
{

    public function dasar()
    {
        return view('invoice/pro');
    }

    public function create()
    {

        $KaryawanModel = new \App\Models\KaryawanModel();

        $data = [
            'judul' => 'Form Invoice',
            'list_karyawan' => $KaryawanModel->select('id_karyawan, nama_pic, nama_perusahaan')
                ->orderBy('nama_pic', 'ASC')
                ->findAll()
        ];
    
        return view('create', $data);
    }

}
