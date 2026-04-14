<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\UserModel;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public $userModel;
    public $kelasModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->kelasModel = new Kelas();
    }

    public function index()
    {
        $search = request('search');
        $users = UserModel::join('kelas', 'kelas.id', '=', 'users.kelas_id')
            ->select('users.*', 'kelas.nama_kelas as nama_kelas')
            ->when($search, function ($query) use ($search) {
                $query->where('users.name', 'like', "%$search%")
                      ->orWhere('users.npm', 'like', "%$search%");
            })
            ->paginate(5);

        $kelas = $this->kelasModel->getKelas();
        return view('user-management', compact('users', 'kelas'));
    }

    public function create()
    {
        $kelas = $this->kelasModel->getKelas();
        return view('create-user', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'npm'      => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id'
        ]);

        $this->userModel->create([
            'name'     => $request->input('name'),
            'npm'      => $request->input('npm'),
            'kelas_id' => $request->input('kelas_id')
        ]);

        return redirect()->route('user-management.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'npm'      => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id'
        ]);

        $user = UserModel::findOrFail($id);
        $user->update([
            'name'     => $request->input('name'),
            'npm'      => $request->input('npm'),
            'kelas_id' => $request->input('kelas_id')
        ]);

        return redirect()->route('user-management.index')->with('success', 'Data berhasil diupdate!');
    }

    public function destroy($id)
    {
        $user = UserModel::findOrFail($id);
        $user->delete();
        return redirect()->route('user-management.index')->with('success', 'Data berhasil dihapus!');
    }
}