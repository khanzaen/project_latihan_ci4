<?php

namespace App\Controllers;

class UserController extends BaseController
{
    public function form(): string
    {
        return view('user_form');
    }

    public function store()
    {
        $request = service('request');
        
        // Validasi input
        $rules = [
            'nim' => 'required|numeric|min_length[8]|max_length[20]',
            'nama' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email',
            'no_telepon' => 'required|numeric|min_length[10]|max_length[15]',
            'jurusan' => 'required',
            'angkatan' => 'required|numeric|min_length[4]|max_length[4]',
            'jenis_kelamin' => 'required|in_list[Laki-laki,Perempuan]',
            'tanggal_lahir' => 'required|valid_date',
            'alamat' => 'required|min_length[10]|max_length[500]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Ambil data dari form
        $userData = [
            'nim' => $request->getPost('nim'),
            'nama' => $request->getPost('nama'),
            'email' => $request->getPost('email'),
            'no_telepon' => $request->getPost('no_telepon'),
            'jurusan' => $request->getPost('jurusan'),
            'angkatan' => $request->getPost('angkatan'),
            'jenis_kelamin' => $request->getPost('jenis_kelamin'),
            'tanggal_lahir' => $request->getPost('tanggal_lahir'),
            'alamat' => $request->getPost('alamat'),
            'tanggal_submit' => date('Y-m-d H:i:s')
        ];

        // Simpan ke session
        $users = session('users') ?? [];
        $users[] = $userData;
        session()->set('users', $users);

        return redirect()->to('/home')->with('success', 'Data user berhasil disimpan!');
    }
}
