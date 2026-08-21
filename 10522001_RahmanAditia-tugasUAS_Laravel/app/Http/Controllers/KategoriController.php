<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $data['result'] = Kategori::where(function ($query) use ($q) {
            $query->where('nama_kategori', 'like', '%' . $q . '%')
                ->orWhere('nama_produk', 'like', '%' . $q . '%')
                ->orWhere('stok', 'like', '%' . $q . '%')
                ->orWhere('harga_produk', 'like', '%' . $q . '%');
        })->paginate(20);

        $data['q'] = $q;

        return view('kategori.list', $data);
    }

    public function create()
    {
        return view('kategori.form');
    }

    public function store(Request $request, Kategori $kategori = null)
    {
        $rules = [
            'nama_kategori' => 'required',
            'nama_produk'   => 'required',
            'stok'          => 'required|numeric|min:0',
            'harga_produk'  => 'required|numeric|min:1000'
        ];

        $request->validate($rules);

        Kategori::updateOrCreate(['id' => $kategori->id ?? null], $request->all());

        return redirect('/kategori')->with('success', 'Data berhasil disimpan');
    }

    public function edit(Kategori $kategori)
    {
        return view('kategori.form', compact('kategori'));
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();
        return redirect('/kategori')->with('success', 'Data berhasil dihapus');
    }
}