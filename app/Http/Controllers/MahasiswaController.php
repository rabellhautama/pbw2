<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function create()
    {
        return view('admin.dashboard');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'      => 'required|digits_between:5,12',
            'nama'     => 'required|min:3',
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        $mahasiswa = session('mahasiswa', []);
        $mahasiswa[] = $validated;
        session(['mahasiswa' => $mahasiswa]);

        return redirect('/mahasiswa');
    }
    //
    public function index()
    {
        $mahasiswa = session('mahasiswa', []);
        return view('mahasiswa.index', compact('mahasiswa'));
    }
}