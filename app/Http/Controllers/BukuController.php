<?php

namespace App\Http\Controllers;

use App\Models\buku;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StorebukuRequest;
use App\Http\Requests\UpdatebukuRequest;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    //Fungsi: mengambil semua baris dari tabel bukus dan mengirimkannya ke view
    public function index()
    {
        return view('buku/index', [
            'bukus' => DB:: table('bukus')->get()
        ]);
    }

    //hanya mengembalikan view form untuk menambah buku
    public function create()
    {
        return view('buku/create');
    }

    //Menerima StorebukuRequest (FormRequest), tetapi kemudian memanggil $request->validate(...)
    public function store(StorebukuRequest $request)
    {
        $ValidatedData = $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'kategori' => 'required',
            'sampul' => 'required|image|file|max:2048',
        ]);

        if($request->file('sampul')){
            $ValidatedData['sampul'] = $request->file('sampul')->store('/sampul-buku');
        }
        buku::create($ValidatedData);
        return redirect('/buku');
    }

    public function show(buku $buku)
    {
        //
    }

    //Fungsi: mengambil data buku sesuai $id lalu mengirim ke view buku/update.
    public function edit($id)
    {
        $test = DB::table('bukus')->where('id', $id)->get();
        return view('buku/update', [
            'buku' => $test[0]
        ]);
    }

    //**Validasi ulang (seperti di store) — jika rules sudah di UpdatebukuRequest, 
    // **tidak perlu validate() lagi.
    public function update(UpdatebukuRequest $request, $id)
    {
        $ValidatedData = $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'kategori' => 'required',
            'sampul' => 'image|file|max:2048',
        ]); 

        if ($request->file('sampul')) {
            if ($request->sampulLama) {
                Storage::delete($request->sampulLama);
            }
            $ValidatedData['sampul'] = $request->file('sampul')->store('sampul-buku');
        }
        buku::where('id', $id)->update($ValidatedData);
        return redirect('/buku');
    }

    //**Mengambil field sampul dari record lalu
    //**/ menghapus file sampul jika ada
    public function destroy($id)
    {
      $test = DB::table('bukus')->select('sampul') 
        ->where('id', $id)
        ->get();
        if($test[0]->sampul){
            Storage::delete($test[0]->sampul);
        }
        buku::destroy($id);
        return redirect('/buku');
    }
}
