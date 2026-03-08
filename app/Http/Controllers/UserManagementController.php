<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = [
            [
                'nama' => 'Rosida Purnala Sari',
                'npm' => '2407051011',
                'jurusan' => 'Ilmu Komputer',
                'prodi' => 'Manajemen Informatika'
            ],
            [
                'nama' => 'Qorina Qisty',
                'npm' => '2407051028',
                'jurusan' => 'Ilmu Komputer',
                'prodi' => 'Manajemen Informatika'
            ],
            [
                'nama' => 'Zulfa Riana',
                'npm' => '2407051010',
                'jurusan' => 'Ilmu Komputer',
                'prodi' => 'Manajemen Informatika'
            ],
            [
                'nama' => 'Adelia Agus Safitri',
                'npm' => '2407051024',
                'jurusan' => 'Ilmu Komputer',
                'prodi' => 'Manajemen Informatika'
            ],
        ];

        return view('user-management', compact('users'));
    }
}